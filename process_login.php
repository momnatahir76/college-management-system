<?php
// process_login.php - PROPERLY FIXED VERSION
if (session_status() === PHP_SESSION_NONE) {
    if (!headers_sent()) {
        session_set_cookie_params([
            'path' => '/',
            'samesite' => 'Lax'
        ]);
    }
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db_connect.php'; 

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['login_btn'])) {
    
    // 1. Fetch, Filter, and Validate Selection Form Variables
    $email = trim(strip_tags($_POST['email']));
    $password = $_POST['password'];
    $submitted_role = isset($_POST['role']) ? trim($_POST['role']) : ''; 

    // AUTOMATIC FIX: Normalizing singular inputs to match database plural table names
    $role_normalization_map = [
        'admin'    => 'admins',
        'teacher'  => 'teachers',
        'student'  => 'students',
        'parent'   => 'parents',
        'admins'   => 'admins',
        'teachers' => 'teachers',
        'students' => 'students',
        'parents'  => 'parents'
    ];

    // Verify if the submitted role exists in our allowed list
    if (!array_key_exists($submitted_role, $role_normalization_map)) {
        $_SESSION['error'] = "Invalid verification path selected.";
        header("Location: login.php");
        exit();
    }

    // Assign the correct plural table name
    $role = $role_normalization_map[$submitted_role];

    // Reverses table strings back to URL parameters for error redirection matching
    $param_map = [
        'admins'   => 'admin',
        'teachers' => 'teacher',
        'students' => 'student',
        'parents'  => 'parent'
    ];
    $url_param = $param_map[$role];

    // Dashboard path targets configuration map
    $dashboards = [
        'admins'   => 'admin_dashboard.php',
        'teachers' => 'teacher_dashboard.php',
        'students' => 'student_dashboard.php',
        'parents'  => 'parent_dashboard.php',
    ];

    // 2. Execute SQL Injection Proof Prepared Statements Query
    $query = "SELECT * FROM `$role` WHERE `email` = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            
            // 3. Evaluate Passwords Safely
            if (password_verify($password, $user['password']) || $password === $user['password']) {
                
                // AUTOMATIC ID DETECTOR: Checks for 'id', 'admin_id', 'teacher_id', etc.
                $detected_id = null;
                if (isset($user['id'])) {
                    $detected_id = $user['id'];
                } elseif (isset($user['admin_id'])) {
                    $detected_id = $user['admin_id'];
                } elseif (isset($user['ID'])) {
                    $detected_id = $user['ID'];
                } else {
                    // Fallback to the first column value if specific keys aren't found
                    $detected_id = current($user); 
                }

                // Common Session Values Setup
                $_SESSION['user_id']    = $detected_id; 
                $_SESSION['user_name']  = isset($user['full_name']) ? $user['full_name'] : 'User';
                $_SESSION['user_email'] = $user['email'];

                // Specific Role Assignment Framework
                if ($role === 'admins') {
                    $_SESSION['user_role'] = 'admins';
                    $_SESSION['role']      = 'admin';
                } elseif ($role === 'students') {
                    $_SESSION['roll_no']   = isset($user['roll_no']) ? $user['roll_no'] : $detected_id;
                    $_SESSION['user_role'] = 'students';
                    $_SESSION['role']      = 'student';
                } elseif ($role === 'teachers') {
                    $_SESSION['teacher_code'] = $detected_id;
                    $_SESSION['user_role']   = 'teachers';
                    $_SESSION['role']        = 'teacher';
                } elseif ($role === 'parents') {
                    $_SESSION['user_role'] = 'parents';
                    $_SESSION['role']      = 'parent';
                }

                mysqli_stmt_close($stmt);
                
                // 5. Dynamic Routing Forward Execution to Dashboards Folder
                header("Location: dashboards/" . $dashboards[$role]);
                exit();
                
            } else {
                $_SESSION['error'] = "Invalid credential validation key parameters. Please try again.";
                header("Location: login.php?role=" . $url_param);
                exit();
            }
        } else {
            $_SESSION['error'] = "No institutional account detected matching that verified address framework.";
            header("Location: login.php?role=" . $url_param);
            exit();
        }
    } else {
        $_SESSION['error'] = "Internal Security Engine Connection failure: " . mysqli_error($conn);
        header("Location: login.php?role=" . $url_param);
        exit();
    }
} else {
    header("Location: login.php");
    exit();   
}
?>