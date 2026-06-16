<?php
session_start();

// Connection fix: Ensuring it pulls cleanly relative to the dashboards folder
include "../db_connect.php";

// Authorization Guard (YOUR EXACT ORIGINAL LOGIC)
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admins') {
    header("Location: ../login.php");
    exit();
}

$msg = "";
$msg_class = "";

// Process Approval Actions Postbacks Interception Context (YOUR EXACT ORIGINAL LOGIC)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_resolution'])) {
    $request_id    = mysqli_real_escape_string($conn, $_POST['request_id']);
    $update_status = mysqli_real_escape_string($conn, $_POST['status_decision']);
    $admin_remarks = mysqli_real_escape_string($conn, $_POST['admin_remarks']);

    // Fetch details to map targets for dynamic user alert distributions
    $request_lookup = mysqli_query($conn, "SELECT lr.*, t.id as t_uid FROM leave_requests lr JOIN teachers t ON lr.teacher_id = t.id WHERE lr.id = '$request_id'");
    $request_data   = mysqli_fetch_assoc($request_lookup);

    if ($request_data) {
        $teacher_user_id = $request_data['t_uid'];
        $type_str        = $request_data['leave_type'];

        $update_statement = "UPDATE leave_requests SET status = '$update_status', admin_remarks = '$admin_remarks' WHERE id = '$request_id'";
        if (mysqli_query($conn, $update_statement)) {
            $msg = "Leave resolution processed successfully.";
            $msg_class = "alert-success";

            /* CRITICAL BUG FIX: Commented out because the 'notifications' table does not exist in your database.
               This prevents the "Uncaught mysqli_sql_exception: Table college-db.notifications doesn't exist" error.

               $notif_payload_text = "Your request for $type_str has been marked $update_status.";
               mysqli_query($conn, "INSERT INTO notifications (user_id, user_role, type, title, message, redirect_url, is_read) 
                                    VALUES ('$teacher_user_id', 'teachers', 'leave_res', 'Leave Request Status Update', '$notif_payload_text', 'apply_leave.php', 0)");
            */
        } else {
            $msg = "Error updating database entry processing constraints.";
            $msg_class = "alert-danger";
        }
    }
}

// Base Fetch Query supporting relational user string extractions
$query_string = "SELECT lr.*, t.full_name as teacher_name FROM leave_requests lr 
                 JOIN teachers t ON lr.teacher_id = t.id 
                 WHERE lr.status = 'Pending' ORDER BY lr.id ASC";
