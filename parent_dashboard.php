<?php 
// 1. Incorporate the Global Protection Gate Handler
require_once '../includes/auth_check.php';

// Blocks access instantly if the active session is not an authenticated parent profile
verify_session_clearance('parents');

// 2. Include the database connection
include "../db_connect.php";

$parent_id = $_SESSION['user_id'];

// 3. Fetch Parent & Linked Student Details 
$query = "SELECT p.full_name as parent_name, s.id as s_pk, s.full_name as student_name, 
                 s.class_name, s.roll_no 
          FROM parents p 
          JOIN students s ON p.student_roll_no = s.roll_no 
          WHERE p.id = '$parent_id'";

$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// Fallback safety barrier check if mapping fails
if (!$data) {
    echo "<div style='color: #ef4444; text-align: center; margin-top: 100px; font-family: system-ui, sans-serif; background: #fef2f2; padding: 40px; border-radius: 12px; max-width: 500px; margin-left: auto; margin-right: auto; border: 1px solid #fca5a5;'>
            <i class='fa-solid fa-triangle-exclamation' style='font-size: 48px;'></i>
            <h2 style='margin: 16px 0 8px 0; font-size: 20px;'>Linked Student Record Missing</h2>
            <p style='color: #64748b; font-size: 14px; margin-bottom: 24px;'>Parent parameters found, but the recorded 'student_roll_no' does not match any active student profile entries.</p>
            <a href='../login.php' style='background: #2563eb; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 14px;'>Return to Sign In</a>
          </div>";
    exit();
}

$student_pk = $data['s_pk'];
$class_name = $data['class_name'];

// Store active student variables into the session array so the message center knows who the child is automatically
$_SESSION['active_student_id'] = $student_pk;

// 4. Fetch Real-Time Data sets using standard mysqli
$att_query    = "SELECT * FROM attendance WHERE student_id = '$student_pk' ORDER BY attendance_date DESC";
$att_result   = mysqli_query($conn, $att_query);

$marks_query  = "SELECT * FROM marks WHERE student_id = '$student_pk' ORDER BY created_at DESC LIMIT 4";
$marks_result = mysqli_query($conn, $marks_query);

$sub_query    = "SELECT subject_name FROM teacher_subjects WHERE class_name = '$class_name'";
$sub_result   = mysqli_query($conn, $sub_query);


// FIXED LOGIC: Mapping class identifier safely without hitting the classes table column error
$target_class_id = 1; 
if (strpos($class_name, '2nd') !== false) {
    $target_class_id = 2;
}


// FIXED SQL QUERY: Using correct structures completely isolated from classes table errors
$notice_sql = "
    (SELECT title, content AS message, created_at, 'Global' AS scope 
     FROM admin_notices)
    UNION ALL
    (SELECT title, content AS message, created_at, 'Class Specific' AS scope
     FROM teacher_notices
     WHERE class_id = '$target_class_id')
    ORDER BY created_at DESC LIMIT 3";

$notice_query = mysqli_query($conn, $notice_sql);


// CALCULATE ATTENDANCE METRICS RATIO DYNAMICALLY FOR THE KPI HEADER CARD
$att_present_count = 0;
$att_total_count = 0;
$attendance_ratio = 100;

