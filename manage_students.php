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

// Authentic array containing verified college modules
$standard_college_classes = [
    "1st Year (Pre-Engineering)",
    "1st Year (Pre-Medical)",
    "1st Year (ICS)",
    "1st Year (I.Com)",
    "1st Year (Arts)",
    "2nd Year (Pre-Engineering)",
    "2nd Year (Pre-Medical)",
    "2nd Year (ICS)",
    "2nd Year (I.Com)",
    "2nd Year (Arts)",
    "BS Computer Science (BSCS)",
    "BS Information Technology (BSIT)",
    "BS Software Engineering (BSSE)",
    "BBA",
    "BS English",
    "BS Mathematics"
];

// --- 1. Logic: Add Student with Robust Backend Validation (YOUR EXACT ORIGINAL LOGIC) ---
if(isset($_POST['add_student_btn'])){
    $student_id = mysqli_real_escape_string($conn, strtoupper(trim($_POST['student_id'])));
    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $roll_no = mysqli_real_escape_string($conn, trim($_POST['roll_no']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $class_name = mysqli_real_escape_string($conn, trim($_POST['class_name']));
    $plain_password = $_POST['password'];

    // 1. Backend Format Check: Student ID Pattern (e.g., STU-100)
    if (!preg_match("/^STU-\d{2,}$/i", $student_id)) {
        $error = "Invalid Student ID format! Please match the format pattern exactly (e.g., STU-100).";
    }
    // 2. Backend Format Check: Standard Email Validation
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid structural email address format.";
    }
    // Strict Verification: Ensure submitted class is within our predefined array framework
    elseif (!in_array($class_name, $standard_college_classes)) {
        $error = "Invalid system selection parameters inside class allocation context.";
    }
    else {
        // 3. Backend Security Check: Duplicate Entry Validation Query
        $check = mysqli_query($conn, "SELECT id FROM students WHERE email = '$email' OR student_id = '$student_id'");
        if(mysqli_num_rows($check) > 0){
            $error = "Duplicate Entry: This Student ID or Email address is already registered in the system!";
        } else {
            // Hash password securely if it clears backend validation hurdles
            $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);
            
            $q = "INSERT INTO students (student_id, full_name, roll_no, email, class_name, password) 
                  VALUES ('$student_id', '$full_name', '$roll_no', '$email', '$class_name', '$hashed_password')";
            
            if(mysqli_query($conn, $q)) {
                // Redirect to handle state properly via URL parameters
                header("Location: manage_students.php?status=success");
                exit();
            } else {
                $error = "Database Processing Error: " . mysqli_error($conn);
            }
        }
    }
}