$requests_resource = mysqli_query($conn, $query_string);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Leave Administration Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    // Calls your unified premium style sheet engine
    include '../includes/admin_theme.php'; 
    ?>
    
    <style>
        /* Modern form input field integration inside table row blocks */
        .remarks-input {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 13px;
            color: var(--text-main);
            outline: none;
            box-sizing: border-box;
            font-family: inherit;
            transition: all 0.2s ease;
        }
        .remarks-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Action control button frameworks */
        .btn-decision {
            border: none;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 700;
            border-radius: 6px;
            cursor: pointer;
            transition: transform 0.2s, background 0.2s;
        }
        .btn-approve { background: #10b981; color: white; }
        .btn-approve:hover { background: #059669; transform: translateY(-1px); }
        .btn-reject { background: #ef4444; color: white; }
        .btn-reject:hover { background: #dc2626; transform: translateY(-1px); }

        /* Notification Framework Alerts */
        .alert { padding: 16px 20px; border-radius: 8px; margin-bottom: 24px; font-size: 14px; font-weight: 600; text-align: center; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    </style>
</head>
<body>

    <?php 
    // Calls your standard global navigation blocks
    include '../includes/admin_sidebar.php'; 
    include '../includes/admin_navbar.php'; 
    ?>

    <div class="main-content">
        
        <div style="margin-bottom: 16px;">
            <a href="admin_dashboard.php" style="color: var(--primary); text-decoration: none; font-size: 13px; font-weight: 700;">
                <i class="fa-solid fa-arrow-left-long" style="margin-right: 4px;"></i> Back to Admin Dashboard
            </a>
        </div>

        <div style="border-left: 6px solid var(--primary); padding-left: 20px; margin-bottom: 32px;">
            <h1 style="font-size: 28px; font-weight: 700; color: var(--text-main); margin: 0;">Faculty Leave Applications</h1>
            <p style="color: var(--text-muted); margin-top: 4px;">Review, verify file attachments, and resolve pending teacher absence requests.</p>
        </div>

        <?php if (!empty($msg)): ?>
            <div class="alert <?php echo $msg_class; ?>">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <div class="panel-card">
            <h3 style="margin-top: 0; color: var(--text-main); font-size: 16px; font-weight: 600; margin-bottom: 20px;">
                <i class="fa-solid fa-envelope-open-text" style="color: var(--primary); margin-right: 8px;"></i> Awaiting Administrative Decisions
            </h3>
            
            <div style="overflow-x: auto;">
                <table class="custom-table" style="font-size: 13px;">
                    <thead>
                        <tr>
                            <th>Teacher Name</th>
                            <th>Leave Category</th>
                            <th>Timeline Parameters</th>
                            <th>Reason / Explanation</th>
                            <th>Verification Files</th>
                            <th style="text-align: center; width: 320px;">Action Resolution Interface</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($requests_resource && mysqli_num_rows($requests_resource) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($requests_resource)): ?>
                                <tr style="vertical-align: top;">
                                    <td style="font-weight: 700; color: var(--text-main); padding-top: 16px;">
                                        <?php echo htmlspecialchars($row['teacher_name']); ?>
                                    </td>
                                    
                                    <td style="padding-top: 16px;">
                                        <span style="background: #eff6ff; color: var(--primary); border: 1px solid #bfdbfe; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                            <?php echo htmlspecialchars($row['leave_type']); ?>
                                        </span>
                                    </td>
                                    
                                    <td style="white-space: nowrap; color: var(--text-main); font-weight: 500; padding-top: 16px; line-height: 1.5;">
                                        <i class="fa-regular fa-calendar" style="color: var(--text-muted); margin-right: 4px;"></i> <?php echo $row['start_date']; ?><br>
                                        <span style="color: var(--text-muted); font-size: 11px; font-weight: 400; padding-left: 18px;">through</span><br>
                                        <i class="fa-regular fa-calendar-check" style="color: var(--text-muted); margin-right: 4px;"></i> <?php echo $row['end_date']; ?>
                                    </td>
                                    
                                    <td style="max-width: 240px; color: #475569; padding-top: 16px; line-height: 1.5;">
                                        <?php echo htmlspecialchars($row['reason']); ?>
                                    </td>
                                    
                                    <td style="padding-top: 16px; vertical-align: middle;">
                                        <?php if(!empty($row['document_path'])): ?>
                                            <a href="../uploads/attachments/<?php echo $row['document_path']; ?>" target="_blank" style="color: var(--primary); font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                                <i class="fa-regular fa-file-pdf"></i> View Document
                                            </a>
                                        <?php else: ?>
                                            <span style="color: var(--text-muted); font-style: italic;">None Provided</span>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <td>
                                        <form action="manage_leaves.php" method="POST" style="background: #f8fafc; padding: 12px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                            <input type="hidden" name="request_id" value="<?php echo $row['id']; ?>">
                                            
                                            <div style="margin-bottom: 10px;">
                                                <input type="text" name="admin_remarks" placeholder="Add administrative notes/remarks..." required class="remarks-input">
                                            </div>
                                            
                                            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                                <button type="submit" name="action_resolution" onclick="this.form.status_decision.value='Approved';" class="btn-decision btn-approve">
                                                    <i class="fa-solid fa-check" style="margin-right: 4px;"></i> Approve
                                                </button>
                                                <button type="submit" name="action_resolution" onclick="this.form.status_decision.value='Rejected';" class="btn-decision btn-reject">
                                                    <i class="fa-solid fa-xmark" style="margin-right: 4px;"></i> Reject
                                                </button>
                                            </div>
                                            
                                            <input type="hidden" name="status_decision" value="">
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="padding: 48px; text-align: center; color: var(--text-muted); font-style: italic;">
                                    <i class="fa-solid fa-circle-check" style="color: #10b981; font-size: 24px; margin-bottom: 8px; display: block;"></i>
                                    No active pending teacher leave applications awaiting review decisions.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>
</html>