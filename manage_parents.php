<?php
session_start();
include '../db_connect.php';

// Security Check (YOUR EXACT ORIGINAL LOGIC)
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admins'){
    header("Location: ../login.php");
    exit();
}

$error = "";
$success = "";

// --- Logic: Add Parent with Robust Backend Validation ---
if(isset($_POST['add_parent_btn'])){
    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $student_roll_no = mysqli_real_escape_string($conn, trim($_POST['student_roll_no']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $plain_password = $_POST['password'];

    // 1. Backend Format Check: Standard Email Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid structural email address format.";
    }
    // 2. Backend Format Check: Pakistani Phone Standard (e.g., 03001234567 or +923001234567)
    elseif (!preg_match("/^((\+92)|(0092)|(0))3\d{2}-?\d{7}$/", $phone)) {
        $error = "Provide a valid mobile number (e.g., 03001234567 or +923001234567).";
    }
    else {
        // 3. Backend Security Check: Duplicate Entry Validation Query
        $check = mysqli_query($conn, "SELECT id FROM parents WHERE email = '$email'");
        if(mysqli_num_rows($check) > 0){
            $error = "Duplicate Entry: Parent email already registered!";
        } else {
            // Hash password securely if it clears backend validation hurdles
            $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);
            
            $q = "INSERT INTO parents (full_name, student_roll_no, email, phone, password) 
                  VALUES ('$full_name', '$student_roll_no', '$email', '$phone', '$hashed_password')";
            
            if(mysqli_query($conn, $q)){
                // Redirect to handle state properly via URL parameters
                header("Location: manage_parents.php?status=success");
                exit();
            } else {
                $error = "Database Error: " . mysqli_error($conn);
            }
        }
    }
}

// --- Logic: Delete Parent ---
if(isset($_GET['delete_id'])){
    $id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM parents WHERE id = '$id'");
    header("Location: manage_parents.php?status=deleted");
    exit();
}

