<?php
session_start();
include "../db_connect.php";
include "CommunicationHelper.php";

// Authorization Guard
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teachers') {
    header("Location: ../login.php");
    exit();
}

include '../includes/header.php'; 

$current_teacher_id = $_SESSION['user_id'];
$conversation_id = isset($_GET['conversation_id']) ? intval($_GET['conversation_id']) : 0;

$helper = new CommunicationHelper($conn);

// 1. Enforce strict authorization boundary security check
$check_query = "SELECT * FROM conversations WHERE id = '$conversation_id' LIMIT 1";
$check_res = mysqli_query($conn, $check_query);
$conversation = mysqli_fetch_assoc($check_res);

if (!$conversation || $conversation['teacher_id'] != $current_teacher_id) {
    die("<div style='padding:30px; color:red; font-weight:bold; font-family:sans-serif;'>Access Denied: You are not authorized to view this conversation room thread.</div>");
}

// 2. Process incoming teacher replies
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_reply'])) {
    $reply_body = trim($_POST['reply_body']);

    if (!empty($reply_body)) {
        // Add the message to the database
        $helper->sendMessage($conversation_id, $current_teacher_id, 'teacher', $reply_body);
        
        // Update conversation timestamp so it moves to the top of the inbox lists
        mysqli_query($conn, "UPDATE conversations SET updated_at = CURRENT_TIMESTAMP WHERE id = '$conversation_id'");
        
        header("Location: teacher_chat.php?conversation_id=" . $conversation_id);
        exit();
    }
}

// 3. Mark incoming parent messages as read automatically when the teacher opens the thread
mysqli_query($conn, "UPDATE messages SET is_read = 1 WHERE conversation_id = '$conversation_id' AND sender_type = 'parent'");

// Fetch metadata labels for the chat header layout
$parent_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT full_name FROM parents WHERE id = '".$conversation['parent_id']."'"));
$student_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT full_name, class_name, roll_no FROM students WHERE id = '".$conversation['student_id']."'"));

