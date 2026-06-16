<?php
session_start();
include '../db_connect.php';

// Security Check - Ab ye teachers role check karega
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'teachers'){
    header("Location: ../login.php");
    exit();
}

$session_identifier = $_SESSION['user_id'];
$success_msg = "";
$error_msg = "";

// Dynamic Resolution Lookup: Convert alphanumeric 'teacher_id' (TCH-001) to its matching numerical primary key 'id'
$teacher_id = null;
if (!is_numeric($session_identifier)) {
    $lookup_stmt = mysqli_prepare($conn, "SELECT id FROM teachers WHERE teacher_id = ? LIMIT 1");
    if ($lookup_stmt) {
        mysqli_stmt_bind_param($lookup_stmt, "s", $session_identifier);
        mysqli_stmt_execute($lookup_stmt);
        $result = mysqli_stmt_get_result($lookup_stmt);
        if ($row = mysqli_fetch_assoc($result)) {
            $teacher_id = intval($row['id']);
        }
        mysqli_stmt_close($lookup_stmt);
    }
} else {
    $teacher_id = intval($session_identifier);
}

// Fallback safety if verification lookup fails entirely
if (empty($teacher_id)) {
    die("Fatal Error: Your active session account parameters could not be safely verified.");
}

// Form Submission Logic: Profile Data Update
if(isset($_POST['update_profile'])){
    $name = mysqli_real_escape_string($conn, $_POST['teacher_name']);
    $email = mysqli_real_escape_string($conn, $_POST['teacher_email']);
    
    $update_query = "UPDATE teachers SET full_name='$name', email='$email' WHERE id=$teacher_id";
    if(mysqli_query($conn, $update_query)){
        $_SESSION['user_name'] = $name; // Update session name
        $success_msg = "Profile information updated successfully!";
    } else {
        $error_msg = "Failed to update profile record metrics.";
    }
}

// Form Submission Logic: Password Security Reset
if(isset($_POST['change_pass'])){
    $old_pass = $_POST['old_pass'];
    $new_pass = $_POST['new_pass'];
    
    if(!empty($old_pass) && !empty($new_pass)){
        // Pull current pass hash from DB securely
        $pass_check_res = mysqli_query($conn, "SELECT password FROM teachers WHERE id=$teacher_id");
        $user_row = mysqli_fetch_assoc($pass_check_res);
        
        // Match string against your verification structure (adjust to password_verify if using hashes)
        if($old_pass === $user_row['password'] || password_verify($old_pass, $user_row['password'])){
            $new_secure_hash = password_hash($new_pass, PASSWORD_BCRYPT);
            
            // Supporting both plain-text checks and modern hashed updates gracefully
            $pass_update_query = "UPDATE teachers SET password='$new_secure_hash' WHERE id=$teacher_id";
            if(mysqli_query($conn, $pass_update_query)){
                $success_msg = "Account authentication parameters updated successfully!";
            } else {
                $error_msg = "Database Error: Failed to execute password migration statement.";
            }
        } else {
            $error_msg = "Verification mismatch: The current password entered is invalid.";
        }
    } else {
        $error_msg = "Authentication fields cannot be submitted empty.";
    }
}

// Fetch current teacher data arrays safely using the integer index parameter
$teacher_data_query = mysqli_query($conn, "SELECT * FROM teachers WHERE id=$teacher_id");
$teacher_data = mysqli_fetch_assoc($teacher_data_query);

