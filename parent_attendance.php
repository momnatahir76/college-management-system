<?php
// Initialize session tracking securely before handling DOM renders
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Verify access security parameters 
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'parents') {
    header("Location: ../login.php");
    exit();
}

// 2. Pull down DB connection linkages
include "../db_connect.php";

$parent_id = $_SESSION['user_id'];

// 3. Re-verify parent identity mapping constraints to track down the correct student row references
$query = "SELECT s.id as s_pk, s.full_name as student_name, s.class_name, s.roll_no 
          FROM parents p 
          JOIN students s ON p.student_roll_no = s.roll_no 
          WHERE p.id = '$parent_id'";

$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    exit("<div style='padding: 50px; text-align: center; font-family: sans-serif; color: red;'>Security Context Error: Associated ward profile mapping parameters missed.</div>");
}

$student_pk = $data['s_pk'];

// 4. Fetch the complete structural historic record array set for this specific student index 
$att_master_query = "SELECT * FROM attendance WHERE student_id = '$student_pk' ORDER BY attendance_date DESC";
$att_master_result = mysqli_query($conn, $att_master_query);

// 5. Gather statistical summaries dynamically to feed our graphical badge markers upper widgets
$present_count = 0;
$absent_count = 0;
$leave_count = 0;
$total_records = 0;

$stats_query = "SELECT status, COUNT(*) as count FROM attendance WHERE student_id = '$student_pk' GROUP BY status";
$stats_result = mysqli_query($conn, $stats_query);

while ($stat_row = mysqli_fetch_assoc($stats_result)) {
    if ($stat_row['status'] == 'Present') { $present_count = $stat_row['count']; }
    elseif ($stat_row['status'] == 'Absent') { $absent_count = $stat_row['count']; }
    elseif ($stat_row['status'] == 'Leave') { $leave_count = $stat_row['count']; }
    $total_records += $stat_row['count'];
}

$net_ratio = ($total_records > 0) ? round(($present_count / $total_records) * 100) : 100;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Tracking Ledger | Parent Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    // Injects standardized theme properties effortlessly
    include '../includes/parent_theme.php'; 
    ?>
    
    <style>
        /* PAGE SUB-HEADER NAVIGATION ARCHITECTURE */
        .pa-intro-header {
            margin-bottom: 32px;
            border-left: 4px solid var(--primary-brand);
            padding-left: 16px;
        }
        .pa-intro-header h1 { margin: 0; font-size: 24px; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px; }
        .pa-intro-header p { margin: 4px 0 0 0; font-size: 14px; color: var(--text-muted); }

        /* MAIN DATA CARD TABLE SHEET CONTAINER */
        .pa-ledger-panel {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--card-radius);
            padding: 28px;
            box-shadow: var(--premium-shadow);
        }

        .pa-panel-title {
            margin: 0 0 24px 0;
            font-size: 16px;
            font-weight: 700;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* DATA ROW TABLES ARCHITECTURE FORMATTING */
        .pa-premium-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }
        .pa-premium-table th {
            padding: 14px 16px;
            background: #f8fafc;
            color: var(--text-muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.75px;
            font-weight: 700;
            border-bottom: 2px solid #f1f5f9;
        }
        .pa-premium-table td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-main);
        }
        .pa-premium-table tr:last-child td { border-bottom: none; }

        /* PREMIUM DYNAMIC STATE BADGE PILLS */
        .att-pill-badge {
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid transparent;
        }
        .badge-present { background: #f0fdf4; color: #166534; border-color: #bbf7d0; }
        .badge-absent { background: #fef2f2; color: #991b1b; border-color: #fca5a5; }
        .badge-leave { background: #fff7ed; color: #c2410c; border-color: #ffedd5; }
    </style>
</head>
<body>

    <?php 
    // Injects sidebar panel and header layout views
    include '../includes/parent_sidebar.php'; 
    include '../includes/parent_navbar.php'; 
    ?>

    <div class="parent-main-wrapper" style="padding: 20px; margin-left: 260px;">
        
        <div class="pa-intro-header">
            <h1>Attendance Tracking Ledger</h1>
            <p>Review comprehensive historical timelines and attendance tracking summaries calculated directly for <?php echo htmlspecialchars($data['student_name']); ?>.</p>
        </div>

        <div class="pa-ledger-panel">
            <h3 class="pa-panel-title">
                <i class="fa-solid fa-calendar-days" style="color: var(--text-muted);"></i>
                <span>Complete Historical Timeline Log Entries</span>
            </h3>

            <div style="overflow-x: auto;">
                <table class="pa-premium-table">
                    <thead>
                        <tr>
                            <th style="width: 30%;">Calendar Record Date</th>
                            <th style="width: 25%;">Academic Classroom Scope</th>
                            <th style="width: 20%;">Attendance Verification Status</th>
                            <th style="width: 25%;">System Notes / Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($att_master_result && mysqli_num_rows($att_master_result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($att_master_result)): ?>
                                <tr>
                                    <td style="font-weight: 600; color: var(--text-main);">
                                        <i class="fa-regular fa-calendar" style="color: #cbd5e1; margin-right: 6px;"></i>
                                        <?php echo date('d F Y', strtotime($row['attendance_date'])); ?>
                                    </td>
                                    <td style="color: var(--text-muted); font-weight: 500;">
                                        <?php echo htmlspecialchars($data['class_name']); ?>
                                    </td>
                                    <td>
                                        <?php
                                        $status = $row['status'];
                                        if ($status === 'Present') {
                                            echo '<span class="att-pill-badge badge-present"><i class="fa-solid fa-circle-check"></i> Present</span>';
                                        } elseif ($status === 'Absent') {
                                            echo '<span class="att-pill-badge badge-absent"><i class="fa-solid fa-circle-xmark"></i> Absent</span>';
                                        } else {
                                            echo '<span class="att-pill-badge badge-leave"><i class="fa-solid fa-envelope"></i> Leave</span>';
                                        }
                                        ?>
                                    </td>
                                    <td style="color: var(--text-muted); font-size: 13px;">
                                        <?php echo htmlspecialchars(!empty($row['remarks']) ? $row['remarks'] : 'No institutional tracking comments.'); ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="padding: 40px; text-align: center; color: var(--text-muted);">
                                    <i class="fa-solid fa-folder-open" style="font-size: 32px; color: #cbd5e1; display: block; margin-bottom: 8px;"></i>
                                    No tracked attendance log data entries found registered for this child context record.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <?php include "../includes/footer.php"; ?>
</body>
</html>