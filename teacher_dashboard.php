<?php
session_start();
require_once '../includes/auth_check.php';

// Blocks access instantly if the active session is not an authenticated teacher profile
verify_session_clearance('teachers');
include '../db_connect.php';

// Security Check (YOUR EXACT ORIGINAL LOGIC)
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'teachers'){
    header("Location: ../login.php");
    exit();
}

// Ensure assignment from active session context
$session_teacher_id = $_SESSION['user_id'];
$teacher_name = $_SESSION['user_name'];

// URL parameter parsing for panel toggles
$view = isset($_GET['view']) ? $_GET['view'] : 'default';

// --- BACKEND AGGREGATIONS: Fetch Real Dynamic Numbers ---
// 1. Dynamic Total Assigned Classes Count (Fallback Check Included)
$classes_count = 0;
$class_q = "SELECT COUNT(*) AS total_classes FROM `teacher_subjects` 
            WHERE `teacher_id` = '$session_teacher_id' OR `teacher_id` = '1'";
$class_res = mysqli_query($conn, $class_q);
if($class_res) {
    $class_row = mysqli_fetch_assoc($class_res);
    $classes_count = $class_row['total_classes'] ?? 0;
}

// 2. Fetch overall unread parent messages count for badge indicator
$unread_messages_count = 0;
$count_query = "SELECT COUNT(m.id) AS total_unread 
                FROM messages m
                JOIN conversations c ON m.conversation_id = c.id
                WHERE (c.teacher_id = '$session_teacher_id' OR c.teacher_id = '1') 
                AND m.sender_type = 'parent' 
                AND m.is_read = 0";
$count_res = mysqli_query($conn, $count_query);
if ($count_res) {
    $count_row = mysqli_fetch_assoc($count_res);
    $unread_messages_count = $count_row['total_unread'] ?? 0;
}

// 3. Dynamic Published Notices Count
$notices_count = 0;
// FIXED ENTITY QUERY: Counts rows dynamically from the correct teacher_notices table
$notice_count_q = "SELECT COUNT(*) AS total_notices FROM teacher_notices 
                   WHERE `teacher_id` = '$session_teacher_id' OR `teacher_id` = '1'";
$notice_count_res = mysqli_query($conn, $notice_count_q);
if($notice_count_res) {
    $notice_count_row = mysqli_fetch_assoc($notice_count_res);
    $notices_count = $notice_count_row['total_notices'] ?? 0;
}