include '../includes/header.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings | Teacher Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    // Pulls your unified layout rules and CSS variables seamlessly
    include '../includes/teacher_theme.php'; 
    ?>
    
    <style>
        /* PAGE SUB-HEADER METRIC BAR */
        .page-intro-header {
            margin-bottom: 30px;
            border-left: 4px solid var(--primary-brand);
            padding-left: 16px;
        }
        .page-intro-header h1 { margin: 0; font-size: 24px; font-weight: 700; color: var(--text-main); }
        .page-intro-header p { margin: 4px 0 0 0; font-size: 14px; color: var(--text-muted); }

        /* PARAMETER TWO-COLUMN CARD GRID CONTAINER */
        .settings-grid-layout { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); 
            gap: 30px; 
            animation: gridFadeReveal 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes gridFadeReveal { 
            from { opacity: 0; transform: translateY(12px); } 
            to { opacity: 1; transform: translateY(0); } 
        }

        .settings-component-card { 
            background: var(--surface-card); 
            padding: 32px; 
            border-radius: var(--card-radius); 
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05); 
            border: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card-header-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-main);
            margin: 0 0 24px 0;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-group-item { margin-bottom: 20px; }
        .form-group-item label { 
            display: block; 
            font-size: 11px; 
            font-weight: 700; 
            color: var(--text-muted); 
            margin-bottom: 8px; 
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-element-field { 
            width: 100%; 
            padding: 12px 14px; 
            border: 1px solid var(--border-color); 
            border-radius: var(--input-radius); 
            background: #ffffff; 
            color: var(--text-main); 
            outline: none; 
            font-size: 14px;
            box-sizing: border-box;
            transition: all 0.2s;
        }

        .input-element-field:focus { 
            border-color: var(--primary-brand); 
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        /* ACTIONS SUBMIT BUTTON ENGINES */
        .btn-action-save { 
            background: var(--primary-brand); 
            color: #ffffff; 
            border: none; 
            padding: 12px 24px; 
            border-radius: var(--input-radius); 
            cursor: pointer; 
            font-weight: 600; 
            font-size: 14px;
            transition: all 0.2s; 
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-action-save:hover { 
            background: var(--primary-hover); 
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.15); 
        }
        
        /* PREMIUM APP ALERT CALLOUT BOXES */
        .alert-premium {
            padding: 14px 16px;
            border-radius: var(--input-radius);
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid transparent;
        }
        .success-premium { background: #f0fdf4; color: #166534; border-color: #bbf7d0; }
        .danger-premium { background: #fef2f2; color: #991b1b; border-color: #fca5a5; }

        @media (max-width: 600px) {
            .settings-grid-layout { grid-template-columns: 1fr; }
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
            <h1>System Settings Configuration</h1>
            <p>Manage account administrative information, core parameters, and credential variables.</p>
        </div>

        <?php if(!empty($success_msg)): ?>
            <div class="alert-premium success-premium">
                <i class="fa-solid fa-circle-check"></i> <?php echo $success_msg; ?>
            </div>
        <?php endif; ?>

        <?php if(!empty($error_msg)): ?>
            <div class="alert-premium danger-premium">
                <i class="fa-solid fa-circle-xmark"></i> <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <div class="settings-grid-layout">
            
            <div class="settings-component-card">
                <div>
                    <h3 class="card-header-title">
                        <i class="fa-solid fa-id-card" style="color: var(--primary-brand);"></i> Teacher Profile Identity
                    </h3>
                    <form method="POST">
                        <div class="form-group-item">
                            <label>Your Full Name</label>
                            <input type="text" name="teacher_name" class="input-element-field" value="<?php echo htmlspecialchars($teacher_data['full_name'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group-item">
                            <label>Email Address Parameter</label>
                            <input type="email" name="teacher_email" class="input-element-field" value="<?php echo htmlspecialchars($teacher_data['email'] ?? ''); ?>" required>
                        </div>
                </div>
                        <div style="margin-top: 10px;">
                            <button type="submit" name="update_profile" class="btn-action-save">
                                <i class="fa-solid fa-floppy-disk"></i> Save Profile Changes
                            </button>
                        </div>
                    </form>
            </div>

            <div class="settings-component-card">
                <div>
                    <h3 class="card-header-title">
                        <i class="fa-solid fa-shield-halved" style="color: #64748b;"></i> Account Security Infrastructure
                    </h3>
                    <form method="POST">
                        <div class="form-group-item">
                            <label>Current Gateway Password</label>
                            <input type="password" name="old_pass" class="input-element-field" placeholder="••••••••" required>
                        </div>
                        <div class="form-group-item">
                            <label>New Passphrase Variable</label>
                            <input type="password" name="new_pass" class="input-element-field" placeholder="At least 8 modern characters" required>
                        </div>
                </div>
                        <div style="margin-top: 10px;">
                            <button type="submit" name="change_pass" class="btn-action-save" style="background: #1e293b;">
                                <i class="fa-solid fa-key"></i> Update Password Credentials
                            </button>
                        </div>
                    </form>
            </div>
            
        </div>
    </div>

<?php include '../includes/footer.php'; ?>
</body>
</html>