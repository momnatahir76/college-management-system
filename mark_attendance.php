<?php
session_start();
include "../db_connect.php";

// Security: Verify user session matches structural teacher parameters (YOUR EXACT ORIGINAL LOGIC)
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teachers') {
    header("Location: ../login.php");
    exit(); 
}

$teacher_id = $_SESSION['user_id'];
$message = ""; // Initialize local variable cleanly to eliminate PHP Undefined Variable warnings

// Catch alert updates stored temporarily inside session arrays
if (isset($_SESSION['msg'])) {
    $message = '<div class="alert-success-banner"><i class="fa-solid fa-circle-check"></i> ' . $_SESSION['msg'] . '</div>';
    unset($_SESSION['msg']); // Clear immediately so it doesn't loop forever on refresh
}

// --- Save Attendance Logic Block (YOUR EXACT ORIGINAL WORKFLOW) ---
if (isset($_POST['save_attendance'])) {
    $date = mysqli_real_escape_string($conn, $_POST['att_date']);
    $class = mysqli_real_escape_string($conn, $_POST['class_name']);
    
    if (isset($_POST['status']) && is_array($_POST['status'])) {
        $statuses = $_POST['status']; // Array matrix of student_id => status values

        foreach ($statuses as $student_id => $status) {
            $student_id = mysqli_real_escape_string($conn, $student_id);
            $status = mysqli_real_escape_string($conn, $status);
            
            // Prevent duplicate logs for the matching combination boundaries
            $check = "SELECT id FROM attendance WHERE student_id = '$student_id' AND teacher_id = '$teacher_id' AND attendance_date = '$date'";
            $exists = mysqli_query($conn, $check);

            if (mysqli_num_rows($exists) > 0) {
                $sql = "UPDATE attendance SET status = '$status' WHERE student_id = '$student_id' AND teacher_id = '$teacher_id' AND attendance_date = '$date'";
            } else {
                $sql = "INSERT INTO attendance (student_id, teacher_id, attendance_date, status, class_name) 
                        VALUES ('$student_id', '$teacher_id', '$date', '$status', '$class')";
            }
            mysqli_query($conn, $sql);
        }
        
        $_SESSION['msg'] = "Attendance records synchronized and updated successfully!";
        // Refresh page immediately via script redirect to prevent double submission browser prompts
        echo "<script>window.location.href=window.location.href;</script>";
        exit();
    }
}

include '../includes/header.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Attendance Register</title>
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
        .attendance-filter-panel {
            background: var(--surface-card);
            border: 1px solid var(--border-color);
            border-radius: var(--card-radius);
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            align-items: flex-end;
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

        .modern-select-box, .modern-date-field {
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
        .modern-select-box:focus, .modern-date-field:focus {
            border-color: var(--primary-brand);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        /* PREMIUM DATAGRID TABLE SPECIFICATIONS */
        .attendance-table-surface {
            width: 100%;
            border-collapse: collapse;
        }
        .attendance-table-surface th {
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
        .attendance-table-surface td {
            padding: 16px;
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

        /* INTUITIVE INPUT SELECTION MATRICES */
        .saas-radio-row {
            display: flex;
            gap: 24px;
        }
        .saas-radio-label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            user-select: none;
        }
        
        .radio-present-text { color: var(--status-success); }
        .radio-absent-text { color: var(--status-danger); }

        /* BUTTONS AND INTERACTION DECORATORS */
        .action-footer-bar {
            margin-top: 32px;
            text-align: right;
            border-top: 1px solid var(--border-color);
            padding-top: 24px;
        }

        .btn-submit-registry {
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
        .btn-submit-registry:hover {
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
            .saas-radio-row { flex-direction: column; gap: 8px; }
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
                <h1>Daily Attendance Register</h1>
                <p>Select target classroom rosters, verify tracking dates, and commit attendance updates cleanly.</p>
            </div>
        </div>

        <?php if(!empty($message)) echo $message; ?>

        <form method="POST">
            
            <div class="attendance-filter-panel">
                <div class="filter-field-group">
                    <label class="filter-label">Select Class Channel</label>
                    <select name="class_name" class="modern-select-box" required>
                        <option value="" disabled selected>Choose target class...</option>
                        <?php
                        // DYNAMIC FIX: Query all classes directly out of your database system
                        $class_query = mysqli_query($conn, "SELECT * FROM classes ORDER BY class_name ASC");
                        if ($class_query && mysqli_num_rows($class_query) > 0) {
                            while ($class_row = mysqli_fetch_assoc($class_query)) {
                                // If your table column is named 'name' or 'class_title' instead, update $class_row['class_name'] below
                                $classNameValue = $class_row['class_name'] ?? $class_row['name'] ?? $class_row['class'];
                                echo '<option value="' . htmlspecialchars($classNameValue) . '">' . htmlspecialchars($classNameValue) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="filter-field-group">
                    <label class="filter-label">Attendance Record Date</label>
                    <input type="date" name="att_date" value="<?php echo date('Y-m-d'); ?>" class="modern-date-field" required>
                </div>

                <div style="padding-bottom: 12px;">
                    <span style="font-size: 13px; color: var(--text-muted); font-style: italic; font-weight: 500;">
                        <i class="fa-solid fa-circle-nodes" style="color: var(--primary-brand);"></i> Mapped database accounts loading...
                    </span>
                </div>
            </div>

            <div class="dashboard-panel-card" style="padding: 10px 0 24px 0;">
                <div style="overflow-x: auto;">
                    <table class="attendance-table-surface">
                        <thead>
                            <tr>
                                <th style="padding-left: 24px; width: 120px;">Roll Number</th>
                                <th>Student Full Name</th>
                                <th style="padding-right: 24px; width: 300px;">Attendance Metric Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Fetch student profiles dynamically (YOUR EXACT ORIGINAL RUNNING LOGIC)
                            $students = mysqli_query($conn, "SELECT * FROM students ORDER BY roll_no ASC");
                            if($students && mysqli_num_rows($students) > 0) {
                                while($row = mysqli_fetch_assoc($students)){
                                    $sid = $row['id'];
                                    ?>
                                    <tr>
                                        <td style="padding-left: 24px;">
                                            <span class="roll-no-badge">#<?php echo htmlspecialchars($row['roll_no']); ?></span>
                                        </td>
                                        <td>
                                            <span style="font-weight: 600; color: var(--text-main);"><?php echo htmlspecialchars($row['full_name']); ?></span>
                                        </td>
                                        <td style="padding-right: 24px;">
                                            <div class="saas-radio-row">
                                                <label class="saas-radio-label">
                                                    <input type="radio" name="status[<?php echo $sid; ?>]" value="Present" checked style="accent-color: var(--status-success); transform: scale(1.15);"> 
                                                    <span class="radio-present-text">Present</span>
                                                </label>
                                                <label class="saas-radio-label">
                                                    <input type="radio" name="status[<?php echo $sid; ?>]" value="Absent" style="accent-color: var(--status-danger); transform: scale(1.15);"> 
                                                    <span class="radio-absent-text">Absent</span>
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='3' style='text-align:center; color:var(--text-muted); padding: 40px; font-style: italic;'>No student records discovered across institutional tables.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <div class="action-footer-bar" style="padding-right: 24px;">
                    <button type="submit" name="save_attendance" class="btn-submit-registry">
                        <i class="fa-solid fa-cloud-arrow-up"></i> Synchronize Attendance Report
                    </button>
                </div>
            </div>

        </form>

    </div>

<?php include '../includes/footer.php'; ?>
</body>
</html>