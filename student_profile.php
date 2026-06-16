<?php
session_start();
include '../db_connect.php';

// Security Check
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'students'){
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$success_msg = "";

// Form Submission Logic
if(isset($_POST['update_profile'])){
    $name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $email = mysqli_real_escape_string($conn, $_POST['student_email']);
    
    $update_query = "UPDATE students SET full_name='$name', email='$email' WHERE id='$student_id'";
    if(mysqli_query($conn, $update_query)){
        $_SESSION['user_name'] = $name; 
        $success_msg = "Profile updated successfully!";
    }
}

$fetch_query = mysqli_query($conn, "SELECT * FROM students WHERE id='$student_id'");
if(mysqli_num_rows($fetch_query) > 0) {
    $student_data = mysqli_fetch_assoc($fetch_query);
} else {
    $student_data = [
        'full_name' => 'Not Found',
        'email' => 'Not Found',
        'class_name' => 'Not Assigned'
    ];
}

include '../includes/header.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings | Student Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    // Pulls your unified layout rules and CSS variables seamlessly
    include '../includes/student_theme.php'; 
    ?>
    
    <style>
        /* TOP CONTROLS CONTEXT HEADER */
        .page-intro-header {
            border-left: 4px solid var(--primary-brand);
            padding-left: 16px;
            margin-bottom: 32px;
        }
        .page-intro-header h1 { margin: 0; font-size: 24px; font-weight: 700; color: var(--text-main); }
        .page-intro-header p { margin: 4px 0 0 0; font-size: 13px; color: var(--text-muted); }

        /* GRID PLATFORM ARCHITECTURE */
        .settings-layout-matrix {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 24px;
            align-items: start;
        }
        @media (max-width: 576px) {
            .settings-layout-matrix { grid-template-columns: 1fr; }
        }

        .settings-surface-card {
            background: var(--surface-card);
            border: 1px solid var(--border-color);
            border-radius: var(--card-radius);
            padding: 32px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }

        .settings-card-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-main);
            margin: 0 0 24px 0;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* FORM INPUT STYLING LOGIC */
        .input-field-group {
            margin-bottom: 20px;
        }
        .input-field-group label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .input-field-wrapper {
            position: relative;
        }
        .input-field-wrapper i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
        }
        .input-field-wrapper .form-custom-control {
            width: 100%;
            padding: 12px 14px 12px 40px;
            border: 1px solid var(--border-color);
            border-radius: var(--input-radius);
            background: #f8fafc;
            color: var(--text-main);
            outline: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .input-field-wrapper .form-custom-control:focus {
            border-color: var(--primary-brand);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.06);
        }

        /* SUBMISSION UTILITIES */
        .btn-action-submit {
            background: var(--primary-brand);
            color: #ffffff;
            border: none;
            padding: 12px 24px;
            border-radius: var(--input-radius);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-action-submit:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .alert-toast-success {
            background: rgba(16, 185, 129, 0.08);
            color: var(--success-emerald);
            border: 1px solid rgba(16, 185, 129, 0.15);
            padding: 14px 18px;
            border-radius: var(--input-radius);
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
    </style>
</head>
<body>

    <?php 
    // Injects responsive layouts and sidebar templates
    include '../includes/student_sidebar.php'; 
    include '../includes/student_navbar.php'; 
    ?>

    <main class="student-main-wrapper">
        
        <div class="page-intro-header">
            <h1>Account Configuration</h1>
            <p>Modify personal identification metrics and update profile operational parameters.</p>
        </div>

        <?php if($success_msg): ?>
            <div class="alert-toast-success">
                <i class="fa-solid fa-circle-check"></i>
                <span><?php echo $success_msg; ?></span>
            </div>
        <?php endif; ?>

        <div class="settings-layout-matrix">
            
            <div class="settings-surface-card">
                <h3 class="settings-card-title">
                    <i class="fa-solid fa-user-gear" style="color: var(--primary-brand);"></i> Personal Profile Identity
                </h3>
                <form method="POST">
                    <div class="input-field-group">
                        <label>Your Full Name</label>
                        <div class="input-field-wrapper">
                            <i class="fa-solid fa-signature"></i>
                            <input type="text" name="student_name" class="form-custom-control" value="<?php echo htmlspecialchars($student_data['full_name']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="input-field-group">
                        <label>Email Address</label>
                        <div class="input-field-wrapper">
                            <i class="fa-solid fa-envelope"></i>
                            <input type="email" name="student_email" class="form-custom-control" value="<?php echo htmlspecialchars($student_data['email']); ?>" required>
                        </div>
                    </div>
                    
                    <button type="submit" name="update_profile" class="btn-action-submit" style="margin-top: 10px;">
                        <i class="fa-solid fa-floppy-disk"></i> Save Profile Details
                    </button>
                </form>
            </div>

            <div class="settings-surface-card">
                <h3 class="settings-card-title">
                    <i class="fa-solid fa-shield-keyhole" style="color: var(--danger-rose);"></i> Account Security Infrastructure
                </h3>
                <form method="POST">
                    <div class="input-field-group">
                        <label>Current Account Password</label>
                        <div class="input-field-wrapper">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" name="old_pass" class="form-custom-control" placeholder="••••••••">
                        </div>
                    </div>
                    
                    <div class="input-field-group">
                        <label>New Passphrase Key</label>
                        <div class="input-field-wrapper">
                            <i class="fa-solid fa-key"></i>
                            <input type="password" name="new_pass" class="form-custom-control" placeholder="Minimum 8 characters standard">
                        </div>
                    </div>
                    
                    <button type="submit" name="change_pass" class="btn-action-submit" style="background: #1e293b; margin-top: 10px;">
                        <i class="fa-solid fa-rotate"></i> Update Password Token
                    </button>
                </form>
            </div>

        </div>

    </main>

<?php include '../includes/footer.php'; ?>
</body>
</html>