$calc_att_query = "SELECT status, COUNT(*) as count FROM attendance WHERE student_id = '$student_pk' GROUP BY status";
$calc_att_result = mysqli_query($conn, $calc_att_query);
while ($row = mysqli_fetch_assoc($calc_att_result)) {
    if ($row['status'] == 'Present') {
        $att_present_count = $row['count'];
    }
    $att_total_count += $row['count'];
}
if ($att_total_count > 0) {
    $attendance_ratio = round(($att_present_count / $att_total_count) * 100);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parent Observer Matrix | Portal Overview</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    // Injects the centralized master styling property metrics
    if (file_exists('../includes/parent_theme.php')) {
        include '../includes/parent_theme.php'; 
    }
    ?>
    
    <style>
        /* PAGE SUB-HEADER METRIC SUMMARY BANNER */
        .pd-intro-header {
            margin-bottom: 32px;
            border-left: 4px solid var(--primary-brand);
            padding-left: 16px;
        }
        .pd-intro-header h1 { margin: 0; font-size: 24px; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px; }
        .pd-intro-header p { margin: 4px 0 0 0; font-size: 14px; color: var(--text-muted); }

        /* HERO CARD FOR LINKED STUDENT INFORMATION Profile */
        .student-profile-banner {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--card-radius);
            padding: 24px;
            margin-bottom: 32px;
            box-shadow: var(--premium-shadow);
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 20px;
            align-items: center;
        }
        .sp-identity p { margin: 0; font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
        .sp-identity h2 { margin: 4px 0 0 0; font-size: 22px; font-weight: 800; color: var(--primary-brand); }
        
        .sp-meta-block {
            border-left: 1px solid var(--border-color);
            padding-left: 20px;
        }
        .sp-meta-block p { margin: 0; font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; }
        .sp-meta-block span { display: block; margin-top: 4px; font-size: 15px; font-weight: 600; color: var(--text-main); }

        /* SUMMARY SCORE/RATIO METRIC TILES MESH */
        .pd-metric-mesh {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }
        .metric-tile {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--card-radius);
            padding: 20px 24px;
            box-shadow: var(--premium-shadow);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .mt-details h3 { margin: 0; font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
        .mt-details .mt-value { font-size: 24px; font-weight: 800; color: var(--text-main); margin-top: 6px; display: block; }
        .mt-details .mt-sub { font-size: 12px; color: var(--text-muted); margin-top: 2px; display: block; }
        
        .mt-icon-wrapper {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }
        .icon-blue { background: rgba(37, 99, 235, 0.08); color: var(--primary-brand); }
        .icon-emerald { background: rgba(16, 185, 129, 0.08); color: var(--success-emerald); }

        /* SPLIT SCREEN WORKSPACE LAYOUT PANELS */
        .pd-grid-workspace {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 32px;
            align-items: start;
        }

        .pd-panel-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--card-radius);
            padding: 24px;
            box-shadow: var(--premium-shadow);
            margin-bottom: 32px;
        }
        .pd-panel-title {
            margin: 0 0 20px 0;
            font-size: 15px;
            font-weight: 700;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .pd-panel-title i { color: var(--text-muted); }

        /* SUBJECTS TRACKING SIDE LIST */
        .subject-clean-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-bottom: 1px solid var(--border-color);
            font-size: 14px;
            font-weight: 500;
            color: var(--text-main);
        }
        .subject-clean-item:last-child { border-bottom: none; }
        .subject-clean-item i { color: var(--primary-brand); font-size: 14px; }

        /* TIMELINE ANNOUNCEMENT LAYOUT NODES */
        .announcement-stack { display: flex; flex-direction: column; gap: 16px; }
        .announcement-node {
            background: #f8fafc;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 16px;
        }
        .an-meta { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
        .an-pill { background: rgba(37, 99, 235, 0.08); color: var(--primary-brand); font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 4px; text-transform: uppercase; }
        .an-time { font-size: 11px; color: var(--text-muted); font-weight: 500; }
        .an-title { margin: 0 0 6px 0; font-size: 14px; font-weight: 700; color: var(--text-main); }
        .an-msg { margin: 0; font-size: 13px; color: var(--text-muted); line-height: 1.5; white-space: pre-line; }

        /* PREMIUM TABULAR DATA DISPLAY SHEETS */
        .pd-data-sheet-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }
        .pd-data-sheet-table th {
            padding: 12px 16px;
            background: #f8fafc;
            color: var(--text-muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 700;
            border-bottom: 2px solid #f1f5f9;
        }
        .pd-data-sheet-table td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-main);
        }
        .pd-data-sheet-table tr:last-child td { border-bottom: none; }
        
        .score-display-pill {
            background: rgba(37, 99, 235, 0.06);
            color: var(--primary-brand);
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 13px;
        }

        /* RESPONSIVE LAYOUT VIEWS BREAKPOINTS */
        @media (max-width: 1100px) {
            .pd-grid-workspace { grid-template-columns: 1fr; }
            .student-profile-banner { grid-template-columns: 1fr; gap: 14px; }
            .sp-meta-block { border-left: none; padding-left: 0; border-top: 1px solid var(--border-color); padding-top: 10px; }
        }
    </style>