$messages_resource = $helper->getMessages($conversation_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discussion Thread | CMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    // Pulls your unified layout rules and CSS variables seamlessly
    include '../includes/teacher_theme.php'; 
    ?>
    
    <style>
        /* PAGE SUB-HEADER NAVIGATION BAR */
        .chat-navigation-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .btn-back-link {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: color 0.2s;
        }
        .btn-back-link:hover { color: var(--primary-brand); }

        /* PLATFORM DISCUSSANT META BLOCKCARD */
        .meta-chat-card {
            background: var(--surface-card);
            border: 1px solid var(--border-color);
            border-radius: var(--card-radius);
            padding: 24px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }
        .meta-title-text h4 { margin: 0; font-size: 18px; font-weight: 700; color: var(--text-main); }
        .meta-title-text p { margin: 6px 0 0 0; font-size: 13px; color: var(--text-muted); }
        .meta-title-text code { background: #f1f5f9; color: #334155; padding: 2px 6px; border-radius: 4px; font-weight: 600; font-size: 12px; }

        .thread-status-badge {
            background: rgba(99, 102, 241, 0.1);
            color: var(--primary-brand);
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.25px;
        }

        /* PRIMARY CHAT FEED VIEWER SHEET */
        .chat-feed-canvas {
            background: #f8fafc;
            border: 1px solid var(--border-color);
            border-radius: var(--card-radius);
            height: 480px;
            overflow-y: auto;
            padding: 28px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.02);
        }

        /* MESSAGE BUBBLE DEFINITION CONTAINER STYLES */
        .bubble-wrapper {
            display: flex;
            flex-direction: column;
            width: 100%;
        }
        .bubble-msg-box {
            max-width: 70%;
            padding: 12px 16px;
            border-radius: 14px;
            font-size: 14px;
            line-height: 1.5;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        
        /* ALIGNMENTS DEPENDING ON SENDER IDENTITY AUTHORITIES */
        .sender-teacher { align-items: flex-end; }
        .sender-teacher .bubble-msg-box {
            background: var(--primary-brand);
            color: #ffffff;
            border-bottom-right-radius: 2px;
        }

        .sender-parent { align-items: flex-start; }
        .sender-parent .bubble-msg-box {
            background: #ffffff;
            color: var(--text-main);
            border: 1px solid var(--border-color);
            border-bottom-left-radius: 2px;
        }

        .bubble-timestamp {
            font-size: 10px;
            color: var(--text-muted);
            margin-top: 5px;
            padding: 0 4px;
            font-weight: 500;
        }

        /* BOTTOM INPUT MESSAGE UTILITY BAR */
        .chat-input-composer-box {
            background: var(--surface-card);
            border: 1px solid var(--border-color);
            border-radius: var(--card-radius);
            padding: 16px;
            margin-top: 20px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }

        .composer-flex-row {
            display: flex;
            gap: 12px;
        }

        .input-composer-field {
            flex: 1;
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            border-radius: var(--input-radius);
            background: #ffffff;
            font-size: 14px;
            color: var(--text-main);
            outline: none;
            transition: all 0.2s;
        }
        .input-composer-field:focus {
            border-color: var(--primary-brand);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .btn-composer-send {
            background: var(--primary-brand);
            color: #ffffff;
            border: none;
            padding: 0 24px;
            border-radius: var(--input-radius);
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            white-space: nowrap;
        }
        .btn-composer-send:hover {
            background: var(--primary-hover);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.15);
        }
    </style>
</head>
<body>

    <?php 
    // Injects structural sidebar and navbar layouts
    include '../includes/teacher_sidebar.php'; 
    include '../includes/teacher_navbar.php'; 
    ?>

    <div class="teacher-main-wrapper">
        
        <div class="chat-navigation-header">
            <a href="teacher_inbox.php" class="btn-back-link">
                <i class="fa-solid fa-arrow-left"></i> Return to Messages Inbox
            </a>
        </div>

        <div class="meta-chat-card">
            <div class="meta-title-text">
                <h4>Discussion with: <?php echo htmlspecialchars($parent_info['full_name'] ?? 'Parent Profile'); ?></h4>
                <p>
                    Regarding Student: <strong><?php echo htmlspecialchars($student_info['full_name'] ?? 'Undefined'); ?></strong> 
                    &nbsp;•&nbsp; Class: <code><?php echo htmlspecialchars($student_info['class_name'] ?? 'N/A'); ?></code> 
                    &nbsp;•&nbsp; Roll No: <code><?php echo htmlspecialchars($student_info['roll_no'] ?? 'N/A'); ?></code>
                </p>
            </div>
            <div>
                <span class="thread-status-badge">
                    <i class="fa-solid fa-circle-nodes"></i> Active Channel
                </span>
            </div>
        </div>

        <div class="chat-feed-canvas" id="chatFeedScroller">
            <?php if (mysqli_num_rows($messages_resource) > 0): ?>
                <?php while($msg = mysqli_fetch_assoc($messages_resource)): 
                    $is_teacher_msg = ($msg['sender_type'] === 'teacher');
                ?>
                    <div class="bubble-wrapper <?php echo $is_teacher_msg ? 'sender-teacher' : 'sender-parent'; ?>">
                        <div class="bubble-msg-box">
                            <?php echo htmlspecialchars($msg['body']); ?>
                        </div>
                        <div class="bubble-timestamp">
                            <?php echo date('h:i A', strtotime($msg['created_at'])); ?>
                            <?php if($is_teacher_msg): ?>
                                &nbsp;·&nbsp; <span style="font-weight: 700;" class="<?php echo $msg['is_read'] ? 'text-success' : ''; ?>"><?php echo $msg['is_read'] ? 'Read' : 'Delivered'; ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="text-align: center; margin: auto; color: var(--text-muted); font-size: 14px;">
                    <i class="fa-regular fa-comments" style="font-size: 36px; color: #cbd5e1; display: block; margin-bottom: 10px;"></i>
                    No past conversation blocks logged inside this session room.
                </div>
            <?php endif; ?>
        </div>

        <div class="chat-input-composer-box">
            <form action="teacher_chat.php?conversation_id=<?php echo $conversation_id; ?>" method="POST" class="composer-flex-row">
                <input type="text" name="reply_body" placeholder="Provide performance comment update guidelines here clearly..." autocomplete="off" required class="input-composer-field">
                <button type="submit" name="send_reply" class="btn-composer-send">
                    <i class="fa-solid fa-paper-plane"></i> Send Reply
                </button>
            </form>
        </div>

    </div>

    <script>
        // Auto scrolls feed anchor down to newest active text row item
        const scroller = document.getElementById('chatFeedScroller');
        if (scroller) {
            scroller.scrollTop = scroller.scrollHeight;
        }
    </script>

<?php include '../includes/footer.php'; ?>
</body>
</html>