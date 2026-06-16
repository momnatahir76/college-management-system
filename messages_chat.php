<?php
session_start();
include "../db_connect.php";
include "CommunicationHelper.php";

// Authorization Guard
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: ../login.php");
    exit();
}

$current_user_id = $_SESSION['user_id'];
$current_role = $_SESSION['user_role']; // 'parents' or 'teachers'
$conversation_id = isset($_GET['conversation_id']) ? intval($_GET['conversation_id']) : 0;

$helper = new CommunicationHelper($conn);

// Verify thread room metrics and security ownership boundaries
$check_query = "SELECT * FROM conversations WHERE id = '$conversation_id' LIMIT 1";
$check_res = mysqli_query($conn, $check_query);
$conversation = mysqli_fetch_assoc($check_res);

if (!$conversation || ($current_role === 'parents' && $conversation['parent_id'] != $current_user_id) || ($current_role === 'teachers' && $conversation['teacher_id'] != $current_user_id)) {
    // Inject header before exit to keep page structural integrity
    include "../includes/header.php";
    echo "<div style='padding:50px; text-align:center; font-family:sans-serif; color:red; font-weight:bold;'>Access Denied to this conversation history thread block context.</div>";
    include "../includes/footer.php";
    exit();
}

// Handle Reply Postback Transmissions Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_reply'])) {
    $reply_body = trim($_POST['reply_body']);
    $sender_type_label = ($current_role === 'parents') ? 'parent' : 'teacher';

    if (!empty($reply_body)) {
        $helper->sendMessage($conversation_id, $current_user_id, $sender_type_label, $reply_body);
        
        // Touch conversation updated timestamp sequence to order inbox listings
        mysqli_query($conn, "UPDATE conversations SET updated_at = CURRENT_TIMESTAMP WHERE id = '$conversation_id'");
        
        // Reload clean view trace parameter stack
        header("Location: messages_chat.php?conversation_id=" . $conversation_id);
        exit();
    }
}

// Mark opposing incoming messages inside this room as Read
$opposing_type = ($current_role === 'parents') ? 'teacher' : 'parent';
mysqli_query($conn, "UPDATE messages SET is_read = 1 WHERE conversation_id = '$conversation_id' AND sender_type = '$opposing_type'");

// Pull related user display context strings
if ($current_role === 'parents') {
    $partner_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT full_name FROM teachers WHERE id = '".$conversation['teacher_id']."'"));
    $partner_name = "Professor " . ($partner_info['full_name'] ?? 'Faculty Staff');
} else {
    $partner_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT full_name FROM parents WHERE id = '".$conversation['parent_id']."'"));
    $partner_name = $partner_info['full_name'] ?? 'Parent Relation Profile';
}
$student_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT full_name FROM students WHERE id = '".$conversation['student_id']."'"));

$messages_resource = $helper->getMessages($conversation_id);

// Load main framework header template layout
include "../includes/header.php";
?>

