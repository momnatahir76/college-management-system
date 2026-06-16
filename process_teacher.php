<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../db_connect.php'; 

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['teacher_submit'])){
    
    // 1. Sanitize Inputs
    $name  = mysqli_real_escape_string($conn, strip_tags($_POST['full_name']));
    $dept  = mysqli_real_escape_string($conn, strip_tags($_POST['department']));
    $qual  = mysqli_real_escape_string($conn, strip_tags($_POST['qualification']));
    $email = mysqli_real_escape_string($conn, strip_tags($_POST['email']));
    $raw_password = $_POST['password'];

    // 2. Safe Sequential ID Generation (Independent of Auto-Increment gaps)
    // Table se check karte hain ke total kitne records dakhil ho chuke hain ya aakhri sequential counter kya hona chahiye
    $count_query = "SELECT COUNT(id) AS total_rows FROM teachers";
    $count_result = mysqli_query($conn, $count_query);
    $count_row = mysqli_fetch_assoc($count_result);
    $next_num = ($count_row['total_rows'] ?? 0) + 1;
    
    // Formatting build (TCH-001, TCH-002, TCH-003...) bina kisi gap ke chalega
    $t_id = "TCH-" . str_pad($next_num, 3, "0", STR_PAD_LEFT);

    // 3. Backend Validation Assertions
    $errors = "";

    if (!preg_match("/^[a-zA-Z\s\.]{3,50}$/", $name)) {
        $errors = "Full Name must be 3-50 letters only.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors = "Please provide a valid college email address.";
    }
    elseif (strlen($raw_password) < 8) {
        $errors = "Password must be at least 8 characters long.";
    }
    elseif (empty($dept) || empty($qual)) {
        $errors = "All structural dropdown selections are required.";
    }

    if (!empty($errors)) {
        $_SESSION['error'] = $errors;
        header("Location: teacher_signup.php");
        exit();
    }

    // 4. Unique Integrity Collision Check
    $checkQuery = "SELECT email FROM teachers WHERE email = '$email' LIMIT 1";
    $checkResult = mysqli_query($conn, $checkQuery);

    if(mysqli_num_rows($checkResult) > 0) {
        $_SESSION['error'] = "This Email is already registered as a teacher.";
        header("Location: teacher_signup.php");
        exit();
    }

    // 5. Secure Hashed Encryption Process
    $hashed_pass = password_hash($raw_password, PASSWORD_DEFAULT);

    // 6. Database Writing Execution
    $sql = "INSERT INTO teachers (teacher_id, full_name, email, department, qualification, password) 
            VALUES ('$t_id', '$name', '$email', '$dept', '$qual', '$hashed_pass')";

    if(mysqli_query($conn, $sql)){
        echo "<script>
                alert('Teacher Account Registered Successfully! Your Allocated ID is: $t_id'); 
                window.location.href='../login.php?role=teacher'; 
              </script>";
    } else {
        $_SESSION['error'] = "Database Tracking Error: " . mysqli_error($conn);
        header("Location: teacher_signup.php");
        exit();
    }

} else {
    header("Location: teacher_signup.php");
    exit();
}
?>