</head>
<body>

    <?php 
    // Injects structural design navigation scaffolding
    if (file_exists('../includes/parent_sidebar.php')) include '../includes/parent_sidebar.php'; 
    if (file_exists('../includes/parent_navbar.php')) include '../includes/parent_navbar.php'; 
    ?>

    <div class="parent-main-wrapper" style="padding: 20px; margin-left: 260px;">
        
        <div class="pd-intro-header">
            <h1>Observer Performance Overview</h1>
            <p>Track your child's instructional milestones, lesson attendance logs, and verified marks registry reports.</p>
        </div>

        <div class="student-profile-banner">
            <div class="sp-identity">
                <p>Actively Monitored Ward Profile</p>
                <h2><?php echo htmlspecialchars($data['student_name'] ?? ''); ?></h2>
            </div>
            <div class="sp-meta-block">
                <p>Institutional Roll Position</p>
                <span>#<?php echo htmlspecialchars($data['roll_no'] ?? ''); ?></span>
            </div>
            <div class="sp-meta-block">
                <p>Assigned Academic Class</p>
                <span><?php echo htmlspecialchars($data['class_name'] ?? ''); ?></span>
            </div>
        </div>

        <div class="pd-metric-mesh">
            <div class="metric-tile">
                <div class="mt-details">
                    <h3>Attendance Ratio</h3>
                    <span class="mt-value"><?php echo $attendance_ratio; ?>%</span>
                    <span class="mt-sub">Total Evaluated Sessions: <?php echo $att_total_count; ?> Sessions</span>
                </div>
                <div class="mt-icon-wrapper <?php echo ($attendance_ratio >= 75) ? 'icon-emerald' : 'icon-blue'; ?>">
                    <i class="fa-solid fa-user-check"></i>
                </div>
            </div>

            <div class="metric-tile">
                <div class="mt-details">
                    <h3>Active Course Count</h3>
                    <span class="mt-value"><?php echo ($sub_result) ? mysqli_num_rows($sub_result) : 0; ?></span>
                    <span class="mt-sub">Syllabus Subjects Tracked</span>
                </div>
                <div class="mt-icon-wrapper icon-blue">
                    <i class="fa-solid fa-book-bookmark"></i>
                </div>
            </div>
        </div>

        <div class="pd-grid-workspace">
            
            <div class="pd-panel-card" style="padding: 20px 16px;">
                <h3 class="pd-panel-title" style="padding-left: 10px;">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>Tracked Subjects</span>
                </h3>
                <div>
                    <?php if ($sub_result && mysqli_num_rows($sub_result) > 0): ?>
                        <?php while($sub = mysqli_fetch_assoc($sub_result)): ?>
                            <div class="subject-clean-item">
                                <i class="fa-regular fa-bookmark"></i>
                                <span><?php echo htmlspecialchars($sub['subject_name']); ?></span>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div style="padding: 20px; text-align: center; color: var(--text-muted); font-style: italic; font-size: 13px;">
                            No curriculum lines matched.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div>
                
                <div class="pd-panel-card">
                    <h3 class="pd-panel-title">
                        <i class="fa-solid fa-bullhorn"></i>
                        <span>Campus Notice Bulletins</span>
                    </h3>
                    <div class="announcement-stack">
                        <?php if ($notice_query && mysqli_num_rows($notice_query) > 0): ?>
                            <?php while($notice = mysqli_fetch_assoc($notice_query)): ?>
                                <div class="announcement-node">
                                    <div class="an-meta">
                                        <span class="an-pill">Scope: <?php echo htmlspecialchars($notice['scope'] ?? 'Global'); ?></span>
                                        <span class="an-time"><i class="fa-regular fa-clock"></i> <?php echo isset($notice['created_at']) ? date('d M Y, h:i A', strtotime($notice['created_at'])) : date('d M Y'); ?></span>
                                    </div>
                                    <h4 class="an-title"><?php echo htmlspecialchars($notice['title'] ?? 'Notice Announcement'); ?></h4>
                                    <p class="an-msg"><?php echo htmlspecialchars($notice['message'] ?? 'No text provided'); ?></p>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div style="padding: 30px; text-align: center; border: 1px dashed var(--border-color); border-radius: 8px; color: var(--text-muted); font-size: 13px;">
                                No recent institutional notices found for this channel profile context.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="pd-panel-card">
                    <h3 class="pd-panel-title">
                        <i class="fa-solid fa-signature"></i>
                        <span>Recent Assessment Report Publications</span>
                    </h3>
                    <div style="overflow-x: auto;">
                        <table class="pd-data-sheet-table">
                            <thead>
                                <tr>
                                    <th>Course Subject Name</th>
                                    <th>Exam Term type</th>
                                    <th>Score Earned</th>
                                    <th>Total Weight Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($marks_result && mysqli_num_rows($marks_result) > 0): ?>
                                    <?php while($m = mysqli_fetch_assoc($marks_result)): ?>
                                        <tr>
                                            <td style="font-weight: 600; color: var(--text-main);"><?php echo htmlspecialchars($m['subject_name']); ?></td>
                                            <td style="color: var(--text-muted); font-weight: 500;"><?php echo htmlspecialchars($m['exam_type']); ?></td>
                                            <td><span class="score-display-pill"><?php echo htmlspecialchars($m['marks_obtained']); ?></span></td>
                                            <td style="color: var(--text-muted); font-weight: 600;"><?php echo htmlspecialchars($m['total_marks']); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" style="padding: 24px; text-align: center; color: var(--text-muted);">
                                            No published assessment metrics found logged for this student roll block identifier.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <?php if (file_exists('../includes/footer.php')) include "../includes/footer.php"; ?>
</body>
</html>