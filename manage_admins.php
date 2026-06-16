<?php
session_start();
include '../db_connect.php';

// Security Check: Ensure user is logged in as an admin
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admins'){
    header("Location: ../login.php");
    exit();
}

// Current logged in operator properties fetching
$current_logged_id = $_SESSION['user_id'];

// FIXED: Changed 'id' to 'admin_id' to match your database schema columns
$user_check_query = mysqli_query($conn, "SELECT admin_role FROM admins WHERE admin_id = '$current_logged_id'");
$current_user_data = mysqli_fetch_assoc($user_check_query);

// Clean casing string conversion to prevent unexpected function behavior
$raw_role = isset($current_user_data['admin_role']) ? trim($current_user_data['admin_role']) : 'Admin';
$current_user_role = ucwords(strtolower($raw_role));

$error = "";
$success = "";

// --- Logic: Secure Admin Deletion Handling ---
if(isset($_GET['delete_admin_id'])) {
    $target_delete_id = mysqli_real_escape_string($conn, $_GET['delete_admin_id']);
    
    // SECURITY GUARD 1: Only Super Admins can execute administrative profile deletions
    if($current_user_role !== 'Super Admin') {
        $error = "Access Denied: Only a Super Admin can delete other administrative accounts.";
    }
    // SECURITY GUARD 2: Intercept structural suicide (Prevent accidental self-deletion)
    // FIXED: Compares target ID with session ID safely
    elseif($target_delete_id == $current_logged_id) {
        $error = "System Conflict: You are currently logged into this account and cannot delete yourself!";
    }
    else {
        // FIXED: Changed 'id' to 'admin_id' in delete query boundary execution
        $delete_q = "DELETE FROM admins WHERE admin_id = '$target_delete_id'";
        if(mysqli_query($conn, $delete_q)) {
            header("Location: manage_admins.php?status=purged");
            exit();
        } else {
            $error = "Database Error: Could not delete the requested admin record layout.";
        }
    }
}

