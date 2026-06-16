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

// --- 1. Logic: Add Teacher with Robust Backend Validation (YOUR EXACT ORIGINAL LOGIC) ---
if(isset($_POST['add_teacher_btn'])){
    $teacher_id = mysqli_real_escape_string($conn, strtoupper(trim($_POST['teacher_id'])));
    $name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $plain_password = $_POST['password'];
    $dept = mysqli_real_escape_string($conn, $_POST['department']);
    $qual = mysqli_real_escape_string($conn, trim($_POST['qualification']));

    // 1. Backend Format Check: Teacher ID Pattern (e.g., TCH-001)
    if (!preg_match("/^TCH-\d{3,}$/", $teacher_id)) {
        $error = "Invalid Teacher ID format! Please match the format pattern exactly (e.g., TCH-001).";
    }
    // 2. Backend Format Check: Standard Email Validation
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid structural email address format.";
    }
    else {
        // 3. Backend Security Check: Duplicate Entry Validation Query
        $check = mysqli_query($conn, "SELECT id FROM teachers WHERE email = '$email' OR teacher_id = '$teacher_id'");
        if(mysqli_num_rows($check) > 0){
            $error = "Duplicate Entry: This Teacher ID or Email address is already registered in the system!";
        } else {
            // Hash password securely if it clears backend validation hurdles
            $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);
            
            $q = "INSERT INTO teachers (teacher_id, full_name, email, password, department, qualification) 
                  VALUES ('$teacher_id', '$name', '$email', '$hashed_password', '$dept', '$qual')";
            
            if(mysqli_query($conn, $q)){
                // Redirect to handle state properly via URL parameters
                header("Location: manage_teachers.php?status=success");
                exit();
            } else {
                $error = "Database Processing Error: " . mysqli_error($conn);
            }
        }
    }
}

