<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../db_connect.php'; 

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['parent_submit'])){
    
    // 1. Sanitize Inputs Safely
    $full_name    = mysqli_real_escape_string($conn, strip_tags($_POST['full_name']));
    $student_roll = mysqli_real_escape_string($conn, strip_tags($_POST['student_roll_no']));
    $email        = mysqli_real_escape_string($conn, strip_tags($_POST['email']));
    $phone        = mysqli_real_escape_string($conn, strip_tags($_POST['phone']));
    $raw_password = $_POST['password'];

    // 2. Backend Security Assertions
    $errors = "";

    if (!preg_match("/^[a-zA-Z\s]{3,50}$/", $full_name)) {
        $errors = "Parent Name must be 3-50 letters only.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors = "Please enter a valid email address.";
    }
    elseif (!preg_match("/^[0-9]{10,15}$/", $phone)) {
        $errors = "Phone number must be between 10 to 15 digits.";
    }
    elseif (strlen($raw_password) < 8) {
        $errors = "Password must be at least 8 characters long.";
    }

    if (!empty($errors)) {
        $_SESSION['error'] = $errors;
        header("Location: parent_signup.php");
        exit();
    }

    // 3. Dependent System Record Verification Gate (Student Verification)
    $checkStudent = mysqli_query($conn, "SELECT roll_no FROM students WHERE roll_no = '$student_roll'");
    if(mysqli_num_rows($checkStudent) == 0) {
        $_SESSION['error'] = "Student Roll Number ($student_roll) does not exist in our system records.";
        header("Location: parent_signup.php");
        exit();
    }

    // 4. Email Duplication Collision Check
    $checkEmail = mysqli_query($conn, "SELECT email FROM parents WHERE email = '$email' LIMIT 1");
    if(mysqli_num_rows($checkEmail) > 0){
        $_SESSION['error'] = "This Email is already registered to a parent account.";
        header("Location: parent_signup.php");
        exit();
    }

    // 5. Secure Key Hashing Processes
    $hashed_pass = password_hash($raw_password, PASSWORD_DEFAULT);

    // 6. SQL Entry Injection Write Block
    $sql = "INSERT INTO parents (full_name, student_roll_no, email, phone, password) 
            VALUES ('$full_name', '$student_roll', '$email', '$phone', '$hashed_pass')";

    if(mysqli_query($conn, $sql)){
        echo "<script>
                alert('Parent Registration Successful! Welcome to the portal.');
                window.location.href = '../login.php?role=parent'; 
              </script>";
        exit();
    } else {
        $_SESSION['error'] = "Database Verification Failure: " . mysqli_error($conn);
        header("Location: parent_signup.php");
        exit();
    }
}

// Global active-session intercept check
if(isset($_SESSION['user_id']) && $_SESSION['user_role'] == 'parents'){
    header("Location: ../dashboards/parent_dashboard.php");
    exit();
} else {
    header("Location: parent_signup.php");
    exit();
}
?>