<head>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php 
    // Load parent theme variables if the role is parent, otherwise load teacher theme variables safely
    if ($current_role === 'parents') {
        include '../includes/parent_theme.php'; 
    }
    ?>
    <style>
        /* CHAT SYSTEM WRAPPER */
        .chat-room-container {
            background: #ffffff; 
            padding: 28px; 
            border-radius: var(--card-radius, 12px); 
            box-shadow: var(--premium-shadow, 0 4px 12px rgba(0,0,0,0.05)); 
            margin: 32px auto; 
            font-family: 'Inter', sans-serif; 
            max-width: 850px;
            border: 1px solid var(--border-color, #e2e8f0);
        }

        /* NAVIGATION & META META DATA BAR */
        .chat-meta-bar {
            margin-bottom: 20px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        .chat-back-link {
            color: var(--primary-brand, #2563eb); 
            text-decoration: none; 
            font-size: 13px; 
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .chat-back-link:hover { text-decoration: underline; }
        .student-badge {
            font-size: 12px; 
            background: rgba(37, 99, 235, 0.06); 
            color: var(--primary-brand, #2563eb); 
            padding: 4px 12px; 
            border-radius: 50px; 
            font-weight: 600;
            border: 1px solid rgba(37, 99, 235, 0.15);
        }

        /* ROOM CHAT TITLE HEADER */
        .chat-title {
            margin: 0 0 20px 0; 
            color: var(--text-main, #0f172a); 
            font-size: 20px; 
            font-weight: 800;
            border-bottom: 2px solid #f1f5f9; 
            padding-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* BUBBLE TRACK DISPLAY WINDOW SCREEN */
        .chat-display-window {
            height: 450px; 
            overflow-y: auto; 
            border: 1px solid var(--border-color, #e2e8f0); 
            border-radius: 8px; 
            padding: 20px; 
            background: #f8fafc; 
            display: flex; 
            flex-direction: column; 
            gap: 16px; 
            margin-bottom: 24px;
            scroll-behavior: smooth;
        }

        /* CHAT BUBBLES SCHEMATICS */
        .bubble-wrapper {
            display: flex; 
            flex-direction: column; 
            width: 100%;
        }
        .bubble-message {
            max-width: 70%; 
            padding: 12px 16px; 
            border-radius: 12px; 
            font-size: 14px; 
            line-height: 1.5; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            white-space: pre-line;
        }
        .msg-own {
            align-items: flex-end;
        }
        .msg-own .bubble-message {
            background: var(--primary-brand, #2563eb); 
            color: #ffffff;
            border-bottom-right-radius: 2px;
        }
        .msg-partner {
            align-items: flex-start;
        }
        .msg-partner .bubble-message {
            background: #ffffff; 
            color: var(--text-main, #0f172a);
            border: 1px solid #e2e8f0;
            border-bottom-left-radius: 2px;
        }
        .msg-timestamp {
            font-size: 10px; 
            color: var(--text-muted, #94a3b8); 
            margin-top: 5px; 
            padding: 0 6px;
            font-weight: 500;
        }

        /* INPUT ACTIONS FORM WRAPPER */
        .chat-form-action {
            display: flex; 
            gap: 12px;
        }
        .chat-input-text {
            flex: 1; 
            border: 1px solid #cbd5e1; 
            border-radius: 6px; 
            padding: 12px 16px; 
            font-size: 14px; 
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .chat-input-text:focus {
            border-color: var(--primary-brand, #2563eb);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .chat-send-btn {
            background: var(--primary-brand, #2563eb); 
            color: white; 
            border: none; 
            padding: 0 24px; 
            border-radius: 6px; 
            font-weight: 600; 
            cursor: pointer; 
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: opacity 0.2s;
        }
        .chat-send-btn:hover {
            opacity: 0.9;
        }
    </style>
</head>

<div class="chat-room-container">
    
    <div class="chat-meta-bar">
        <a href="messages_inbox.php" class="chat-back-link">
            <i class="fa-solid fa-arrow-left-long"></i> Back to Messages Inbox
        </a>
        <span class="student-badge">
            <i class="fa-solid fa-graduation-cap" style="margin-right: 4px;"></i> Student Context: <?php echo htmlspecialchars($student_info['full_name'] ?? 'Undefined'); ?>
        </span>
    </div>

    <h3 class="chat-title">
        <i class="fa-regular fa-comments" style="color: var(--text-muted, #94a3b8);"></i>
        <span>Chat with <?php echo htmlspecialchars($partner_name); ?></span>
    </h3>

    <div class="chat-display-window" id="chatWindow">
        <?php if (mysqli_num_rows($messages_resource) > 0): ?>
            <?php while($msg = mysqli_fetch_assoc($messages_resource)): 
                // Determine alignment context mapping
                $is_own = false;
                if ($current_role === 'parents' && $msg['sender_type'] === 'parent') $is_own = true;
                if ($current_role === 'teachers' && $msg['sender_type'] === 'teacher') $is_own = true;
                
                $alignment_class = $is_own ? 'msg-own' : 'msg-partner';
            ?>
                <div class="bubble-wrapper <?php echo $alignment_class; ?>">
                    <div class="bubble-message">
                        <?php echo htmlspecialchars($msg['body']); ?>
                    </div>
                    <span class="msg-timestamp">
                        <i class="fa-regular fa-clock" style="font-size:9px; margin-right:2px;"></i>
                        <?php echo date('h:i A', strtotime($msg['created_at'])); ?>
                    </span>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="text-align:center; color:#94a3b8; margin:auto; font-style:italic; font-size:14px;">
                <i class="fa-regular fa-folder-open" style="display:block; font-size:28px; margin-bottom:8px; color:#cbd5e1;"></i>
                No historical conversation logs located inside this chat room.
            </div>
        <?php endif; ?>
    </div>

    <form action="messages_chat.php?conversation_id=<?php echo $conversation_id; ?>" method="POST" class="chat-form-action">
        <input type="text" name="reply_body" placeholder="Type your response message safely here..." autocomplete="off" required class="chat-input-text">
        <button type="submit" name="send_reply" class="chat-send-btn">
            <span>Send</span>
            <i class="fa-regular fa-paper-plane"></i>
        </button>
    </form>

</div>

<script>
    // Automatically force scroll viewport cursor down to the most recent chat entry
    const chatWindow = document.getElementById('chatWindow');
    if (chatWindow) {
        chatWindow.scrollTop = chatWindow.scrollHeight;
    }
</script>

<?php include "../includes/footer.php"; ?>