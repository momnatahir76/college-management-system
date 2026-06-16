<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'parents') {
    header("Location: ../login.php");
    exit();
}

include "../db_connect.php";

$parent_id = $_SESSION['user_id'];

// Resolve child keys using correct relationship linkages
$query = "SELECT s.id as s_pk, s.full_name as student_name, s.class_name, s.roll_no 
          FROM parents p 
          JOIN students s ON p.student_roll_no = s.roll_no 
          WHERE p.id = '$parent_id'";

$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    exit("<div style='padding: 50px; text-align: center; font-family: sans-serif; color: red;'>Security Context Error: Ward identity mapping missing.</div>");
}

$student_pk = $data['s_pk'];

// Pull grading context metrics 
$marks_master_query = "SELECT * FROM marks WHERE student_id = '$student_pk' ORDER BY created_at DESC";
$marks_master_result = mysqli_query($conn, $marks_master_query);

$total_exams_logged = 0;
$accumulated_earned_marks = 0;
$accumulated_total_marks = 0;
$academic_performance_average = 0;

if ($marks_master_result) {
    $total_exams_logged = mysqli_num_rows($marks_master_result);
    
    while ($calc_row = mysqli_fetch_assoc($marks_master_result)) {
        $accumulated_earned_marks += $calc_row['marks_obtained'];
        $accumulated_total_marks  += $calc_row['total_marks'];
    }
    
    if ($accumulated_total_marks > 0) {
        $academic_performance_average = round(($accumulated_earned_marks / $accumulated_total_marks) * 100, 1);
    }
    
    if ($total_exams_logged > 0) {
        mysqli_data_seek($marks_master_result, 0);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Performance Sheets | Parent Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php include '../includes/parent_theme.php'; ?>
    
    <style>
        .pg-intro-header {
            margin-bottom: 32px;
            border-left: 4px solid var(--primary-brand);
            padding-left: 16px;
        }
        .pg-intro-header h1 { margin: 0; font-size: 24px; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px; }
        .pg-intro-header p { margin: 4px 0 0 0; font-size: 14px; color: var(--text-muted); }

        .pg-kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }
        .pg-kpi-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--card-radius);
            padding: 24px;
            box-shadow: var(--premium-shadow);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .pg-kpi-info h4 { margin: 0; font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
        .pg-kpi-info span { display: block; margin-top: 6px; font-size: 24px; font-weight: 800; color: var(--text-main); }
        .pg-kpi-info p { margin: 4px 0 0 0; font-size: 12px; color: var(--text-muted); }
        .pg-kpi-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
        .icon-blue { background: rgba(37, 99, 235, 0.08); color: var(--primary-brand); }
        .icon-emerald { background: rgba(16, 185, 129, 0.08); color: var(--success-emerald); }
        .icon-amber { background: rgba(245, 158, 11, 0.08); color: var(--warning-amber); }

        .pg-report-panel {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--card-radius);
            padding: 28px;
            box-shadow: var(--premium-shadow);
        }
        .pg-panel-title { margin: 0 0 24px 0; font-size: 16px; font-weight: 700; color: var(--text-main); display: flex; align-items: center; gap: 10px; }
        .pg-premium-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
        .pg-premium-table th { padding: 14px 16px; background: #f8fafc; color: var(--text-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.75px; font-weight: 700; border-bottom: 2px solid #f1f5f9; }
        .pg-premium-table td { padding: 14px 16px; border-bottom: 1px solid #f1f5f9; color: var(--text-main); }
        .pg-premium-table tr:last-child td { border-bottom: none; }
        .score-pill { background: rgba(37, 99, 235, 0.06); color: var(--primary-brand); padding: 6px 12px; border-radius: 6px; font-weight: 700; font-size: 14px; display: inline-block; }
        .term-badge { background: #f1f5f9; color: var(--text-main); padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600; text-transform: uppercase; }
    </style>
</head>
<body>

    <?php 
    include '../includes/parent_sidebar.php'; 
    include '../includes/parent_navbar.php'; 
    ?>

    <div class="parent-main-wrapper">
        
        <div class="pg-intro-header">
            <h1>Grades & Performance Analysis</h1>
            <p>Review comprehensive examination histories, published terms reports, and grading records for **<?php echo htmlspecialchars($data['student_name']); ?>**.</p>
        </div>

        <div class="pg-kpi-grid">
            <div class="pg-kpi-card">
                <div class="pg-kpi-info">
                    <h4>Cumulative Performance Ratio</h4>
                    <span><?php echo $academic_performance_average; ?>%</span>
                    <p>Average aggregate weighting score value</p>
                </div>
                <div class="pg-kpi-icon <?php echo ($academic_performance_average >= 50) ? 'icon-emerald' : 'icon-amber'; ?>">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
            </div>

            <div class="pg-kpi-card">
                <div class="pg-kpi-info">
                    <h4>Evaluated Examination Units</h4>
                    <span><?php echo $total_exams_logged; ?> Assessments</span>
                    <p>Total published testing records matched</p>
                </div>
                <div class="pg-kpi-icon icon-blue">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
            </div>
        </div>

        <div class="pg-report-panel">
            <h3 class="pg-panel-title">
                <i class="fa-solid fa-award" style="color: var(--text-muted);"></i>
                <span>Official Assessment Ledger Sheets</span>
            </h3>

            <div style="overflow-x: auto;">
                <table class="pg-premium-table">
                    <thead>
                        <tr>
                            <th style="width: 30%;">Course Subject Name</th>
                            <th style="width: 20%;">Examination Type Context</th>
                            <th style="width: 15%;">Marks Obtained</th>
                            <th style="width: 15%;">Total Weight Capacity</th>
                            <th style="width: 20%;">Faculty Evaluation Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($total_exams_logged > 0): ?>
                            <?php while ($mark = mysqli_fetch_assoc($marks_master_result)): ?>
                                <tr>
                                    <td style="font-weight: 600; color: var(--text-main);">
                                        <i class="fa-regular fa-file-lines" style="color: #cbd5e1; margin-right: 8px;"></i>
                                        <?php echo htmlspecialchars($mark['subject_name']); ?>
                                    </td>
                                    <td>
                                        <span class="term-badge">
                                            <?php echo htmlspecialchars($mark['exam_type']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="score-pill">
                                            <?php echo htmlspecialchars($mark['marks_obtained']); ?>
                                        </span>
                                    </td>
                                    <td style="font-weight: 600; color: var(--text-muted);">
                                        <?php echo htmlspecialchars($mark['total_marks']); ?> Points
                                    </td>
                                    <td style="color: var(--text-muted); font-size: 13px; font-style: italic;">
                                        <?php echo htmlspecialchars(!empty($mark['remarks']) ? $mark['remarks'] : 'No performance assessment commentary logged.'); ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="padding: 40px; text-align: center; color: var(--text-muted);">
                                    <i class="fa-solid fa-receipt" style="font-size: 32px; color: #cbd5e1; display: block; margin-bottom: 8px;"></i>
                                    No assessment report or grading card ledger metrics found logged under this student roll context.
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