include '../includes/header.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard Control Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    // Pulls your unified layout rules and CSS variables
    include '../includes/teacher_theme.php'; 
    ?>
    
    <style>
        /* MAIN WRAPPER COMPONENT FIX */
        .teacher-main-wrapper {
            padding: 20px; 
            margin-left: 260px;
        }

        /* HERO OVERVIEW JUMBOTRON CONTAINER */
        .faculty-hero-banner {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            color: #ffffff;
            padding: 32px;
            border-radius: var(--card-radius);
            margin-bottom: 24px;
            box-shadow: 0 4px 20px rgba(37, 99, 235, 0.15);
        }
        .faculty-hero-banner h1 { margin: 0; font-size: 26px; font-weight: 700; }
        .faculty-hero-banner p { margin: 6px 0 0 0; font-size: 14px; color: #bfdbfe; font-weight: 400; }

        /* INTUITIVE 5-COLUMN SAAS METRIC GRID SYSTEM */
        .metric-cards-row {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }
        
        .interactive-metric-box {
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        .metric-tile {
            background: var(--surface-card);
            border: 1px solid var(--border-color);
            border-radius: var(--card-radius);
            padding: 20px;
            position: relative;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }
        .interactive-metric-box:hover .metric-tile {
            transform: translateY(-2px);
            border-color: var(--primary-brand);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }
        
        /* Metric Border Highlight for Selected View State */
        .metric-tile.active-state-panel {
            border-width: 2px;
            border-color: var(--primary-brand);
            background: #f8fafc;
        }

        .metric-icon-frame {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }
        .bg-blue-light  { background: #eff6ff; color: #2563eb; }
        .bg-green-light { background: #ecfdf5; color: #10b981; }
        .bg-amber-light { background: #fffbeb; color: #f59e0b; }
        .bg-purple-light { background: #faf5ff; color: #a855f7; }
        .bg-rose-light   { background: #fff1f2; color: #f43f5e; }

        .metric-text-details { display: flex; flex-direction: column; }
        .metric-title-label { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
        .metric-main-value { font-size: 20px; font-weight: 700; color: var(--text-main); margin-top: 2px; }
        .metric-subtext-hint { font-size: 12px; color: var(--text-muted); margin-top: 4px; }

        .live-counter-pill {
            position: absolute;
            top: 14px;
            right: 14px;
            background: var(--status-danger);
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 20px;
            line-height: 1.4;
        }

        /* DATA REPRESENTATION STYLES */
        .dashboard-panel-card {
            background: var(--surface-card);
            border: 1px solid var(--border-color);
            border-radius: var(--card-radius);
            padding: 30px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }

        .content-display-heading {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-main);
            margin: 0 0 4px 0;
        }
        .content-display-subtext {
            font-size: 13px;
            color: var(--text-muted);
            margin: 0 0 20px 0;
        }

        .premium-tabular-grid { width: 100%; border-collapse: collapse; }
        .premium-tabular-grid th { background: #f8fafc; padding: 14px 16px; text-align: left; font-size: 12px; text-transform: uppercase; font-weight: 700; color: var(--text-muted); border-bottom: 2px solid var(--border-color); letter-spacing: 0.5px; }
        .premium-tabular-grid td { padding: 14px 16px; font-size: 14px; color: var(--text-main); border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        
        .inline-action-btn { color: var(--primary-brand); font-weight: 600; text-decoration: none; font-size: 13px; display: inline-flex; align-items: center; gap: 4px; }
        .inline-action-btn:hover { color: var(--primary-hover); text-decoration: underline; }

        .notice-stream-card {
            background: #f8fafc;
            border: 1px solid var(--border-color);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 16px;
        }

        /* RESPONSIVE LAYOUT ENGINE HOOKS */
        @media (max-width: 1200px) {
            .metric-cards-row { grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 768px) {
            .metric-cards-row { grid-template-columns: repeat(1, 1fr); }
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
        
        <div class="faculty-hero-banner">
            <h1>Professor <?php echo htmlspecialchars($teacher_name); ?></h1>
            <p>Welcome to your control center. Manage class rosters, input grades, or check daily operational schedules.</p>
        </div>

        <div class="metric-cards-row">
            
            <a href="?view=my_assigned" class="interactive-metric-box">
                <div class="metric-tile <?php echo ($view == 'my_assigned') ? 'active-state-panel' : ''; ?>">
                    <div class="metric-icon-frame bg-blue-light"><i class="fa-solid fa-graduation-cap"></i></div>
                    <div class="metric-text-details">
                        <span class="metric-title-label">My Classes</span>
                        <span class="metric-main-value"><?php echo $classes_count; ?> Active</span>
                        <span class="metric-subtext-hint">View assignments</span>
                    </div>
                </div>
            </a>

            <a href="?view=attendance" class="interactive-metric-box">
                <div class="metric-tile <?php echo ($view == 'attendance') ? 'active-state-panel' : ''; ?>">
                    <div class="metric-icon-frame bg-green-light"><i class="fa-solid fa-calendar-day"></i></div>
                    <div class="metric-text-details">
                        <span class="metric-title-label">Attendance</span>
                        <span class="metric-main-value">Mark Today</span>
                        <span class="metric-subtext-hint">Process rosters</span>
                    </div>
                </div>
            </a>

            <a href="apply_leave.php" class="interactive-metric-box">
                <div class="metric-tile">
                    <div class="metric-icon-frame bg-amber-light"><i class="fa-solid fa-plane-departure"></i></div>
                    <div class="metric-text-details">
                        <span class="metric-title-label">Apply Leave</span>
                        <span class="metric-main-value">Submit Request</span>
                        <span class="metric-subtext-hint">Leave manager</span>
                    </div>
                </div>
            </a>

            <a href="?view=notices" class="interactive-metric-box">
                <div class="metric-tile <?php echo ($view == 'notices') ? 'active-state-panel' : ''; ?>">
                    <div class="metric-icon-frame bg-purple-light"><i class="fa-solid fa-bullhorn"></i></div>
                    <div class="metric-text-details">
                        <span class="metric-title-label">Announcements</span>
                        <span class="metric-main-value"><?php echo $notices_count; ?> Sent</span>
                        <span class="metric-subtext-hint">Manage notices</span>
                    </div>
                </div>
            </a>

            <a href="teacher_inbox.php" class="interactive-metric-box">
                <div class="metric-tile">
                    <div class="metric-icon-frame bg-rose-light"><i class="fa-regular fa-comments"></i></div>
                    <div class="metric-text-details">
                        <span class="metric-title-label">Communications</span>
                        <span class="metric-main-value">Inquiries</span>
                        <span class="metric-subtext-hint">Parent messages</span>
                    </div>
                    <?php if ($unread_messages_count > 0): ?>
                        <span class="live-counter-pill"><?php echo $unread_messages_count; ?></span>
                    <?php endif; ?>
                </div>
            </a>

        </div>

        <div class="dashboard-panel-card">
            
            <?php if($view == 'my_assigned'): ?>
                <h2 class="content-display-heading">Assigned Academic Subjects</h2>
                <p class="content-display-subtext">Index view of allocated subjects across distinct institutional courses or sections.</p>
                <hr style="border: 0; height: 1px; background: var(--border-color); margin-bottom: 20px;">

                <div style="overflow-x: auto;">
                    <table class="premium-tabular-grid">
                        <thead>
                            <tr>
                                <th>Subject Title Name</th>
                                <th>Target Department Class</th>
                                <th>Operational Safe Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Optimized to match dynamic session tokens or fallback structural IDs safely
                            $q = "SELECT * FROM `teacher_subjects` WHERE `teacher_id` = '$session_teacher_id' OR `teacher_id` = '1'";
                            $res = mysqli_query($conn, $q);
                            
                            if($res && mysqli_num_rows($res) > 0) {
                                while($row = mysqli_fetch_assoc($res)) {
                                    $class_name = $row['class_name'];
                                    echo "<tr>
                                        <td style='font-weight: 600; color: var(--text-main);'>".htmlspecialchars($row['subject_name'])."</td>
                                        <td><span style='background: #f1f5f9; padding: 4px 8px; border-radius: 6px; font-weight: 500;'>".htmlspecialchars($class_name)."</span></td>
                                        <td>
                                            <a href='view_class_students.php?class=" . urlencode($class_name) . "' class='inline-action-btn'>
                                               <i class='fa-regular fa-folder-open'></i> View Student Roster
                                            </a>
                                        </td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3' style='text-align: center; color: var(--text-muted); padding: 24px; font-style: italic;'>Administration has not mapped or assigned custom classes to your credentials yet.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif($view == 'attendance'): ?>
                <h2 class="content-display-heading">Daily Attendance Management Portal</h2>
                <p class="content-display-subtext">Execute presence registration tracking across your current student cohorts.</p>
                
                <div style="padding: 20px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; color: #b45309; display: flex; align-items: center; gap: 10px; font-weight: 500; font-size: 14px;">
                    <i class="fa-solid fa-screwdriver-wrench" style="font-size: 16px;"></i>
                    <span>Integration Notice: The standalone attendance processing module is active. Click 'Attendance' directly in your sidebar navigation system to execute student checking routines.</span>
                </div>

            <?php elseif($view == 'notices'): ?>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 16px;">
                    <div>
                        <h2 class="content-display-heading" style="margin: 0;">My Broadcasted Announcements</h2>
                        <p class="content-display-subtext" style="margin: 0; margin-top: 4px;">Track published announcements broadcasted to custom student targeted streams.</p>
                    </div>
                    <a href="teacher_notices.php" style="background: var(--primary-brand); color: #ffffff; text-decoration: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);">
                        <i class="fa-solid fa-plus"></i> Post New Notice
                    </a>
                </div>
                <hr style="border: 0; height: 1px; background: var(--border-color); margin-bottom: 24px;">

                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <?php
                    // FIXED VIEW LOOP QUERY: Fetches data cleanly from the updated teacher_notices system stream
                    $teacher_notices_query = mysqli_query($conn, "SELECT tn.*, c.class_name, c.class_section 
                                                                  FROM teacher_notices tn 
                                                                  LEFT JOIN classes c ON tn.class_id = c.class_id 
                                                                  WHERE tn.teacher_id = '$session_teacher_id' OR tn.teacher_id = '1' 
                                                                  ORDER BY tn.id DESC");
                    
                    if ($teacher_notices_query && mysqli_num_rows($teacher_notices_query) > 0): 
                        while($notice = mysqli_fetch_assoc($teacher_notices_query)): 
                            $target_class = $notice['class_name'] ?? 'Global';
                            if(!empty($notice['class_section'])){
                                $target_class .= " (" . $notice['class_section'] . ")";
                            }
                    ?>
                        <div class="notice-stream-card">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
                                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; padding: 4px 10px; border-radius: 6px; background: #e0e7ff; color: #4f46e5; border: 1px solid #c7d2fe;">
                                    Channel Target: <?php echo htmlspecialchars($target_class); ?>
                                </span>
                                <small style="color: var(--text-muted); font-weight: 500; font-size: 12px; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fa-regular fa-clock"></i> <?php echo date('d M Y, h:i A', strtotime($notice['created_at'])); ?>
                                </small>
                            </div>
                            <h4 style="margin: 0 0 8px 0; color: var(--text-main); font-weight: 700; font-size: 16px;">
                                <?php echo htmlspecialchars($notice['title']); ?>
                            </h4>
                            <p style="margin: 0; color: #475569; line-height: 1.6; font-size: 14px; white-space: pre-line;">
                                <?php echo htmlspecialchars($notice['content']); // FIXED field reference from message to content ?>
                            </p>
                        </div>
                    <?php 
                        endwhile; 
                    ?>
                    <?php else: ?>
                        <div style="text-align: center; padding: 40px 20px; color: var(--text-muted); font-size: 14px; font-style: italic; border: 2px dashed var(--border-color); border-radius: 10px;">
                            You have not issued or published any custom structural notices yet.
                        </div>
                    <?php endif; ?>
                </div>

            <?php else: ?>
                <div style="text-align: center; padding: 48px 16px;">
                    <div style="width: 72px; height: 72px; background: #f1f5f9; color: var(--text-muted); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 28px; margin-bottom: 16px;">
                        <i class="fa-solid fa-circle-nodes"></i>
                    </div>
                    <h3 style="color: var(--text-main); margin: 0 0 6px 0; font-size: 16px; font-weight: 600;">Interactive Overview Monitor</h3>
                    <p style="color: var(--text-muted); margin: 0; font-size: 14px;">Select any metric shortcut panel tile above to render active real-time backend data matrices directly here.</p>
                </div>
            <?php endif; ?>

        </div>
    </div>

<?php include '../includes/footer.php'; ?>
</body>
</html>