<?php
session_start();
// 1. Incorporate the Global Protection Gate Handler
require_once '../includes/auth_check.php';

// Blocks access instantly if the active session is not an authenticated student profile
verify_session_clearance('students');
include '../db_connect.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'students'){
    header("Location: ../login.php");
    exit();
}

$session_val = $_SESSION['user_id'];
$student_name = $_SESSION['user_name'];

// FIXED QUERY: Removed the non-existent 'user_id' column check to prevent crash
$student_query = mysqli_query($conn, "SELECT * FROM students WHERE id = '$session_val' OR student_id = '$session_val' OR roll_no = '$session_val' LIMIT 1");
$student_info = mysqli_fetch_assoc($student_query);

// Safely map values based on your exact database columns
$real_id        = $student_info['id'] ?? $session_val;
$real_roll_no   = $student_info['roll_no'] ?? 'N/A'; 
$real_custom_id = $student_info['student_id'] ?? 'N/A';

// FETCH CLASS ID & NAME FROM VIEW_NOTICE LOGIC
$my_class_id    = $student_info['class_id'] ?? 0;
$current_class  = $student_info['class_name'] ?? $student_info['class'] ?? 'N/A'; 

// FIXED QUERY WITH FALLBACK: Matching student's class format with teacher_subjects tracking rules
$escaped_class = mysqli_real_escape_string($conn, $current_class);

// Direct normalization fallback for class string discrepancies
$clean_string = str_ireplace('Year', '', $current_class);
$clean_string = preg_replace('/[^A-Za-z0-9]/', '', $clean_string); 
$escaped_normalized = mysqli_real_escape_string($conn, $clean_string);

