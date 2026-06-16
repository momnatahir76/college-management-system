<?php
session_start();
include "../db_connect.php";

// Authorization check 
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teachers') {
    header("Location: ../login.php");
    exit();
}

$success_msg = "";

if (isset($_POST['upload_marks'])) {
    $teacher_id   = $_SESSION['user_id']; // Ab yeh login_process se sahi numeric ID uthaye ga
    $subject_name = mysqli_real_escape_string($conn, $_POST['subject_name']);
    $exam_type    = mysqli_real_escape_string($conn, $_POST['exam_type']);
    $total_marks  = (int)$_POST['total_marks'];
    
    // Matched array input name attribute with HTML form array key ('obtained')
    $marks_data   = isset($_POST['obtained']) ? $_POST['obtained'] : []; 

    if (!empty($marks_data)) {
        foreach ($marks_data as $student_id => $obtained) {
            $student_id = (int)$student_id;
            $obtained   = (int)$obtained;

            // Validation: Obtained marks cannot be higher than total
            if ($obtained > $total_marks) continue;

            // Secure Prepared Statement for checking existing duplicate records
            $check_stmt = mysqli_prepare($conn, "SELECT id FROM marks WHERE student_id=? AND subject_name=? AND exam_type=?");
            mysqli_stmt_bind_param($check_stmt, "iss", $student_id, $subject_name, $exam_type);
            mysqli_stmt_execute($check_stmt);
            mysqli_stmt_store_result($check_stmt);
            
            if (mysqli_stmt_num_rows($check_stmt) > 0) {
                mysqli_stmt_close($check_stmt);
                // Secure Prepared Statement for UPDATE
                $query = "UPDATE marks SET marks_obtained=?, total_marks=?, teacher_id=? 
                          WHERE student_id=? AND subject_name=? AND exam_type=?";
                $action_stmt = mysqli_prepare($conn, $query);
                mysqli_stmt_bind_param($action_stmt, "iiiiss", $obtained, $total_marks, $teacher_id, $student_id, $subject_name, $exam_type);
            } else {
                mysqli_stmt_close($check_stmt);
                // Secure Prepared Statement for INSERT
                $query = "INSERT INTO marks (student_id, teacher_id, subject_name, exam_type, marks_obtained, total_marks) 
                          VALUES (?, ?, ?, ?, ?, ?)";
                $action_stmt = mysqli_prepare($conn, $query);
                mysqli_stmt_bind_param($action_stmt, "iissii", $student_id, $teacher_id, $subject_name, $exam_type, $obtained, $total_marks);
            }
            
            if ($action_stmt) {
                mysqli_stmt_execute($action_stmt);
                mysqli_stmt_close($action_stmt);
            }
        }
        $success_msg = "Academic marks records synchronized and updated successfully!";
    }
}