// --- 2. Logic: Delete Student (YOUR EXACT ORIGINAL LOGIC) ---
if(isset($_GET['delete_id'])){
    $id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM students WHERE id = '$id'");
    header("Location: manage_students.php?status=deleted");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Directory Management Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    // Calls your new unified style sheet engine
    include '../includes/admin_theme.php'; 
    ?>
    
    <style>
        /* Form Field Element Adaptations */
        .form-grid { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            gap: 20px; 
            margin-bottom: 24px; 
        }
        .input-group { display: flex; flex-direction: column; }
        .input-group label { margin-bottom: 8px; font-weight: 600; color: var(--text-main); font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
        
        .input-group input, .input-group select { 
            padding: 12px 16px; 
            border: 1px solid #cbd5e1; 
            border-radius: 8px; 
            font-size: 14px; 
            color: var(--text-main);
            box-sizing: border-box;
            outline: none;
            transition: all 0.2s ease-in-out; 
            background-color: #fff;
        }
        .input-group input:focus, .input-group select:focus { 
            border-color: var(--primary); 
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        /* Interactive Input Feedback Highlights */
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
        
        /* Notification Box Updates */
        .alert { padding: 16px 20px; border-radius: 8px; margin-bottom: 24px; position: relative; font-size: 14px; font-weight: 600; border-left: 4px solid; }
        .alert-success { background: #dcfce7; color: #166534; border-color: #22c55e; }
        .alert-error { background: #fee2e2; color: #991b1b; border-color: #ef4444; }
        .btn-close-alert { position: absolute; right: 16px; top: 50%; transform: translateY(-50%); background: none; border: none; font-size: 18px; cursor: pointer; color: inherit; }

        @media (max-width: 900px) { .form-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 600px) { .form-grid { grid-template-columns: 1fr; } }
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
            <h1 style="font-size: 28px; font-weight: 700; color: var(--text-main); margin: 0;">Student Records Center</h1>
            <p style="color: var(--text-muted); margin-top: 4px;">Register system accounts and track current directory allocations.</p>
        </div>
        
        <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div class="alert alert-success">
                <strong>Success!</strong> Student registration profile successfully created inside database records.
                <button type="button" class="btn-close-alert" onclick="this.parentElement.remove()">&times;</button>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['status']) && $_GET['status'] == 'deleted'): ?>
            <div class="alert alert-error">
                <strong>Notice:</strong> Student profile record has been successfully removed from the database registry.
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
                <i class="fa-solid fa-user-plus" style="color: var(--primary); margin-right: 8px;"></i> Student Registration
            </h3>
            <hr style="border: 0; border-top: 1px solid #f1f5f9; margin-bottom: 24px;">
            
            <form method="POST" id="studentRegistrationForm">
                <div class="form-grid">
                    <div class="input-group">
                        <label>Student ID</label>
                        <input type="text" name="student_id" id="val_student_id" placeholder="ID (e.g. STU-100)">
                        <span class="error-text-hint" id="hint_student_id"></span>
                    </div>
                    <div class="input-group">
                        <label>Full Name</label>
                        <input type="text" name="full_name" id="val_full_name" placeholder="Full Name">
                        <span class="error-text-hint" id="hint_full_name"></span>
                    </div>
                    <div class="input-group">
                        <label>Roll Number</label>
                        <input type="text" name="roll_no" id="val_roll_no" placeholder="Roll No">
                        <span class="error-text-hint" id="hint_roll_no"></span>
                    </div>
                    <div class="input-group">
                        <label>Email Address</label>
                        <input type="text" name="email" id="val_email" placeholder="Email">
                        <span class="error-text-hint" id="hint_email"></span>
                    </div>
                    
                    <div class="input-group">
                        <label>Class / Section</label>
                        <select name="class_name" id="val_class_name">
                            <option value="">-- Select Allocated Class --</option>
                            <?php
                            // Generating options safely using loop architecture
                            foreach ($standard_college_classes as $class) {
                                echo "<option value='" . htmlspecialchars($class) . "'>" . htmlspecialchars($class) . "</option>";
                            }
                            ?>
                        </select>
                        <span class="error-text-hint" id="hint_class_name"></span>
                    </div>
                    
                    <div class="input-group">
                        <label>System Password</label>
                        <input type="password" name="password" id="val_password" placeholder="Password">
                        <span class="error-text-hint" id="hint_password"></span>
                    </div>
                </div>
                <button type="submit" name="add_student_btn" class="logout-btn" style="background: var(--primary); color: white; border: none; padding: 12px 32px; font-weight: 700; border-radius: 8px; font-size: 14px; cursor: pointer;">
                    Register Student Account
                </button>
            </form>
        </div>

        <div class="panel-card">
            <h3 style="margin-top: 0; color: var(--text-main); font-size: 16px; font-weight: 600;">Current Student List</h3>
            <div style="overflow-x: auto; margin-top: 16px;">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Roll No</th>
                            <th>Email</th>
                            <th>Class</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
                        if(mysqli_num_rows($res) > 0){
                            while($row = mysqli_fetch_assoc($res)){
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($row['student_id']); ?></strong></td>
                                    <td><span style="color: var(--text-main); font-weight: 600;"><?php echo htmlspecialchars($row['full_name']); ?></span></td>
                                    <td><span style="background: #f1f5f9; padding: 4px 8px; border-radius: 6px; font-size: 13px; font-weight: 600; color: #334155;">#<?php echo htmlspecialchars($row['roll_no']); ?></span></td>
                                    <td style="color: var(--text-muted);"><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><span style="background: #eff6ff; color: var(--primary); border: 1px solid #bfdbfe; padding: 4px 10px; border-radius: 6px; font-size: 13px; font-weight: 600;"><?php echo htmlspecialchars($row['class_name']); ?></span></td>
                                    <td>
                                        <a href="manage_students.php?delete_id=<?php echo $row['id']; ?>" 
                                           style="color: #ef4444; font-weight: 600; text-decoration: none; font-size: 14px;"
                                           onclick="return confirm('Are you sure you want to permanently remove this student profile record?')">
                                            <i class="fa-solid fa-trash-can"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            ?>
                            <tr><td colspan="6" style="text-align: center; color: var(--text-muted); padding: 32px; font-style: italic;">No student records found inside data storage clusters.</td></tr>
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
    const form = document.getElementById('studentRegistrationForm');
    
    // Explicit Validation configuration schemas (Maintained architecture precisely)
    const fieldsConfig = {
        val_student_id: { regex: /^STU-\d{2,}$/i, emptyMsg: "Student ID field is required.", mismatchMsg: "Format pattern mismatch! Use STU-100 syntax." },
        val_full_name: { regex: /^[a-zA-Z\s]{3,50}$/, emptyMsg: "Full profile name is required.", mismatchMsg: "Name must only utilize alphabetic text strings (min 3 chars)." },
        val_roll_no: { regex: /^[a-zA-Z0-9\s-]{1,20}$/, emptyMsg: "Roll number reference code is required.", mismatchMsg: "Invalid structural notation inside roll entry." },
        val_email: { regex: /^[^\s@]+@[^\s@]+\.[^\s@]+$/, emptyMsg: "Form transmission email field is required.", mismatchMsg: "Please check email string formatting structure." },
        val_class_name: { regex: /.+/, emptyMsg: "Class allocation parameter context is required.", mismatchMsg: "" },
        val_password: { regex: /^.{6,}$/, emptyMsg: "System parameter entry login password is required.", mismatchMsg: "Password must consist of at least 6 characters." }
    };

    // Attach listener logic bindings for immediate input feedback loops
    Object.keys(fieldsConfig).forEach(id => {
        const inputElement = document.getElementById(id);
        if (!inputElement) return;

        // Automatically bind structural events depending on node layout type
        const eventType = inputElement.tagName === 'SELECT' ? 'change' : 'input';

        inputElement.addEventListener(eventType, function() {
            evaluateFieldValidity(inputElement, fieldsConfig[id]);
        });
    });

    function evaluateFieldValidity(input, schema) {
        const value = input.value.trim();
        const hintSpan = document.getElementById('hint_' + input.id.replace('val_', ''));

        if (value === "") {
            applyInvalidUI(input, hintSpan, schema.emptyMsg);
            return false;
        } else if (schema.mismatchMsg !== "" && !schema.regex.test(value)) {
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