// --- 2. Logic: Delete Teacher (YOUR EXACT ORIGINAL LOGIC) ---
if(isset($_GET['delete_id'])){
    $id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM teachers WHERE id = '$id'");
    header("Location: manage_teachers.php?status=deleted");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Directory Management Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    // Calls your new unified style sheet engine
    include '../includes/admin_theme.php'; 
    ?>
    
    <style>
        /* Form Layout Grid System */
        .form-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); 
            gap: 20px; 
            margin-bottom: 24px;
        }
        .input-group { display: flex; flex-direction: column; }
        .input-group label { margin-bottom: 8px; font-weight: 600; color: var(--text-main); font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
        
        /* Modern form interaction modifiers */
        .input-group input, .input-group select { 
            padding: 12px 16px; 
            border: 1px solid #cbd5e1; 
            border-radius: 8px; 
            font-size: 14px; 
            color: var(--text-main);
            box-sizing: border-box;
            outline: none;
            font-family: inherit;
            transition: all 0.2s ease-in-out;
        }
        .input-group input:focus, .input-group select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Interactive Validation Styles */
        .is-invalid-field {
            border-color: #ef4444 !important;
            background-color: #fffafb !important;
        }
        .error-text-hint {
            color: #ef4444;
            font-size: 12px;
            margin-top: 5px;
            display: block;
            font-weight: 500;
            min-height: 15px;
        }
        
        /* Notification Framework Alerts */
        .alert { padding: 16px 20px; border-radius: 8px; margin-bottom: 24px; position: relative; font-size: 14px; font-weight: 600; border-left: 4px solid; }
        .alert-success { background: #dcfce7; color: #166534; border-color: #22c55e; }
        .alert-error { background: #fee2e2; color: #991b1b; border-color: #ef4444; }
        .btn-close-alert { position: absolute; right: 16px; top: 50%; transform: translateY(-50%); background: none; border: none; font-size: 18px; cursor: pointer; color: inherit; }
    </style>
</head>
<body>

    <?php 
    // Calls your new navigation components
    include '../includes/admin_sidebar.php'; 
    include '../includes/admin_navbar.php'; 
    ?>

    <div class="main-content">
        
        <div style="border-left: 6px solid var(--primary); padding-left: 20px; margin-bottom: 32px;">
            <h1 style="font-size: 28px; font-weight: 700; color: var(--text-main); margin: 0;">Faculty Administration</h1>
            <p style="color: var(--text-muted); margin-top: 4px;">Enroll new teachers and maintain active professional data profiles.</p>
        </div>

        <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div class="alert alert-success">
                <strong>Success!</strong> Faculty profile generated and registered securely inside database records.
                <button type="button" class="btn-close-alert" onclick="this.parentElement.remove()">&times;</button>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['status']) && $_GET['status'] == 'deleted'): ?>
            <div class="alert alert-error">
                <strong>Notice:</strong> Faculty member was safely removed from the system registry.
                <button type="button" class="btn-close-alert" onclick="this.parentElement.remove()">&times;</button>
            </div>
        <?php endif; ?>

        <?php if($error != ""): ?>
            <div class="alert alert-error">
                <strong>Registration Halt:</strong> <?php echo $error; ?>
                <button type="button" class="btn-close-alert" onclick="this.parentElement.remove()">&times;</button>
            </div>
        <?php endif; ?>

        <div class="panel-card" style="margin-bottom: 32px;">
            <h3 style="margin-top: 0; color: var(--text-main); font-size: 18px; font-weight: 700;">
                <i class="fa-solid fa-user-plus" style="color: var(--primary); margin-right: 8px;"></i> Add New Faculty Member
            </h3>
            <hr style="border: 0; border-top: 1px solid #f1f5f9; margin-bottom: 24px;">
            
            <form action="" method="POST" id="teacherEnrollmentForm">
                <div class="form-grid">
                    <div class="input-group">
                        <label>Teacher ID</label>
                        <input type="text" name="teacher_id" id="val_teacher_id" placeholder="e.g. TCH-001">
                        <span class="error-text-hint" id="hint_teacher_id"></span>
                    </div>
                    <div class="input-group">
                        <label>Full Name</label>
                        <input type="text" name="full_name" id="val_full_name" placeholder="Full Name">
                        <span class="error-text-hint" id="hint_full_name"></span>
                    </div>
                    <div class="input-group">
                        <label>Email Address</label>
                        <input type="text" name="email" id="val_email" placeholder="Email Address">
                        <span class="error-text-hint" id="hint_email"></span>
                    </div>
                    <div class="input-group">
                        <label>System Password</label>
                        <input type="password" name="password" id="val_password" placeholder="Password">
                        <span class="error-text-hint" id="hint_password"></span>
                    </div>
                    <div class="input-group">
                        <label>Assigned Department</label>
                        <select name="department" id="val_department">
                            <option value="">Select Department</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="English">English</option>
                            <option value="Urdu">Urdu</option>
                            <option value="Math">Math</option>
                            <option value="Physics">Physics</option>
                            <option value="Chemistry">Chemistry</option>
                            <option value="Biology">Biology</option>
                        </select>
                        <span class="error-text-hint" id="hint_department"></span>
                    </div>
                    <div class="input-group">
                        <label>Professional Qualification</label>
                        <input type="text" name="qualification" id="val_qualification" placeholder="Qualification (e.g. MSCS)">
                        <span class="error-text-hint" id="hint_qualification"></span>
                    </div>
                </div>
                <button type="submit" name="add_teacher_btn" class="logout-btn" style="background: var(--primary); color: white; border: none; padding: 12px 32px; font-weight: 700; border-radius: 8px; font-size: 14px; margin-top: 8px;">
                    Save Teacher Profile
                </button>
            </form>
        </div>

        <div class="panel-card">
            <h3 style="margin-top: 0; color: var(--text-main); font-size: 16px; font-weight: 600;">Registered Teachers Directory</h3>
            <div style="overflow-x: auto; margin-top: 16px;">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name / Email</th>
                            <th>Department</th>
                            <th>Qualification</th>
                            <th>Action Operations</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Loops your live data block exactly as written before
                        $teachers = mysqli_query($conn, "SELECT * FROM teachers ORDER BY id DESC");
                        if(mysqli_num_rows($teachers) > 0){
                            while($row = mysqli_fetch_assoc($teachers)){
                                ?>
                                <tr>
                                    <td><strong style="color: #334155;"><?php echo htmlspecialchars($row['teacher_id']); ?></strong></td>
                                    <td>
                                        <div style="color: var(--text-main); font-weight: 600;"><?php echo htmlspecialchars($row['full_name']); ?></div>
                                        <div style="font-size: 13px; color: var(--text-muted); margin-top: 2px;"><?php echo htmlspecialchars($row['email']); ?></div>
                                    </td>
                                    <td><span style="background: #eff6ff; color: var(--primary); border: 1px solid #bfdbfe; padding: 4px 10px; border-radius: 6px; font-size: 13px; font-weight: 600;"><?php echo htmlspecialchars($row['department']); ?></span></td>
                                    <td><span style="color: var(--text-main); font-weight: 500;"><?php echo htmlspecialchars($row['qualification']); ?></span></td>
                                    <td>
                                        <a href="manage_teachers.php?delete_id=<?php echo $row['id']; ?>" 
                                           style="color: #ef4444; font-weight: 600; text-decoration: none; font-size: 14px;"
                                           onclick="return confirm('Are you sure you want to delete this teacher profile record?')">
                                            <i class="fa-solid fa-trash-can"></i> Remove
                                        </a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            ?>
                            <tr><td colspan="5" style="text-align: center; color: var(--text-muted); padding: 32px; font-style: italic;">No teachers found inside data storage clusters.</td></tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('teacherEnrollmentForm');
    
    // Explicit Validation configuration schemas
    const fieldsConfig = {
        val_teacher_id: { regex: /^TCH-\d{3,}$/i, emptyMsg: "Teacher ID field is required.", mismatchMsg: "Format pattern mismatch! Use TCH-001 syntax." },
        val_full_name: { regex: /^[a-zA-Z\s]{3,50}$/, emptyMsg: "Full profile name is required.", mismatchMsg: "Name must only utilize text strings (min 3 chars)." },
        val_email: { regex: /^[^\s@]+@[^\s@]+\.[^\s@]+$/, emptyMsg: "Form transmission email field is required.", mismatchMsg: "Please check email string formatting structure." },
        val_password: { regex: /^.{6,}$/, emptyMsg: "System parameter login password is required.", mismatchMsg: "Password must consist of at least 6 characters." },
        val_department: { regex: /.+/, emptyMsg: "Please pick an assignment department stream option.", mismatchMsg: "" },
        val_qualification: { regex: /.+/, emptyMsg: "Highest verified technical credential field required.", mismatchMsg: "" }
    };

    // Attach listener logic bindings for immediate input feedback loops
    Object.keys(fieldsConfig).forEach(id => {
        const inputElement = document.getElementById(id);
        if (!inputElement) return;

        inputElement.addEventListener('input', function() {
            evaluateFieldValidity(inputElement, fieldsConfig[id]);
        });
        
        // Target dropdown selectors with custom change logic hooks
        if (inputElement.tagName === 'SELECT') {
            inputElement.addEventListener('change', function() {
                evaluateFieldValidity(inputElement, fieldsConfig[id]);
            });
        }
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