include '../includes/header.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Grading System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    // Pulls your unified layout rules and CSS variables
    include '../includes/teacher_theme.php'; 
    ?>
    
    <style>
        /* PAGE SUB-HEADER METRIC BAR */
        .page-intro-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            border-left: 4px solid var(--primary-brand);
            padding-left: 16px;
        }
        .page-intro-header h1 { margin: 0; font-size: 24px; font-weight: 700; color: var(--text-main); }
        .page-intro-header p { margin: 4px 0 0 0; font-size: 14px; color: var(--text-muted); }

        /* SaaS CONTROL FILTER GRID PANEL */
        .grading-filter-panel {
            background: var(--surface-card);
            border: 1px solid var(--border-color);
            border-radius: var(--card-radius);
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .filter-field-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .filter-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .modern-select-box, .modern-numeric-field {
            width: 100%;
            padding: 11px 14px;
            border-radius: var(--input-radius);
            border: 1px solid var(--border-color);
            font-size: 14px;
            font-weight: 500;
            color: var(--text-main);
            background-color: #ffffff;
            outline: none;
            box-sizing: border-box;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .modern-select-box:focus, .modern-numeric-field:focus {
            border-color: var(--primary-brand);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        /* PREMIUM DATAGRID TABLE SPECIFICATIONS */
        .marks-table-surface {
            width: 100%;
            border-collapse: collapse;
        }
        .marks-table-surface th {
            background: #f8fafc;
            padding: 14px 16px;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 700;
            color: var(--text-muted);
            border-bottom: 2px solid var(--border-color);
            letter-spacing: 0.5px;
        }
        .marks-table-surface td {
            padding: 14px 16px;
            font-size: 14px;
            color: var(--text-main);
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .roll-no-badge {
            background: #f1f5f9;
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: 700;
            color: #475569;
            font-size: 13px;
        }

        .class-tag-badge {
            background: #eff6ff;
            color: var(--primary-brand);
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
            border: 1px solid #dbeafe;
        }

        /* COMPACT SCORE ENTER INPUT INPUTS */
        .inline-score-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .modern-score-input {
            width: 85px;
            padding: 8px 10px;
            border-radius: var(--input-radius);
            border: 1.5px solid var(--border-color);
            text-align: center;
            font-weight: 700;
            color: var(--primary-brand);
            font-size: 14px;
            outline: none;
            transition: all 0.2s;
        }
        .modern-score-input:focus {
            border-color: var(--primary-brand);
            background: #fafafa;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.08);
        }

        /* BUTTONS AND INTERACTION DECORATORS */
        .action-footer-bar {
            margin-top: 32px;
            text-align: right;
            border-top: 1px solid var(--border-color);
            padding-top: 24px;
        }

        .btn-submit-grading {
            background: var(--primary-brand);
            color: #ffffff;
            border: none;
            padding: 12px 28px;
            border-radius: var(--input-radius);
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
        }
        .btn-submit-grading:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.2);
        }

        .alert-success-banner {
            background: #ecfdf5;
            color: #047857;
            padding: 16px;
            border-radius: var(--card-radius);
            margin-bottom: 24px;
            font-weight: 600;
            font-size: 14px;
            border: 1px solid #a7f3d0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        @media (max-width: 768px) {
            .page-intro-header { flex-direction: column; align-items: flex-start; gap: 12px; }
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
                <h1>Academic Grading System</h1>
                <p>Input dynamic student examination points weight scales and broadcast records safely.</p>
            </div>
        </div>

        <?php if(!empty($success_msg)): ?>
            <div class="alert-success-banner">
                <i class="fa-solid fa-circle-check"></i> <?php echo $success_msg; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            
            <div class="grading-filter-panel">
                <div class="filter-field-group">
                    <label class="filter-label">Target Course Subject</label>
                    <select name="subject_name" class="modern-select-box" required>
                        <option value="" disabled selected>Choose subject...</option>
                        <?php
                        $sub_sql = "SELECT DISTINCT subject_name FROM teacher_subjects ORDER BY subject_name ASC";
                        $sub_query = mysqli_query($conn, $sub_sql);
                        
                        if (!$sub_query || mysqli_num_rows($sub_query) == 0) {
                            $sub_sql = "SELECT DISTINCT name as subject_name FROM subjects ORDER BY name ASC";
                            $sub_query = mysqli_query($conn, $sub_sql);
                        }

                        if ($sub_query && mysqli_num_rows($sub_query) > 0) {
                            while ($sub_row = mysqli_fetch_assoc($sub_query)) {
                                $subjValue = $sub_row['subject_name'];
                                echo '<option value="' . htmlspecialchars($subjValue) . '">' . htmlspecialchars($subjValue) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="filter-field-group">
                    <label class="filter-label">Examination Category Type</label>
                    <select name="exam_type" class="modern-select-box" required>
                        <option value="Mid-term Exam">Mid-term Exam</option>
                        <option value="Final-term Exam">Final-term Exam</option>
                        <option value="Class Quiz / Test">Class Quiz / Test</option>
                    </select>
                </div>

                <div class="filter-field-group">
                    <label class="filter-label">Global Out-Of Weight (Total)</label>
                    <input type="number" name="total_marks" id="total_marks_input" value="100" class="modern-numeric-field" required min="1" oninput="updateTotalDisplay(this.value)">
                </div>
            </div>

            <div class="dashboard-panel-card" style="padding: 10px 0 24px 0;">
                <div style="overflow-x: auto;">
                    <table class="marks-table-surface">
                        <thead>
                            <tr>
                                <th style="padding-left: 24px; width: 120px;">Roll Number</th>
                                <th>Student Full Name</th>
                                <th>Assigned Section</th>
                                <th style="padding-right: 24px; width: 260px;">Marks Earned Metrics</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $res = mysqli_query($conn, "SELECT * FROM students ORDER BY roll_no ASC");
                            if($res && mysqli_num_rows($res) > 0) {
                                while($row = mysqli_fetch_assoc($res)){
                                    $sid = $row['id'];
                                    $display_class = $row['class_name'] ?? $row['class'] ?? 'N/A';
                                    ?>
                                    <tr>
                                        <td style="padding-left: 24px;">
                                            <span class="roll-no-badge">#<?php echo htmlspecialchars($row['roll_no']); ?></span>
                                        </td>
                                        <td>
                                            <span style="font-weight: 600; color: var(--text-main);"><?php echo htmlspecialchars($row['full_name']); ?></span>
                                        </td>
                                        <td>
                                            <span class="class-tag-badge"><?php echo htmlspecialchars($display_class); ?></span>
                                        </td>
                                        <td style="padding-right: 24px;">
                                            <div class="inline-score-wrapper">
                                                <input type="number" name="obtained[<?php echo $sid; ?>]" class="modern-score-input student-score-field" placeholder="00" value="0" required min="0">
                                                <span style="color: var(--text-muted); font-weight: 700; font-size: 13px;"> 
                                                    / <span class="total-display">100</span>
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='4' style='text-align:center; color:var(--text-muted); padding: 40px; font-style: italic;'>No student records found inside database entries.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <div class="action-footer-bar" style="padding-right: 24px;">
                    <button type="submit" name="upload_marks" class="btn-submit-grading">
                        <i class="fa-solid fa-paper-plane"></i> Publish Evaluation Results
                    </button>
                </div>
            </div>

        </form>

    </div>

<?php include '../includes/footer.php'; ?>

<script>
    // Dynamically updates individual entry totals when global limits change
    function updateTotalDisplay(val) {
        const cleanVal = val || '0';
        
        // Update label displays
        const displays = document.querySelectorAll('.total-display');
        displays.forEach(span => {
            span.innerText = cleanVal;
        });

        // FIXED/ENHANCED: Set max input properties on all score inputs to prevent manual errors
        const scoreFields = document.querySelectorAll('.student-score-field');
        scoreFields.forEach(input => {
            input.max = cleanVal;
        });
    }

    // Run once on load to establish max guidelines
    document.addEventListener("DOMContentLoaded", function() {
        updateTotalDisplay(document.getElementById('total_marks_input').value);
    });
</script>
</body>
</html>