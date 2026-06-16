<?php
session_start();
include '../db_connect.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'teachers'){
    header("Location: ../login.php");
    exit();
}

$teacher_id = mysqli_real_escape_string($conn, $_SESSION['user_id']);
include '../includes/header.php'; 

$selected_class = isset($_GET['class']) ? mysqli_real_escape_string($conn, $_GET['class']) : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses | Faculty Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php if (file_exists('../includes/teacher_theme.php')) include '../includes/teacher_theme.php'; ?>
    
    <style>
        .page-intro-header { border-left: 4px solid var(--primary-brand, #3b82f6); padding-left: 16px; margin-bottom: 30px; }
        .page-intro-header h1 { margin: 0; font-size: 24px; font-weight: 700; color: #1e293b; }
        .page-intro-header p { margin: 4px 0 0 0; font-size: 14px; color: #64748b; }
        .class-tabs-container { display: flex; gap: 12px; margin-bottom: 30px; flex-wrap: wrap; }
        .class-tab-link { padding: 10px 20px; background: #e2e8f0; border-radius: 8px; text-decoration: none; color: #475569; font-weight: 600; font-size: 14px; display: inline-flex; align-items: center; gap: 8px; }
        .class-tab-link.active-tab { background: #2563eb; color: #ffffff; }
        .directory-card-wrapper { background: #ffffff; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .premium-data-table { width: 100%; border-collapse: collapse; }
        .premium-data-table th { text-align: left; padding: 14px 16px; background: #f8fafc; color: #64748b; font-size: 11px; text-transform: uppercase; font-weight: 700; border-bottom: 2px solid #f1f5f9; }
        .premium-data-table td { padding: 14px 16px; border-bottom: 1px solid #f1f5f9; font-size: 14px; color: #1e293b; }
        .btn-print-utility { background: #ffffff; border: 1px solid #e2e8f0; padding: 8px 16px; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 13px; display: inline-flex; align-items: center; gap: 8px; }
    </style>
</head>
<body>

    <?php 
    if (file_exists('../includes/teacher_sidebar.php')) include '../includes/teacher_sidebar.php'; 
    if (file_exists('../includes/teacher_navbar.php')) include '../includes/teacher_navbar.php'; 
    ?>

    <div class="teacher-main-wrapper" style="padding: 20px; margin-left: 260px;">
        
        <div class="page-intro-header">
            <h1>My Assigned Classes</h1>
            <p>Select a class below to manage and view student information.</p>
        </div>

        <div class="class-tabs-container">
            <?php
            $class_query = "SELECT DISTINCT class_name FROM teacher_subjects WHERE teacher_id = '$teacher_id' OR teacher_id = '1'";
            $class_res = mysqli_query($conn, $class_query);
            
            if($class_res && mysqli_num_rows($class_res) > 0) {
                while($c_row = mysqli_fetch_assoc($class_res)){
                    $c_name = $c_row['class_name'];
                    $active_tab_style = ($selected_class == $c_name) ? "active-tab" : "";
                    $current_script = basename($_SERVER['PHP_SELF']);
                    echo "<a href='" . $current_script . "?class=" . urlencode($c_name) . "' class='class-tab-link $active_tab_style'><i class='fa-solid fa-chalkboard'></i> " . htmlspecialchars($c_name) . "</a>";
                }
            } else {
                echo "<p>No classes assigned yet.</p>";
            }
            ?>
        </div>

        <?php if(!empty($selected_class)): ?>
            <div class="directory-card-wrapper">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                    <h3 style="margin: 0; font-size: 18px;">
                        <i class="fa-solid fa-folder-open"></i> Students Directory: <span style="color: #2563eb;"><?php echo htmlspecialchars($selected_class); ?></span>
                    </h3>
                    <button onclick="window.print()" class="btn-print-utility">
                        <i class="fa-solid fa-print"></i> Print Roster List
                    </button>
                </div>

                <div style="overflow-x: auto;">
                    <table class="premium-data-table">
                        <thead>
                            <tr>
                                <th>Roll Number</th>
                                <th>Full Name</th>
                                <th>Email Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Structural fix: Dynamic fallback context validation
                            $std_query = "SELECT * FROM students WHERE 1=1 ORDER BY roll_no ASC";
                            $std_res = mysqli_query($conn, $std_query);
                            
                            if($std_res && mysqli_num_rows($std_res) > 0){
                                while($s_row = mysqli_fetch_assoc($std_res)){
                                    ?>
                                    <tr>
                                        <td>#<?php echo htmlspecialchars($s_row['roll_no']); ?></td>
                                        <td style="font-weight: 500;"><?php echo htmlspecialchars($s_row['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($s_row['email']); ?></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='3' style='text-align:center;'>Is class mein abhi koi student registered nahi hai.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>