// --- Logic: Add New Multi-Tier Admin Profile ---
if(isset($_POST['add_admin_btn'])){
    // Only permit profile additions if the logged user is recognized as a Super Admin
    if($current_user_role !== 'Super Admin') {
        $error = "Security Policy Fault: Standard admins are restricted from initializing secondary administrative users.";
    } else {
        $name = mysqli_real_escape_string($conn, trim($_POST['admin_name']));
        $email = mysqli_real_escape_string($conn, trim($_POST['admin_email']));
        $assigned_role = mysqli_real_escape_string($conn, $_POST['admin_role']);
        $password = password_hash($_POST['admin_password'], PASSWORD_DEFAULT);

        // Server-Side Verification Check Loops
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "The provided string structural composition does not qualify as a valid email.";
        } else {
            // Check if email already exists inside data records
            $check = mysqli_query($conn, "SELECT admin_id FROM admins WHERE email = '$email'");
            if(mysqli_num_rows($check) > 0){
                $error = "Halt: This email registry is already claimed by an active administrator profile.";
            } else {
                $sql = "INSERT INTO admins (full_name, email, password, admin_role) VALUES ('$name', '$email', '$password', '$assigned_role')";
                if(mysqli_query($conn, $sql)){
                    header("Location: manage_admins.php?status=saved");
                    exit();
                } else {
                    $error = "Error adding admin to database arrays.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrative Privilege Center</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    // Calls your unified premium style sheet engine
    include '../includes/admin_theme.php'; 
    ?>
    
    <style>
        .form-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 20px; }
        .form-group { display: flex; flex-direction: column; }
        .form-group label { font-weight: 600; color: var(--text-main); font-size: 12px; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px; }
        
        .form-control-input { padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; color: var(--text-main); background: #ffffff; transition: all 0.2s; box-sizing: border-box; width: 100%; font-family: inherit; outline: none; }
        .form-control-input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
        
        .is-invalid-field { border-color: #ef4444 !important; background-color: #fffafb !important; }
        .error-text-hint { color: #ef4444; font-size: 11px; margin-top: 4px; font-weight: 500; min-height: 15px; display: block; }
        
        .btn-action-submit { background: var(--primary); color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-weight: 700; font-size: 14px; transition: background 0.2s; }
        .btn-action-submit:hover { background: #1d4ed8; }

        .admin-table-view { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .admin-table-view th { background: #f8fafc; padding: 14px 16px; text-align: left; border-bottom: 2px solid #e2e8f0; color: var(--text-muted); font-size: 12px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px; }
        .admin-table-view td { padding: 14px 16px; text-align: left; border-bottom: 1px solid #f1f5f9; font-size: 14px; color: var(--text-main); }
        
        .badge-super { background: #fef3c7; color: #d97706; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; border: 1px solid #fde68a; text-transform: uppercase; }
        .badge-admin { background: #eff6ff; color: var(--primary); padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; border: 1px solid #bfdbfe; text-transform: uppercase; }
        .badge-sub { background: #f0fdf4; color: #166534; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; border: 1px solid #bbf7d0; text-transform: uppercase; }
        
        .link-purge-action { color: #ef4444; text-decoration: none; font-weight: 600; font-size: 13px; transition: color 0.2s; display: inline-flex; align-items: center; gap: 4px; }
        .link-purge-action:hover { color: #b91c1c; }
        
        .alert-dismissible { padding: 14px 20px; border-radius: 8px; margin-bottom: 24px; font-size: 14px; font-weight: 600; border-left: 5px solid; position: relative; }
        .alert-saved-state { background: #dcfce7; color: #166534; border-color: #22c55e; }
        .alert-purged-state { background: #fee2e2; color: #991b1b; border-color: #ef4444; }
        .alert-kill-trigger { position: absolute; right: 16px; top: 50%; transform: translateY(-50%); background: none; border: none; font-size: 18px; cursor: pointer; color: inherit; line-height: 1; }

        @media (max-width: 1100px) { .form-row { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 700px) { .form-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

    <?php 
    include '../includes/admin_sidebar.php'; 
    include '../includes/admin_navbar.php'; 
    ?>

    <div class="main-content">
        
        <div style="border-left: 6px solid var(--primary); padding-left: 20px; margin-bottom: 32px;">
            <h1 style="font-size: 28px; font-weight: 700; color: var(--text-main); margin: 0;">Manage Administrators</h1>
            <p style="color: var(--text-muted); margin-top: 4px;">Provision primary access privileges and audit active directory access rights.</p>
        </div>

        <?php if(isset($_GET['status']) && $_GET['status'] == 'saved'): ?>
            <div class="alert-dismissible alert-saved-state">
                <i class="fa-solid fa-circle-check" style="margin-right: 6px;"></i> Success: New administrative profile has been compiled and logged securely into active directories.
                <button class="alert-kill-trigger" onclick="this.parentElement.remove()">&times;</button>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['status']) && $_GET['status'] == 'purged'): ?>
            <div class="alert-dismissible alert-purged-state">
                <i class="fa-regular fa-trash-can" style="margin-right: 6px;"></i> Notice: Target administrative profile account record was successfully destroyed from system registries.
                <button class="alert-kill-trigger" onclick="this.parentElement.remove()">&times;</button>
            </div>
        <?php endif; ?>

        <?php if(!empty($error)): ?>
            <div class="alert-dismissible alert-purged-state">
                <i class="fa-solid fa-triangle-exclamation" style="margin-right: 6px;"></i> Security Intercept: <?php echo $error; ?>
                <button class="alert-kill-trigger" onclick="this.parentElement.remove()">&times;</button>
            </div>
        <?php endif; ?>

        <div class="panel-card" style="padding: 32px; margin-bottom: 24px;">
            <h2 style="color: var(--text-main); margin: 0 0 4px 0; font-size: 20px; font-weight: 700;">🛡️ Administrative Privilege Center</h2>
            <p style="color: var(--text-muted); margin-bottom: 28px; font-size: 14px;">
                Current Identity Tier Clearance Level: 
                <span class="badge-admin" style="font-size: 12px; margin-left: 4px;"><?php echo $current_user_role; ?></span>
            </p>

            <?php if($current_user_role === 'Super Admin'): ?>
                <form method="POST" id="adminValidationForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Identity Name</label>
                            <input type="text" name="admin_name" id="val_admin_name" class="form-control-input" placeholder="Enter Full Name">
                            <span class="error-text-hint" id="hint_admin_name"></span>
                        </div>
                        <div class="form-group">
                            <label>Communications Email</label>
                            <input type="email" name="admin_email" id="val_admin_email" class="form-control-input" placeholder="admin@college.com">
                            <span class="error-text-hint" id="hint_admin_email"></span>
                        </div>
                        <div class="form-group">
                            <label>System Privilege Role</label>
                            <select name="admin_role" id="val_admin_role" class="form-control-input" style="height: 45px;">
                                <option value="" disabled selected>Select Role Level</option>
                                <option value="Super Admin">Super Admin (Full Structural Access)</option>
                                <option value="Admin">Admin (Standard Access Controls)</option>
                                <option value="Sub Admin">Sub Admin (Restricted Viewing Only)</option>
                            </select>
                            <span class="error-text-hint" id="hint_admin_role"></span>
                        </div>
                        <div class="form-group">
                            <label>Security Access Password</label>
                            <input type="password" name="admin_password" id="val_admin_password" class="form-control-input" placeholder="Create Password">
                            <span class="error-text-hint" id="hint_admin_password"></span>
                        </div>
                    </div>
                    <button type="submit" name="add_admin_btn" class="btn-action-submit">
                        <i class="fa-solid fa-user-shield" style="font-size: 13px; margin-right: 4px;"></i> Authorize New Admin
                    </button>
                </form>
            <?php else: ?>
                <div style="background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px dashed #cbd5e1; color: var(--text-muted); font-weight: 500; font-size: 14px;">
                    <i class="fa-solid fa-lock" style="margin-right: 6px; color: #94a3b8;"></i> Account Control Forms Disabled: Your account tier role level (<?php echo $current_user_role; ?>) does not carry authorizations required to deploy or provision secondary administration profiles.
                </div>
            <?php endif; ?>
        </div>

        <div class="panel-card" style="padding: 32px;">
            <h3 style="color: var(--text-main); margin: 0 0 16px 0; font-size: 18px; font-weight: 700;">Current System Administrators</h3>
            <div style="overflow-x: auto;">
                <table class="admin-table-view">
                    <thead>
                        <tr>
                            <th>Operator Identity</th>
                            <th>Email Registry Address</th>
                            <th>Assigned Privilege Level</th>
                            <th>Management Safe Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // FIXED: Changed selection schema array items mapping directly to 'admin_id'
                        $admins = mysqli_query($conn, "SELECT admin_id, full_name, email, admin_role FROM admins ORDER BY admin_id DESC");
                        if($admins && mysqli_num_rows($admins) > 0) {
                            while($a = mysqli_fetch_assoc($admins)){
                                $display_role = isset($a['admin_role']) ? ucwords(strtolower(trim($a['admin_role']))) : 'Admin';
                                
                                $role_badge = "badge-admin";
                                if($display_role === 'Super Admin') { $role_badge = "badge-super"; }
                                elseif($display_role === 'Sub Admin') { $role_badge = "badge-sub"; }
                                
                                echo "<tr>
                                    <td style='font-weight: 600; color: var(--text-main);'>".htmlspecialchars($a['full_name'])."</td>
                                    <td style='color: var(--text-muted);'>".htmlspecialchars($a['email'])."</td>
                                    <td><span class='".$role_badge."'>".$display_role."</span></td>
                                    <td>";
                                    
                                    // SECURITY CHECK: Only Super Admin can view deletion triggers
                                    if($current_user_role === 'Super Admin') {
                                        // FIXED: Checks using 'admin_id' column row index element
                                        if($a['admin_id'] == $current_logged_id) {
                                            echo "<span style='color: #94a3b8; font-size: 13px; font-style: italic;'>Active Session Node</span>";
                                        } else {
                                            echo "<a href='?delete_admin_id=".$a['admin_id']."' 
                                                   class='link-purge-action' 
                                                   onclick='return confirm(\"CRITICAL SECURITY WARNING: Are you absolutely certain you want to permanently strip all administrative system access and completely delete " . htmlspecialchars($a['full_name']) . " from structural datasets?\");'>
                                                     <i class='fa-regular fa-circle-xmark'></i> Revoke & Purge
                                                   </a>";
                                        }
                                    } else {
                                        echo "<span style='color: #cbd5e1; font-size: 13px;'><i class='fa-solid fa-ban'></i> Locked Controls</span>";
                                    }
                                    
                                echo "</td></tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' style='text-align: center; color: var(--text-muted); padding: 30px; font-style: italic;'>No administrative user mappings discovered within systems arrays.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('adminValidationForm');
    if(!form) return; 

    const validationRules = {
        val_admin_name: { regex: /^[a-zA-Z\s]{3,50}$/, emptyMsg: "Operator full name is a mandatory field tracking constraint.", mismatchMsg: "Name format must remain exclusively alpha text bounds (min 3 characters)." },
        val_admin_email: { regex: /^[^\s@]+@[^\s@]+\.[^\s@]+$/, emptyMsg: "Communications target email string parameters are required.", mismatchMsg: "Please check technical syntax structuring of the input email." },
        val_admin_role: { isSelect: true, emptyMsg: "You must allocate an operational permission authorization tier." },
        val_admin_password: { regex: /^.{6,}$/, emptyMsg: "An initialization security access pass code is required.", mismatchMsg: "Security constraints require password structures to equal or exceed 6 characters." }
    };

    Object.keys(validationRules).forEach(fieldId => {
        const inputElement = document.getElementById(fieldId);
        if (!inputElement) return;

        inputElement.addEventListener('input', function() {
            testElementCompliance(inputElement, validationRules[fieldId]);
        });
        
        if(validationRules[fieldId].isSelect) {
            inputElement.addEventListener('change', function() {
                testElementCompliance(inputElement, validationRules[fieldId]);
            });
        }
    });

    function testElementCompliance(input, rule) {
        const value = input.value.trim();
        const hintElement = document.getElementById('hint_' + input.id.replace('val_', ''));

        if (value === "") {
            invalidateUI(input, hintElement, rule.emptyMsg);
            return false;
        } else if (!rule.isSelect && rule.regex && !rule.regex.test(value)) {
            invalidateUI(input, hintElement, rule.mismatchMsg);
            return false;
        } else {
            clearInvalidateUI(input, hintElement);
            return true;
        }
    }

    function invalidateUI(input, hint, feedbackMessage) {
        input.classList.add('is-invalid-field');
        if (hint) hint.textContent = feedbackMessage;
    }

    function clearInvalidateUI(input, hint) {
        input.classList.remove('is-invalid-field');
        if (hint) hint.textContent = "";
    }

    form.addEventListener('submit', function(e) {
        let submissionApproved = true;

        Object.keys(validationRules).forEach(id => {
            const currentDOMNode = document.getElementById(id);
            if (currentDOMNode) {
                const validationOutcome = testElementCompliance(currentDOMNode, validationRules[id]);
                if (!validationOutcome) {
                    submissionApproved = false;
                }
            }
        });

        if (!submissionApproved) {
            e.preventDefault();
        }
    });
});
</script>
</body>
</html>