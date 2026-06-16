<?php
session_start();
include '../db_connect.php';

// Security Check
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admins'){
    header("Location: ../login.php");
    exit();
}

$admin_id = $_SESSION['user_id'];
$success_msg = "";
$error_msg = "";

// Form Submission Logic: Profile Update
if(isset($_POST['update_profile'])){
    $name = mysqli_real_escape_string($conn, $_POST['admin_name']);
    $email = mysqli_real_escape_string($conn, $_POST['admin_email']);
    
    // FIXED: Changed column reference from 'id' to 'admin_id'
    $update_query = "UPDATE admins SET full_name='$name', email='$email' WHERE admin_id=$admin_id";
    if(mysqli_query($conn, $update_query)){
        $_SESSION['user_name'] = $name; // Update active session name
        $success_msg = "Profile updated successfully!";
    } else {
        $error_msg = "Failed to update profile configurations.";
    }
}

// Form Submission Logic: Account Security Password Changes
if(isset($_POST['change_pass'])){
    $old_pass = mysqli_real_escape_string($conn, $_POST['old_pass']);
    $new_pass = mysqli_real_escape_string($conn, $_POST['new_pass']);
    
    if(!empty($old_pass) && !empty($new_pass)){
        // FIXED: Changed column reference from 'id' to 'admin_id'
        $check_query = mysqli_query($conn, "SELECT password FROM admins WHERE admin_id=$admin_id");
        $admin_user = mysqli_fetch_assoc($check_query);
        
        if($admin_user) {
            // Verifying password input matches db hash record or plain string gracefully
            if($old_pass === $admin_user['password'] || password_verify($old_pass, $admin_user['password'])){
                
                // FIXED: Enforced secure hashing using PASSWORD_DEFAULT for security consistency
                $hashed_new_pass = password_hash($new_pass, PASSWORD_DEFAULT);
                
                // FIXED: Changed column reference from 'id' to 'admin_id'
                $update_pass_query = "UPDATE admins SET password='$hashed_new_pass' WHERE admin_id=$admin_id";
                if(mysqli_query($conn, $update_pass_query)){
                    $success_msg = "Security credentials updated successfully!";
                } else {
                    $error_msg = "Error updating database records.";
                }
            } else {
                $error_msg = "The current password you entered is incorrect.";
            }
        } else {
            $error_msg = "Admin record not found.";
        }
    } else {
        $error_msg = "Please fill in all security input parameters.";
    }
}

// Fetch current admin data safely
// FIXED: Changed column reference from 'id' to 'admin_id'
$query_result = mysqli_query($conn, "SELECT * FROM admins WHERE admin_id=$admin_id");
$fetched_data = mysqli_fetch_assoc($query_result);

// FIX: If data is null, fall back to empty strings instead of throwing an array offset warning
$admin_data = $fetched_data ? $fetched_data : ['full_name' => '', 'email' => ''];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings & Security Configuration</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    // Calls your unified premium style sheet engine
    include '../includes/admin_theme.php'; 
    ?>
    
    <style>
        /* Responsive Flexbox/Grid alignment layout matrix */
        .settings-grid-layout { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); 
            gap: 24px; 
            margin-top: 8px;
        }

        @media screen and (max-width: 600px) {
            .settings-grid-layout { grid-template-columns: 1fr; }
        }

        .settings-card-header {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-main);
            margin: 0 0 24px 0;
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .settings-group { margin-bottom: 20px; }
        
        .settings-group label { 
            display: block; 
            font-size: 11px; 
            font-weight: 700; 
            color: var(--text-muted); 
            margin-bottom: 8px; 
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .settings-input-control { 
            width: 100%; 
            padding: 12px 16px; 
            border: 1px solid #cbd5e1; 
            border-radius: 8px; 
            background: #ffffff; 
            color: var(--text-main); 
            outline: none; 
            font-size: 14px;
            box-sizing: border-box;
            font-family: inherit;
            transition: all 0.2s ease;
        }

        .settings-input-control:focus { 
            border-color: var(--primary); 
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .settings-action-btn { 
            background: var(--primary); 
            color: white; 
            border: none; 
            padding: 12px 24px; 
            border-radius: 8px; 
            cursor: pointer; 
            font-weight: 700; 
            font-size: 14px;
            transition: all 0.2s ease; 
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .settings-action-btn:hover { 
            background: #1d4ed8; 
            transform: translateY(-1px); 
        }
        
        /* Message Banner Layouts */
        .msg-banner { padding: 14px 20px; border-radius: 8px; margin-bottom: 24px; font-size: 14px; font-weight: 600; }
        .msg-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .msg-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    </style>
</head>
<body>

    <?php 
    // Calls your workspace navigation components 
    include '../includes/admin_sidebar.php'; 
    include '../includes/admin_navbar.php'; 
    ?>

    <div class="main-content">
        
        <div style="border-left: 6px solid var(--primary); padding-left: 20px; margin-bottom: 32px;">
            <h1 style="font-size: 28px; font-weight: 700; color: var(--text-main); margin: 0;">System Settings</h1>
            <p style="color: var(--text-muted); margin-top: 4px;">Update global admin credentials and keep core account security profiles secure.</p>
        </div>

        <?php if(!empty($success_msg)): ?>
            <div class="msg-banner msg-success"><i class="fa-solid fa-circle-check" style="margin-right: 6px;"></i> <?php echo $success_msg; ?></div>
        <?php endif; ?>
        
        <?php if(!empty($error_msg)): ?>
            <div class="msg-banner msg-danger"><i class="fa-solid fa-circle-exclamation" style="margin-right: 6px;"></i> <?php echo $error_msg; ?></div>
        <?php endif; ?>

        <div class="settings-grid-layout">
            
            <div class="panel-card" style="padding: 32px;">
                <h3 class="settings-card-header">
                    <i class="fa-regular fa-user" style="color: var(--primary);"></i> Admin Profile Details
                </h3>
                <form method="POST">
                    <div class="settings-group">
                        <label>Your Full Name</label>
                        <input type="text" name="admin_name" class="settings-input-control" value="<?php echo htmlspecialchars($admin_data['full_name']); ?>" required>
                    </div>
                    <div class="settings-group">
                        <label>Email Address</label>
                        <input type="email" name="admin_email" class="settings-input-control" value="<?php echo htmlspecialchars($admin_data['email']); ?>" required>
                    </div>
                    <button type="submit" name="update_profile" class="settings-action-btn">
                        <i class="fa-regular fa-floppy-disk" style="font-size: 13px;"></i> Save Profile Changes
                    </button>
                </form>
            </div>

            <div class="panel-card" style="padding: 32px;">
                <h3 class="settings-card-header">
                    <i class="fa-solid fa-shield-halved" style="color: #64748b;"></i> Account Security
                </h3>
                <form method="POST">
                    <div class="settings-group">
                        <label>Current Password</label>
                        <input type="password" name="old_pass" class="settings-input-control" placeholder="••••••••" required>
                    </div>
                    <div class="settings-group">
                        <label>New Password</label>
                        <input type="password" name="new_pass" class="settings-input-control" placeholder="Minimum 8 characters long" required>
                    </div>
                    <button type="submit" name="change_pass" class="settings-action-btn" style="background: #1e293b;">
                        <i class="fa-solid fa-key" style="font-size: 13px;"></i> Update Passphrase
                    </button>
                </form>
            </div>
            
        </div>
        
    </div>

</body>
</html>