<?php
session_start();
include "../db_connect.php";
include "CommunicationHelper.php";

// Authorization Guard: Confirm user is a logged-in teacher
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teachers') {
    header("Location: ../login.php");
    exit();
}

include '../includes/header.php'; 

$current_teacher_id = $_SESSION['user_id'];
$helper = new CommunicationHelper($conn);

// Fetch all active conversation threads for this teacher
$inbox_query = "SELECT c.id AS conversation_id, c.updated_at, p.full_name AS parent_name, 
                       s.full_name AS student_name, s.class_name 
                FROM conversations c
                JOIN parents p ON c.parent_id = p.id
                JOIN students s ON c.student_id = s.id
                WHERE c.teacher_id = '$current_teacher_id'
                ORDER BY c.updated_at DESC";
$inbox_resource = mysqli_query($conn, $inbox_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Inbox | CMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    // Pulls your unified layout rules and CSS variables seamlessly
    include '../includes/teacher_theme.php'; 
    ?>
    
    <style>
        /* PAGE SUB-HEADER METRIC BAR */
        .page-intro-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-left: 4px solid var(--primary-brand);
            padding-left: 16px;
        }
        .page-intro-header h1 { margin: 0; font-size: 24px; font-weight: 700; color: var(--text-main); }
        .page-intro-header p { margin: 4px 0 0 0; font-size: 14px; color: var(--text-muted); }

        .btn-navigation-back {
            background: #ffffff;
            color: var(--text-main);
            border: 1px solid var(--border-color);
            padding: 8px 14px;
            border-radius: var(--input-radius);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-navigation-back:hover {
            background: #f8fafc;
            color: var(--primary-brand);
            border-color: var(--primary-brand);
        }

        /* CENTRAL TABLE CONTAINER COMPONENT CARD */
        .inbox-container-card {
            background: var(--surface-card);
            border-radius: var(--card-radius);
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            overflow: hidden;
        }

        .card-header-bar {
            padding: 24px 28px;
            border-bottom: 1px solid var(--border-color);
            background: #ffffff;
        }
        .card-header-bar h5 { margin: 0; font-size: 16px; font-weight: 700; color: var(--text-main); }
        .card-header-bar p { margin: 4px 0 0 0; font-size: 13px; color: var(--text-muted); }

        /* DATA LEDGER TABLE UI PACK */
        .premium-inbox-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }
        
        .premium-inbox-table th {
            padding: 14px 28px;
            background: #f8fafc;
            color: var(--text-muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.75px;
            font-weight: 700;
            border-bottom: 2px solid #f1f5f9;
        }

        .premium-inbox-table td {
            padding: 16px 28px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-main);
            vertical-align: middle;
        }
        .premium-inbox-table tr:last-child td { border-bottom: none; }

        /* UNREAD MESSAGE CONDITIONAL SHADING ROW STATES */
        .row-unread-active {
            background-color: #f0f4ff !important;
        }
        .row-unread-active:hover {
            background-color: #e5ecff !important;
        }

        /* TEXT PREVIEW ROW EXTENSIONS */
        .sender-display-name {
            font-weight: 600;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .preview-message-body {
            color: var(--text-muted);
            font-size: 13px;
            max-width: 320px;
            white-space: nowrap;
            overflow: hidden;
            text-truncate: ellipsis;
            margin-top: 2px;
        }

        /* CUSTOM CHIP BADGES PACKS */
        .status-pill-chip {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            text-transform: uppercase;
            letter-spacing: 0.25px;
        }
        .chip-new-alert { background: var(--primary-brand); color: #ffffff; }
        .chip-class-context { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }

        /* ACTION LINKS ENGAGEMENT DESIGN */
        .btn-action-thread {
            padding: 6px 14px;
            border-radius: var(--input-radius);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }
        .btn-filled-primary {
            background: var(--primary-brand);
            color: #ffffff;
        }
        .btn-filled-primary:hover {
            background: var(--primary-hover);
            box-shadow: 0 4px 10px rgba(99, 102, 241, 0.15);
        }
        .btn-outlined-secondary {
            background: #ffffff;
            color: var(--primary-brand);
            border: 1px solid var(--primary-brand);
        }
        .btn-outlined-secondary:hover {
            background: rgba(99, 102, 241, 0.05);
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
        
        <div class="page-intro-header">
            <div>
                <h1>Faculty Communications Desk</h1>
                <p>Monitor and respond to performance or attendance inquiries submitted by student guardians.</p>
            </div>
            <div>
                <a href="teacher_dashboard.php" class="btn-navigation-back">
                    <i class="fa-solid fa-arrow-left"></i> Dashboard
                </a>
            </div>
        </div>

        <div class="inbox-container-card">
            <div class="card-header-bar">
                <h5>Received Parent Inquiries</h5>
                <p>Click open thread rows below to expand historical message dialog parameters.</p>
            </div>
            
            <div style="overflow-x: auto;">
                <table class="premium-inbox-table">
                    <thead>
                        <tr>
                            <th style="width: 35%;">Parent Sender & Preview</th>
                            <th style="width: 20%;">Student Context</th>
                            <th style="width: 15%;">Assigned Class</th>
                            <th style="width: 15%;">Last Activity</th>
                            <th style="width: 15%; text-align: right;">Action Gateway</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($inbox_resource) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($inbox_resource)): 
                                $c_id = $row['conversation_id'];
                                
                                // Query optimization: Count pending unread messages sent by parents inside this room
                                $unread_res = mysqli_query($conn, "SELECT COUNT(id) AS total FROM messages WHERE conversation_id = '$c_id' AND sender_type = 'parent' AND is_read = 0");
                                $unread_row = mysqli_fetch_assoc($unread_res);
                                $unread_count = $unread_row['total'] ?? 0;
                                
                                // Fetch a quick preview text of the absolute latest message string
                                $preview_res = mysqli_query($conn, "SELECT body FROM messages WHERE conversation_id = '$c_id' ORDER BY created_at DESC LIMIT 1");
                                $preview_row = mysqli_fetch_assoc($preview_res);
                                $message_preview = $preview_row['body'] ?? 'No message text found.';
                                
                                $is_unread = ($unread_count > 0);
                            ?>
                                <tr class="<?php echo $is_unread ? 'row-unread-active' : ''; ?>">
                                    <td>
                                        <div class="sender-display-name">
                                            <i class="fa-solid fa-user-tie" style="color: #94a3b8;"></i>
                                            <?php echo htmlspecialchars($row['parent_name']); ?>
                                            <?php if($is_unread): ?>
                                                <span class="status-pill-chip chip-new-alert">
                                                    <i class="fa-solid fa-bell-ring fa-bounce"></i> New
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="preview-message-body" style="text-overflow: ellipsis;">
                                            <?php echo htmlspecialchars($message_preview); ?>
                                        </div>
                                    </td>
                                    <td style="font-weight: 600; color: var(--text-main);">
                                        <i class="fa-solid fa-graduation-cap" style="color: #cbd5e1; margin-right: 4px;"></i>
                                        <?php echo htmlspecialchars($row['student_name']); ?>
                                    </td>
                                    <td>
                                        <span class="status-pill-chip chip-class-context">
                                            <?php echo htmlspecialchars($row['class_name']); ?>
                                        </span>
                                    </td>
                                    <td style="color: var(--text-muted); font-size: 13px; font-weight: 500;">
                                        <?php echo date('M d, h:i A', strtotime($row['updated_at'])); ?>
                                    </td>
                                    <td style="text-align: right;">
                                        <a href="teacher_chat.php?conversation_id=<?php echo $c_id; ?>" class="btn-action-thread <?php echo $is_unread ? 'btn-filled-primary' : 'btn-outlined-secondary'; ?>">
                                            <span>Open Thread</span> <i class="fa-solid fa-chevron-right" style="font-size: 11px;"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="padding: 60px; text-align: center; color: var(--text-muted);">
                                    <i class="fa-regular fa-envelope-open" style="font-size: 36px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                    No active message threads or parent logs found on this workspace desk.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

<?php include '../includes/footer.php'; ?>
</body>
</html>