include '../includes/header.php'; 
include '../includes/sidebar.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parents Management Directory</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    // Calls your unified premium style sheet engine
    include '../includes/admin_theme.php'; 
    ?>
    
    <style>
        .form-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 20px; }
        .input-group { display: flex; flex-direction: column; }
        .input-group label { font-weight: 600; color: var(--text-main); font-size: 12px; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px; }
        
        .form-control-input { padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; color: var(--text-main); background: #ffffff; transition: all 0.2s; box-sizing: border-box; width: 100%; font-family: inherit; outline: none; }
        .form-control-input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
        
        /* LIVE FEEDBACK BORDER VALIDATION ENGINE CLASS STYLES */
        .is-invalid-field { border-color: #ef4444 !important; background-color: #fffafb !important; }
        .error-text-hint { color: #ef4444; font-size: 11px; margin-top: 4px; font-weight: 500; min-height: 15px; display: block; }
        
        .btn-action-submit { background: var(--primary); color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-weight: 700; font-size: 14px; transition: background 0.2s; width: auto; display: inline-flex; align-items: center; gap: 6px; }
        .btn-action-submit:hover { background: #1d4ed8; }

        .data-table-view { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .data-table-view th { background: #f8fafc; padding: 14px 16px; text-align: left; border-bottom: 2px solid #e2e8f0; color: var(--text-muted); font-size: 12px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px; }
        .data-table-view td { padding: 14px 16px; text-align: left; border-bottom: 1px solid #f1f5f9; font-size: 14px; color: var(--text-main); vertical-align: middle; }
        
        .roll-badge { background: #f1f5f9; color: #334155; padding: 4px 10px; border-radius: 6px; font-size: 13px; font-weight: 600; border: 1px solid #e2e8f0; }
        
        .link-purge-action { color: #ef4444; text-decoration: none; font-weight: 600; font-size: 13px; transition: color 0.2s; display: inline-flex; align-items: center; gap: 4px; }
        .link-purge-action:hover { color: #b91c1c; }
        
        .alert-dismissible { padding: 14px 20px; border-radius: 8px; margin-bottom: 24px; font-size: 14px; font-weight: 600; border-left: 5px solid; position: relative; }
        .alert-saved-state { background: #dcfce7; color: #166534; border-color: #22c55e; }
        .alert-purged-state { background: #fee2e2; color: #991b1b; border-color: #ef4444; }
        .alert-kill-trigger { position: absolute; right: 16px; top: 50%; transform: translateY(-50%); background: none; border: none; font-size: 18px; cursor: pointer; color: inherit; line-height: 1; }

        @media (max-width: 1100px) { .form-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 700px) { .form-grid { grid-template-columns: 1fr; } }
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
            <h1 style="font-size: 28px; font-weight: 700; color: var(--text-main); margin: 0;">Parents Directory</h1>
            <p style="color: var(--text-muted); margin-top: 4px;">Provision primary records for verification mapping and family profile access setups.</p>
        </div>

        <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div class="alert-dismissible alert-saved-state">
                <i class="fa-solid fa-circle-check" style="margin-right: 6px;"></i> Success: Parent account created securely inside system database registry.
                <button class="alert-kill-trigger" onclick="this.parentElement.remove()">&times;</button>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['status']) && $_GET['status'] == 'deleted'): ?>
            <div class="alert-dismissible alert-purged-state">
                <i class="fa-regular fa-trash-can" style="margin-right: 6px;"></i> Notice: Parent profile record was permanently deleted from the registry dashboard.
                <button class="alert-kill-trigger" onclick="this.parentElement.remove()">&times;</button>
            </div>
        <?php endif; ?>

        <?php if(!empty($error)): ?>
            <div class="alert-dismissible alert-purged-state">
                <i class="fa-solid fa-triangle-exclamation" style="margin-right: 6px;"></i> Registration Halt: <?php echo $error; ?>
                <button class="alert-kill-trigger" onclick="this.parentElement.remove()">&times;</button>
            </div>
        <?php endif; ?>

        <div class="panel-card" style="padding: 32px; margin-bottom: 24px;">
            <h2 style="color: var(--text-main); margin: 0 0 24px 0; font-size: 20px; font-weight: 700;">👨‍👩‍👧 Parent Registration</h2>
            
            <form method="POST" id="parentRegistrationForm">
                <div class="form-grid">
                    <div class="input-group">
                        <label>Parent Full Name</label>
                        <input type="text" name="full_name" id="val_full_name" class="form-control-input" placeholder="Enter parent name">
                        <span class="error-text-hint" id="hint_full_name"></span>
                    </div>
                    <div class="input-group">
                        <label>Student Roll Number</label>
                        <input type="text" name="student_roll_no" id="val_student_roll_no" class="form-control-input" placeholder="e.g. 1001">
                        <span class="error-text-hint" id="hint_student_roll_no"></span>
                    </div>
                    <div class="input-group">
                        <label>Email Address</label>
                        <input type="text" name="email" id="val_email" class="form-control-input" placeholder="parent@example.com">
                        <span class="error-text-hint" id="hint_email"></span>
                    </div>
                    <div class="input-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" id="val_phone" class="form-control-input" placeholder="e.g. 03001234567">
                        <span class="error-text-hint" id="hint_phone"></span>
                    </div>
                    <div class="input-group">
                        <label>Login Password</label>
                        <input type="password" name="password" id="val_password" class="form-control-input" placeholder="Create secure password">
                        <span class="error-text-hint" id="hint_password"></span>
                    </div>
                </div>
                <button type="submit" name="add_parent_btn" class="btn-action-submit">
                    <i class="fa-solid fa-floppy-disk"></i> Save Parent Data
                </button>
            </form>
        </div>

        <div class="panel-card" style="padding: 32px;">
            <h3 style="color: var(--text-main); margin: 0 0 16px 0; font-size: 18px; font-weight: 700;">Registered Parents Directory</h3>
            <div style="overflow-x: auto;">
                <table class="data-table-view">
                    <thead>
                        <tr>
                            <th>Parent Name</th>
                            <th>Linked Student Roll</th>
                            <th>Email Address</th>
                            <th>Phone Number</th>
                            <th>Management Safe Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $parents = mysqli_query($conn, "SELECT * FROM parents ORDER BY id DESC");
                        if($parents && mysqli_num_rows($parents) > 0){
                            while($row = mysqli_fetch_assoc($parents)){
                                echo "<tr>
                                    <td style='font-weight: 600; color: var(--text-main);'>".htmlspecialchars($row['full_name'])."</td>
                                    <td><span class='roll-badge'>".htmlspecialchars($row['student_roll_no'])."</span></td>
                                    <td style='color: var(--text-muted);'>".htmlspecialchars($row['email'])."</td>
                                    <td style='color: var(--text-main);'>".htmlspecialchars($row['phone'])."</td>
                                    <td>
                                        <a href='manage_parents.php?delete_id=".$row['id']."' 
                                           class='link-purge-action' 
                                           onclick='return confirm(\"Are you sure you want to permanently remove this parent profile record?\")'>
                                            <i class='fa-regular fa-circle-xmark'></i> Remove
                                        </a>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align: center; color: var(--text-muted); padding: 30px; font-style: italic;'>No parent records found inside data storage clusters.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('parentRegistrationForm');
    if(!form) return;

    // Explicit Validation configuration schemas
    const fieldsConfig = {
        val_full_name: { regex: /^[a-zA-Z\s]{3,50}$/, emptyMsg: "Parent full profile name is required.", mismatchMsg: "Name must only utilize alphabetic text strings (min 3 chars)." },
        val_student_roll_no: { regex: /^[a-zA-Z0-9\s-]{1,20}$/, emptyMsg: "Linked student roll number code is required.", mismatchMsg: "Invalid structural notation inside roll entry." },
        val_email: { regex: /^[^\s@]+@[^\s@]+\.[^\s@]+$/, emptyMsg: "Form transmission email field is required.", mismatchMsg: "Please check email string formatting structure." },
        val_phone: { regex: /^((\+92)|(0092)|(0))3\d{2}-?\d{7}$/, emptyMsg: "Contact phone number string is required.", mismatchMsg: "Provide a valid mobile number (e.g., 03001234567)." },
        val_password: { regex: /^.{6,}$/, emptyMsg: "System parameter entry login password is required.", mismatchMsg: "Password must consist of at least 6 characters." }
    };

    // Attach listener logic bindings for immediate input feedback loops
    Object.keys(fieldsConfig).forEach(id => {
        const inputElement = document.getElementById(id);
        if (!inputElement) return;

        inputElement.addEventListener('input', function() {
            evaluateFieldValidity(inputElement, fieldsConfig[id]);
        });
    });

    function evaluateFieldValidity(input, schema) {
        const value = input.value.trim();
        const hintSpan = document.getElementById('hint_' + input.id.replace('val_', ''));

        if (value === "") {
            applyInvalidUI(input, hintSpan, schema.emptyMsg);
            return false;
        } else if (!schema.regex.test(value)) {
            applyInvalidUI(input, hintSpan, schema.mismatchMsg);
            return false;
        } else {
            clearInvalidUI(input, hintSpan);
            return true;
        }
    }

    function applyInvalidUI(input, hint, message) {
        input.classList.add('is-invalid-field');
        if (hint) hint.textContent = message;
    }

    function clearInvalidUI(input, hint) {
        input.classList.remove('is-invalid-field');
        if (hint) hint.textContent = "";
    }

    // Block submission if verification evaluations fail
    form.addEventListener('submit', function(event) {
        let executionPermitted = true;

        Object.keys(fieldsConfig).forEach(id => {
            const currentField = document.getElementById(id);
            if (currentField) {
                const status = evaluateFieldValidity(currentField, fieldsConfig[id]);
                if (!status) {
                    executionPermitted = false;
                }
            }
        });

        if (!executionPermitted) {
            event.preventDefault();
        }
    });
});
</script>
</body>
</html>