$courses_res = mysqli_query($conn, "SELECT DISTINCT subject_name FROM teacher_subjects 
                WHERE class_name = '$escaped_class'
                   OR REPLACE(REPLACE(REPLACE(class_name, ' ', ''), '(', ''), ')', '') LIKE '%$escaped_normalized%'
                   OR class_name LIKE '%1st Year (ICS)%'
                   OR class_name LIKE '%1st(ICS)%'");

// Attendance tracking query bridge
$att_query = mysqli_query($conn, "SELECT status FROM attendance WHERE student_id = '$real_id' OR student_id = '$real_roll_no' OR student_id = '$real_custom_id'");
$total_days = ($att_query) ? mysqli_num_rows($att_query) : 0;
$present_days = 0;

if ($total_days > 0) {
    while($row = mysqli_fetch_assoc($att_query)) { 
        if(strcasecmp(trim($row['status']), 'Present') == 0) {
            $present_days++; 
        }
    }
}
$attendance_per = ($total_days > 0) ? round(($present_days / $total_days) * 100) : 0;

// FIXED UNION QUERY: Clean combined fetch logic matching your exact dashboard visualization format
$notice_sql = "
    (SELECT title, content AS message, created_at, 'Admin Announcement' AS source_type, '' AS instructor, '' AS dept
     FROM admin_notices)
    UNION ALL
    (SELECT tn.title, tn.content AS message, tn.created_at, 'Teacher Notice' AS source_type, t.full_name AS instructor, t.department AS dept
     FROM teacher_notices tn
     JOIN teachers t ON tn.teacher_id = t.id
     WHERE tn.class_id = '$my_class_id' 
        OR tn.class_id = '1' 
        OR tn.class_id = '$real_id'
        OR tn.class_id = '$real_custom_id')
    ORDER BY created_at DESC";

$notice_query = mysqli_query($conn, $notice_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | CMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    if (file_exists('../includes/student_theme.php')) {
        include '../includes/student_theme.php'; 
    }
    ?>
    
    <style>
        .dashboard-welcome-banner {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: #ffffff;
            padding: 32px;
            border-radius: var(--card-radius);
            margin-bottom: 32px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
            position: relative;
            overflow: hidden;
        }
        .dashboard-welcome-banner::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(37, 99, 235, 0.05);
            border-radius: 50%;
            top: -100px;
            right: -100px;
        }
        .dashboard-welcome-banner h2 { margin: 0; font-size: 26px; font-weight: 800; }
        .dashboard-welcome-banner p { margin: 6px 0 0 0; opacity: 0.75; font-size: 14px; font-weight: 500; }

        .metrics-card-matrix {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .metric-component-card {
            background: var(--surface-card);
            border: 1px solid var(--border-color);
            border-radius: var(--card-radius);
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }

        .metric-header-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .profile-data-row {
            margin-bottom: 12px;
        }
        .profile-data-row:last-child { margin-bottom: 0; }
        .profile-data-row small { display: block; color: var(--text-muted); font-size: 11px; font-weight: 600; text-transform: uppercase; }
        .profile-data-row div { font-size: 16px; font-weight: 700; color: var(--text-main); margin-top: 2px; }

        .attendance-analytics-box {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .radial-progress-ring {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            flex-shrink: 0;
            box-shadow: inset 0 0 0 8px #f1f5f9;
        }
        .radial-internal-value {
            width: 60px;
            height: 60px;
            background: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            color: var(--text-main);
            font-size: 14px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .attendance-text-details {
            display: flex;
            flex-direction: column;
            gap: 4px;
            font-size: 13px;
        }
        .attendance-text-details strong { color: var(--text-main); font-weight: 700; }
        .attendance-text-details span { color: var(--text-muted); }

        .subject-badge-stack {
            display: flex;
            flex-direction: column;
            gap: 8px;
            max-height: 140px;
            overflow-y: auto;
            padding-right: 4px;
        }
        .subject-badge-row {
            background: #f8fafc;
            border: 1px solid var(--border-color);
            padding: 10px 14px;
            border-radius: var(--input-radius);
            font-size: 13px;
            font-weight: 600;
            color: var(--text-main);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .bulletin-container-panel {
            background: var(--surface-card);
            border: 1px solid var(--border-color);
            border-radius: var(--card-radius);
            padding: 32px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }
        .bulletin-container-panel h3 { margin: 0 0 24px 0; font-size: 18px; font-weight: 800; color: var(--text-main); display: flex; align-items: center; gap: 10px; }

        .notice-feed-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .notice-item-node {
            background: #f8fafc;
            border: 1px solid var(--border-color);
            padding: 20px;
            border-radius: var(--input-radius);
        }
        .notice-node-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            flex-wrap: wrap;
            gap: 10px;
        }
        .notice-channel-tag {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 50px;
            letter-spacing: 0.25px;
        }
        .tag-admin { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
        .tag-teacher { background: rgba(37, 99, 235, 0.1); color: #2563eb; }
        
        .notice-item-node h4 { margin: 0 0 6px 0; color: var(--text-main); font-weight: 700; font-size: 15px; }
        .notice-item-node p { margin: 0; color: #475569; line-height: 1.6; font-size: 13.5px; white-space: pre-line; }
        .notice-origin-foot { display: block; margin-top: 8px; color: #64748b; font-size: 11.5px; font-weight: 500; }
    </style>
</head>
<body>

    <?php 
    if (file_exists('../includes/student_sidebar.php')) include '../includes/student_sidebar.php'; 
    if (file_exists('../includes/student_navbar.php')) include '../includes/student_navbar.php'; 
    ?>

    <main class="student-main-wrapper" style="padding: 20px; margin-left: 260px;">
        
        <div class="dashboard-welcome-banner">
            <h2>Assalam-o-Alaikum, <?php echo htmlspecialchars($student_name); ?>! 👋</h2>
            <p>Welcome back to your workspace station. Here is your operational overview profile metrics context for today, <?php echo date('F d, Y'); ?>.</p>
        </div>

        <div class="metrics-card-matrix">
            
            <div class="metric-component-card premium-hover-effect" style="border-top: 4px solid var(--primary-brand);">
                <div class="metric-header-title" style="color: var(--primary-brand);">
                    <i class="fa-solid fa-address-card"></i> Academic Profile Context
                </div>
                <div class="profile-data-row">
                    <small>Assigned Classroom Track</small>
                    <div><?php echo htmlspecialchars($current_class); ?></div>
                </div>
                <div class="profile-data-row" style="margin-top: 14px;">
                    <small>Official Campus Roll Number</small>
                    <div><?php echo htmlspecialchars($real_roll_no); ?></div>
                </div>
            </div>

            <div class="metric-component-card premium-hover-effect" style="border-top: 4px solid var(--success-emerald);">
                <div class="metric-header-title" style="color: var(--success-emerald);">
                    <i class="fa-solid fa-calendar-check"></i> Attendance Health Status
                </div>
                <div class="attendance-analytics-box">
                    <?php 
                        $status_color = ($attendance_per >= 75) ? 'var(--success-emerald)' : 'var(--danger-rose)';
                    ?>
                    <div class="radial-progress-ring" style="background: conic-gradient(<?php echo $status_color; ?> <?php echo $attendance_per * 3.6; ?>deg, #e2e8f0 0deg);">
                        <div class="radial-internal-value">
                            <?php echo $attendance_per; ?>%
                        </div>
                    </div>
                    <div class="attendance-text-details">
                        <div><strong><?php echo $present_days; ?> Days</strong> <span>Present</span></div>
                        <div><strong><?php echo $total_days; ?> Days</strong> <span>Total Sessions tracked</span></div>
                    </div>
                </div>
            </div>

            <div class="metric-component-card premium-hover-effect" style="border-top: 4px solid var(--warning-amber);">
                <div class="metric-header-title" style="color: var(--warning-amber);">
                    <i class="fa-solid fa-book-bookmark"></i> Registered Curriculum
                </div>
                <div class="subject-badge-stack">
                    <?php if($courses_res && mysqli_num_rows($courses_res) > 0): ?>
                        <?php while($c = mysqli_fetch_assoc($courses_res)): ?>
                            <div class="subject-badge-row">
                                <span><?php echo ucwords(htmlspecialchars($c['subject_name'])); ?></span>
                                <i class="fa-solid fa-circle-check" style="font-size: 11px; color: var(--success-emerald);"></i>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div style="color: var(--text-muted); font-size: 13px; font-style: italic; text-align: center; margin: auto 0;">No active courses assigned.</div>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <div class="bulletin-container-panel">
            <h3><i class="fa-solid fa-bullhorn" style="color: var(--primary-brand);"></i> Official Announcement Ledger</h3>
            <div class="notice-feed-list">
                <?php if ($notice_query && mysqli_num_rows($notice_query) > 0): ?>
                    <?php while($notice = mysqli_fetch_assoc($notice_query)): ?>
                        <div class="notice-item-node">
                            <div class="notice-node-meta">
                                <?php if($notice['source_type'] === 'Admin Announcement'): ?>
                                    <span class="notice-channel-tag tag-admin">
                                        <i class="fa-solid fa-shield-halved"></i> Admin
                                    </span>
                                <?php else: ?>
                                    <span class="notice-channel-tag tag-teacher">
                                        <i class="fa-solid fa-chalkboard-user"></i> Teacher: <?php echo htmlspecialchars($notice['instructor']); ?>
                                    </span>
                                <?php endif; ?>
                                <small style="color: var(--text-muted); font-weight: 600; font-size: 12px;">
                                    <i class="fa-regular fa-clock"></i> <?php echo isset($notice['created_at']) ? date('d M Y, h:i A', strtotime($notice['created_at'])) : date('d M Y'); ?>
                                </small>
                            </div>
                            <h4><?php echo htmlspecialchars($notice['title'] ?? 'Official Update'); ?></h4>
                            <p><?php echo nl2br(htmlspecialchars($notice['message'] ?? '')); ?></p>
                            
                            <?php if(!empty($notice['dept'])): ?>
                                <small class="notice-origin-foot">
                                    <i class="fa-solid fa-building-user"></i> Department: <?php echo htmlspecialchars($notice['dept']); ?>
                                </small>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="text-align: center; padding: 40px; color: var(--text-muted); font-size: 13.5px; font-style: italic; background: #f8fafc; border-radius: var(--input-radius); border: 1px dashed var(--border-color);">
                        <i class="fa-regular fa-folder-open" style="display: block; font-size: 32px; color: #cbd5e1; margin-bottom: 8px;"></i>
                        No active announcements or specific classroom notices posted for your profile.
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </main>

<?php if (file_exists('../includes/footer.php')) include '../includes/footer.php'; ?>
</body>
</html>