<?php
// Securely initialize session state check before any output stream modifications
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "../db_connect.php";

// Security Gate: Ensure only logged-in teachers can access this script
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teachers') {
    header("Location: ../login.php");
    exit();
}

include '../includes/header.php'; 

$session_identifier = $_SESSION['user_id'];
$msg = "";
$msg_class = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_leave'])) {
    $leave_type = $_POST['leave_type'];
    $start_date = $_POST['start_date'];
    $end_date   = $_POST['end_date'];
    $reason     = $_POST['reason'];
    
    if (strtotime($start_date) < strtotime(date('Y-m-d'))) {
        $msg = "Error: Start date cannot be in the past.";
        $msg_class = "danger-premium";
    } elseif (strtotime($end_date) < strtotime($start_date)) {
        $msg = "Error: End date cannot fall before your chosen start date.";
        $msg_class = "danger-premium";
    } else {
        
        // Dynamic Resolution: Look up numerical ID if alphanumeric string identifier was passed instead
        $teacher_db_id = null;
        if (!is_numeric($session_identifier)) {
            $lookup_stmt = mysqli_prepare($conn, "SELECT id FROM teachers WHERE teacher_id = ? LIMIT 1");
            if ($lookup_stmt) {
                mysqli_stmt_bind_param($lookup_stmt, "s", $session_identifier);
                mysqli_stmt_execute($lookup_stmt);
                $result = mysqli_stmt_get_result($lookup_stmt);
                if ($row = mysqli_fetch_assoc($result)) {
                    $teacher_db_id = $row['id'];
                }
                mysqli_stmt_close($lookup_stmt);
            }
        } else {
            $teacher_db_id = intval($session_identifier);
        }

        if (empty($teacher_db_id)) {
            $msg = "Error: Invalid teacher verification token constraint match.";
            $msg_class = "danger-premium";
        } else {
            $document_name = ""; 
            
            if (isset($_FILES['document_path']) && $_FILES['document_path']['error'] === UPLOAD_ERR_OK) {
                $file_tmp = $_FILES['document_path']['tmp_name'];
                $file_orig_name = $_FILES['document_path']['name'];
                $ext = strtolower(pathinfo($file_orig_name, PATHINFO_EXTENSION));
                
                $allowed = ['pdf', 'doc', 'docx', 'jpg', 'png', 'jpeg'];
                if (in_array($ext, $allowed)) {
                    $document_name = "leave_" . time() . "_" . uniqid() . "." . $ext;
                    $target_dir = "../uploads/attachments/";
                    if (!is_dir($target_dir)) {
                        mkdir($target_dir, 0777, true);
                    }
                    move_uploaded_file($file_tmp, $target_dir . $document_name);
                }
            }

            $stmt = mysqli_prepare($conn, "INSERT INTO leave_requests (teacher_id, leave_type, start_date, end_date, reason, document_path, status, admin_remarks) VALUES (?, ?, ?, ?, ?, ?, 'Pending', 'No feedback recorded yet.')");
            
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "isssss", $teacher_db_id, $leave_type, $start_date, $end_date, $reason, $document_name);
                
                if (mysqli_stmt_execute($stmt)) {
                    $msg = "Leave application submitted successfully!";
                    $msg_class = "success-premium";
                } else {
                    $msg = "Database Constraint Error: Make sure your teacher account primary ID is valid.";
                    $msg_class = "danger-premium";
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

// Map key dynamically for history logs retrieval block
$teacher_db_id = null;
if (!is_numeric($session_identifier)) {
    $lookup_stmt = mysqli_prepare($conn, "SELECT id FROM teachers WHERE teacher_id = ? LIMIT 1");
    if ($lookup_stmt) {
        mysqli_stmt_bind_param($lookup_stmt, "s", $session_identifier);
        mysqli_stmt_execute($lookup_stmt);
        $result = mysqli_stmt_get_result($lookup_stmt);
        if ($row = mysqli_fetch_assoc($result)) {
            $teacher_db_id = $row['id'];
        }
        mysqli_stmt_close($lookup_stmt);
    }
} else {
    $teacher_db_id = intval($session_identifier);
}

$history_query = false;
if (!empty($teacher_db_id)) {
    $history_stmt = mysqli_prepare($conn, "SELECT * FROM leave_requests WHERE teacher_id = ? ORDER BY id DESC");
    if ($history_stmt) {
        mysqli_stmt_bind_param($history_stmt, "i", $teacher_db_id);
        mysqli_stmt_execute($history_stmt);
        $history_query = mysqli_stmt_get_result($history_stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Leave | Teacher Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php include '../includes/teacher_theme.php'; ?>
    
    <style>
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

        .leave-workspace-layout {
            display: grid;
            grid-template-columns: 380px 1fr;
            gap: 30px;
            align-items: start;
        }

        .leave-form-card {
            background: var(--surface-card);
            border-radius: var(--card-radius);
            padding: 28px;
            border: 1px solid var(--border-color);
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }

        .form-group-item { margin-bottom: 18px; }
        
        .form-label-tag {
            display: block;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-element-field, .select-element-menu, .textarea-element-box {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border-color);
            border-radius: var(--input-radius);
            background: #ffffff;
            font-size: 14px;
            color: var(--text-main);
            outline: none;
            box-sizing: border-box;
            transition: all 0.2s;
        }

        .input-element-field:focus, .select-element-menu:focus, .textarea-element-box:focus {
            border-color: var(--primary-brand);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .textarea-element-box { height: 100px; resize: none; font-family: inherit; line-height: 1.5; }

        .file-upload-input-wrap {
            border: 1px dashed var(--border-color);
            padding: 10px;
            border-radius: var(--input-radius);
            background: #f8fafc;
            font-size: 13px;
        }

        .btn-submit-application {
            background: var(--primary-brand);
            color: #ffffff;
            border: none;
            padding: 12px 20px;
            border-radius: var(--input-radius);
            cursor: pointer;
            width: 100%;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-submit-application:hover {
            background: var(--primary-hover);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.15);
        }

        .leave-ledger-card {
            background: var(--surface-card);
            padding: 28px;
            border-radius: var(--card-radius);
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }

        .premium-ledger-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }
        .premium-ledger-table th {
            padding: 14px;
            background: #f8fafc;
            color: var(--text-muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.75px;
            font-weight: 700;
            border-bottom: 2px solid #f1f5f9;
        }
        .premium-ledger-table td {
            padding: 14px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-main);
        }
        .premium-ledger-table tr:last-child td { border-bottom: none; }

        .status-pill-badge {
            padding: 4px 10px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .pill-pending { background: #fff7ed; color: #c2410c; border: 1px solid #ffedd5; }
        .pill-approved { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
        .pill-rejected { background: #fef2f2; color: #991b1b; border: 1px solid #fca5a5; }

        .alert-premium {
            padding: 12px;
            border-radius: var(--input-radius);
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px solid transparent;
        }
        .success-premium { background: #f0fdf4; color: #166534; border-color: #bbf7d0; }
        .danger-premium { background: #fef2f2; color: #991b1b; border-color: #fca5a5; }

        @media (max-width: 1024px) {
            .leave-workspace-layout { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <?php 
    include '../includes/teacher_sidebar.php'; 
    include '../includes/teacher_navbar.php'; 
    ?>

    <div class="teacher-main-wrapper">
        <div class="page-intro-header">
            <div>
                <h1>Leave Portal & History Ledger</h1>
                <p>Submit request parameters for institutional leave absence and track your historical approvals.</p>
            </div>
        </div>

        <div class="leave-workspace-layout">
            <div class="leave-form-card">
                <h3 style="margin: 0 0 20px 0; color: var(--text-main); font-size: 16px; font-weight: 700;">
                    <i class="fa-solid fa-pen-to-square" style="color: #94a3b8; margin-right: 4px;"></i> Create Leave Request
                </h3>
                
                <?php if (!empty($msg)): ?>
                    <div class="alert-premium <?php echo $msg_class; ?>">
                        <i class="fa-solid <?php echo ($msg_class == 'success-premium') ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>"></i>
                        <?php echo $msg; ?>
                    </div>
                <?php endif; ?>

                <form action="/COLLEGE_SYSTEM/dashboards/apply_leave.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group-item">
                        <label class="form-label-tag">Leave Classification Type</label>
                        <select name="leave_type" class="select-element-menu" required>
                            <option value="Casual Leave">Casual Leave</option>
                            <option value="Medical Leave">Medical Leave</option>
                            <option value="Sick Leave">Sick Leave</option>
                            <option value="Maternity/Paternity Leave">Maternity/Paternity Leave</option>
                        </select>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;" class="form-group-item">
                        <div>
                            <label class="form-label-tag">Start Date</label>
                            <input type="date" name="start_date" class="input-element-field" required>
                        </div>
                        <div>
                            <label class="form-label-tag">End Date</label>
                            <input type="date" name="end_date" class="input-element-field" required>
                        </div>
                    </div>

                    <div class="form-group-item">
                        <label class="form-label-tag">Reason & Absency Justification</label>
                        <textarea name="reason" class="textarea-element-box" placeholder="Provide description or clinical context here..." required></textarea>
                    </div>
                    
                    <div class="form-group-item">
                        <label class="form-label-tag">Supporting Document (Optional)</label>
                        <div class="file-upload-input-wrap">
                            <input type="file" name="document_path" style="width:100%;">
                        </div>
                    </div>
                    
                    <button type="submit" name="submit_leave" class="btn-submit-application">
                        <i class="fa-solid fa-paper-plane"></i> Submit Application
                    </button>
                </form>
            </div>

            <div class="leave-ledger-card">
                <h3 style="margin: 0 0 20px 0; color: var(--text-main); font-size: 16px; font-weight: 700;">
                    <i class="fa-solid fa-clock-rotate-left" style="color: #94a3b8; margin-right: 4px;"></i> Application Log Tracking History
                </h3>
                
                <div style="overflow-x: auto;">
                    <table class="premium-ledger-table">
                        <thead>
                            <tr>
                                <th style="width: 25%;">Leave Type</th>
                                <th style="width: 30%;">Duration Range</th>
                                <th style="width: 20%;">Status Badge</th>
                                <th style="width: 25%;">Admin Remarks / Feedback</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($history_query && mysqli_num_rows($history_query) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($history_query)): ?>
                                    <tr>
                                        <td style="font-weight: 600; color: var(--text-main);"><?php echo htmlspecialchars($row['leave_type']); ?></td>
                                        <td style="color: var(--text-muted); font-size: 13px;">
                                            <?php echo htmlspecialchars($row['start_date']); ?> <span style="color: #cbd5e1; font-weight: 600;">→</span> <?php echo htmlspecialchars($row['end_date']); ?>
                                        </td>
                                        <td>
                                            <?php 
                                            $status = $row['status'];
                                            if ($status == 'Approved') {
                                                echo '<span class="status-pill-badge pill-approved"><i class="fa-solid fa-circle-check"></i> Approved</span>';
                                            } elseif ($status == 'Rejected') {
                                                echo '<span class="status-pill-badge pill-rejected"><i class="fa-solid fa-circle-xmark"></i> Rejected</span>';
                                            } else {
                                                echo '<span class="status-pill-badge pill-pending"><i class="fa-solid fa-spinner fa-spin-pulse"></i> Pending</span>';
                                            }
                                            ?>
                                        </td>
                                        <td style="color: var(--text-muted); font-size: 13px;">
                                            <?php echo htmlspecialchars(!empty($row['admin_remarks']) ? $row['admin_remarks'] : 'No feedback recorded yet.'); ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="padding: 40px; text-align: center; color: var(--text-muted);">
                                        <i class="fa-solid fa-folder-closed" style="font-size: 32px; color: #cbd5e1; margin-bottom: 8px; display: block;"></i>
                                        No historical leave entries logged on the system.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

<?php 
if (isset($history_stmt) && $history_stmt) {
    mysqli_stmt_close($history_stmt);
}
include "../includes/footer.php"; 
?>
</body>
</html>