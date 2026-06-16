<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../db_connect.php'; 

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Authentic array containing verified college modules to cross-check signup inputs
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

if(isset($_POST['submit_btn'])){
    
    // 1. Sanitize Inputs (Fixed variable names alignment carefully)
    $student_id = mysqli_real_escape_string($conn, strtoupper(trim($_POST['student_id'])));
    $name       = mysqli_real_escape_string($conn, strip_tags($_POST['full_name']));
    $roll       = mysqli_real_escape_string($conn, strip_tags($_POST['roll_no']));
    $email      = mysqli_real_escape_string($conn, strip_tags($_POST['email']));
    $class      = mysqli_real_escape_string($conn, strip_tags($_POST['class_name']));
    $raw_password = $_POST['password'];

    // 2. Backend Validation Verification Mapping
    $errors = "";

    if (!preg_match("/^[a-zA-Z\s]{3,50}$/", $name)) {
        $errors = "Full Name must be 3-50 letters only.";
    }
    // CHANGED: Matches exact database schema format pattern (e.g., STU-001, STU-123) instead of plain numeric check
    elseif (!preg_match("/^STU-\d{3,}$/i", $student_id)) {
        $errors = "Invalid Student ID format! Please use the correct pattern structure (e.g., STU-005).";
    }
    elseif (!is_numeric($roll)) {
        $errors = "Roll Number must be numeric.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors = "Invalid email format.";
    }
    // Ensures submitted class matches our strict array framework
    elseif (!in_array($class, $standard_college_classes)) {
        $errors = "Selected class parameter context is invalid or unauthorized.";
    }
    elseif (strlen($raw_password) < 8) {
        $errors = "Password must be at least 8 characters long.";
    }

    if (!empty($errors)) {
        $_SESSION['error'] = $errors;
        header("Location: student_signup.php");
        exit();
    }

    // 3. Prevent Duplication Checks (Variables realigned perfectly)
    $checkQuery = "SELECT email, roll_no, student_id FROM students 
                   WHERE email = '$email' OR roll_no = '$roll' OR student_id = '$student_id' LIMIT 1";
    $checkResult = mysqli_query($conn, $checkQuery);

    if(mysqli_num_rows($checkResult) > 0) {
        $row = mysqli_fetch_assoc($checkResult);
        if($row['email'] == $email) $_SESSION['error'] = "This Email is already registered.";
        elseif($row['roll_no'] == $roll) $_SESSION['error'] = "This Roll Number is already assigned.";
        elseif($row['student_id'] == $student_id) $_SESSION['error'] = "This Student ID is already in use.";
        
        header("Location: student_signup.php");
        exit();
    }

    // 4. Secure Encrypted Password Hashing
    $hashed_pass = password_hash($raw_password, PASSWORD_DEFAULT);

    // 5. Database Writing Procedure (Fixed variable assignment injection)
    $sql = "INSERT INTO students (student_id, full_name, roll_no, email, class_name, password) 
            VALUES ('$student_id', '$name', '$roll', '$email', '$class', '$hashed_pass')";

    if(mysqli_query($conn, $sql)){
        echo "<script>
                alert('Account Created Successfully! Please login.'); 
                window.location.href='../login.php?role=student'; 
              </script>";
    } else {
        $_SESSION['error'] = "Database Error: Please try again later.";
        header("Location: student_signup.php");
        exit();
    }

} else {
    header("Location: student_signup.php");
    exit();
}
?>