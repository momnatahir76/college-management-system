<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../db_connect.php'; 

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['admin_submit'])){
    
    // 1. Sanitize Inputs (Protects database structures completely)
    $a_id  = mysqli_real_escape_string($conn, strip_tags($_POST['admin_id'])); 
    $name  = mysqli_real_escape_string($conn, strip_tags($_POST['full_name']));
    $email = mysqli_real_escape_string($conn, strip_tags($_POST['email']));
    $raw_password = $_POST['password'];

    // 2. Backend Integrity Logic Processing
    $errors = "";

    if (!preg_match("/^[a-zA-Z\s]{3,50}$/", $name)) {
        $errors = "Full Name must be 3-50 letters only.";
    }
    elseif (!is_numeric($a_id)) {
        $errors = "Admin ID must be numeric numbers only.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors = "Please provide a valid official email address.";
    }
    elseif (strlen($raw_password) < 8) {
        $errors = "Password must be at least 8 characters long.";
    }

    if (!empty($errors)) {
        $_SESSION['error'] = $errors;
        header("Location: admin_signup.php");
        exit();
    }

    // 3. Collision and Duplicate Detection 
    $checkQuery = "SELECT admin_id, email FROM admins WHERE admin_id = '$a_id' OR email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $checkQuery);

    if(mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if($row['admin_id'] == $a_id) {
            $_SESSION['error'] = "Admin ID ($a_id) is already registered.";
        } else {
            $_SESSION['error'] = "This email address is already in use by another admin.";
        }
        header("Location: admin_signup.php");
        exit();
    }

    // 4. Secure Encrypted Password Hashing
    $hashed_pass = password_hash($raw_password, PASSWORD_DEFAULT);

    // 5. Database Writing Procedure
    $sql = "INSERT INTO admins (admin_id, full_name, email, password) 
            VALUES ('$a_id', '$name', '$email', '$hashed_pass')";

    if(mysqli_query($conn, $sql)){
        echo "<script>
                alert('Admin Registered Successfully! Please login.'); 
                window.location.href='../login.php?role=admin'; 
              </script>";
        exit(); 
    } else {
        $_SESSION['error'] = "Database Error: " . mysqli_error($conn);
        header("Location: admin_signup.php");
        exit();
    }
} else {
    header("Location: admin_signup.php");
    exit();
}
?>