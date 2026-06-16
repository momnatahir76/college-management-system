<?php
session_start();
require_once '../includes/auth_check.php';

// Blocks access instantly if the active session is not an authenticated admin profile
verify_session_clearance('admins');
include '../db_connect.php';

// FIXED SECURITY CHECK: Clean matching for admin role variations
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] !== 'admins' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../login.php?role=admin");
    exit();
}

// --- LIVE COUNTS FROM DATABASE ---
$total_students = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM students"));
$total_teachers = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM teachers"));
$total_parents  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM parents"));

// FIXED: Check if notices table exists before query execution to prevent script crash
$total_notices = 0;
$check_notices_table = mysqli_query($conn, "SHOW TABLES LIKE 'notices'");
if (mysqli_num_rows($check_notices_table) > 0) {
    $notices_count_query = mysqli_query($conn, "SELECT id FROM notices");
    if ($notices_count_query) {
        $total_notices = mysqli_num_rows($notices_count_query);
    }
}

// --- LEAVE MANAGEMENT INTEGRATION METRICS ---
$pending_leaves_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM leave_requests WHERE status = 'Pending'");
$pending_leaves_row = mysqli_fetch_assoc($pending_leaves_res);
$total_pending_leaves = $pending_leaves_row['total'] ?? 0;

// --- DYNAMIC FILTER & SEARCH LOGIC ---
// Base query condition initialization
$where_clauses = [];

// 1. Text Search Processor
if (isset($_GET['search_term']) && !empty(trim($_GET['search_term']))) {
    $s = mysqli_real_escape_string($conn, trim($_GET['search_term']));
    $where_clauses[] = "(full_name LIKE '%$s%' OR roll_no LIKE '%$s%')";
}

// 2. Class Dropdown Filter Processor (Automatic Filter Trace)
if (isset($_GET['class_filter']) && !empty(trim($_GET['class_filter']))) {
    $c = mysqli_real_escape_string($conn, trim($_GET['class_filter']));
    $where_clauses[] = "class_name = '$c'";
}

// Compile query structure dynamically without breaking parameters
$search_query = "";
if (count($where_clauses) > 0) {
    $search_query = " WHERE " . implode(" AND ", $where_clauses);
}

// Standard tracking list array for dropdown sync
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Administration - Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    // Connects your new style layout file
    include '../includes/admin_theme.php'; 
    ?>
    <style>
        /* Modern Filter Bar Integration layout alignment */
        .filter-form-container {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .filter-select-menu {
            padding: 8px 14px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
            color: var(--text-main);
            background-color: #ffffff;
            outline: none;
            cursor: pointer;
            min-width: 200px;
        }
        .filter-select-menu:focus {
            border-color: var(--primary);
        }
    </style>
</head>
<body>

    <?php 
    // Connects your new navigation components
    include '../includes/admin_sidebar.php'; 
    include '../includes/admin_navbar.php'; 
    ?>

    <div class="main-content">
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; gap: 20px; flex-wrap: wrap;">
            <div style="border-left: 6px solid var(--primary); padding-left: 20px;">
                <h1 style="font-size: 28px; font-weight: 700; color: var(--text-main); margin: 0;">Master Administration</h1>
                <p style="color: var(--text-muted); margin-top: 4px;">Real-time data synchronization active.</p>
            </div>
            
            <form method="GET" class="filter-form-container">
                <select name="class_filter" class="filter-select-menu" onchange="this.form.submit()">
                    <option value="">-- All Classes / Departments --</option>
                    <?php
                    foreach ($standard_college_classes as $class_opt) {
                        $selected = (isset($_GET['class_filter']) && $_GET['class_filter'] === $class_opt) ? 'selected' : '';
                        echo "<option value='" . htmlspecialchars($class_opt) . "' $selected>" . htmlspecialchars($class_opt) . "</option>";
                    }
                    ?>
                </select>

                <div class="search-box" style="margin: 0; display: flex; gap: 8px;">
                    <input type="text" name="search_term" placeholder="Find Student..." value="<?php echo isset($_GET['search_term']) ? htmlspecialchars($_GET['search_term']) : ''; ?>" style="margin: 0;">
                    <button type="submit" class="btn-search">Filter</button>
                </div>
                
                <?php if(isset($_GET['class_filter']) || isset($_GET['search_term'])): ?>
                    <a href="dashboard.php" style="color: var(--text-muted); text-decoration: none; font-size: 13px; font-weight: 500;"><i class="fa-solid fa-rotate-left"></i> Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="metric-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 32px;">
            <a href="manage_students.php" style="text-decoration: none;">
                <div class="metric-card">
                    <div class="metric-info">
                        <h3>Total Students</h3>
                        <p><?php echo $total_students; ?></p>
                    </div>
                    <div class="metric-icon icon-students"><i class="fa-solid fa-user-graduate"></i></div>
                </div>
            </a>

            <a href="manage_teachers.php" style="text-decoration: none;">
                <div class="metric-card">
                    <div class="metric-info">
                        <h3>Total Teachers</h3>
                        <p><?php echo $total_teachers; ?></p>
                    </div>
                    <div class="metric-icon icon-teachers"><i class="fa-solid fa-chalkboard-teacher"></i></div>
                </div>
            </a>

            <a href="manage_parents.php" style="text-decoration: none;">
                <div class="metric-card">
                    <div class="metric-info">
                        <h3>Total Parents</h3>
                        <p><?php echo $total_parents; ?></p>
                    </div>
                    <div class="metric-icon icon-notices" style="background: #f0fdf4; color: #16a34a;"><i class="fa-solid fa-users"></i></div>
                </div>
            </a>

            <a href="manage_leaves.php" style="text-decoration: none;">
                <div class="metric-card" style="<?php echo ($total_pending_leaves > 0) ? 'border-color: #f59e0b; background: #fffbeb;' : ''; ?>">
                    <div class="metric-info">
                        <h3>Pending Leaves</h3>
                        <p style="<?php echo ($total_pending_leaves > 0) ? 'color: #b45309;' : ''; ?>"><?php echo $total_pending_leaves; ?></p>
                    </div>
                    <div class="metric-icon icon-leaves"><i class="fa-solid fa-envelope-open-text"></i></div>
                </div>
            </a>

            <a href="post_notice.php" style="text-decoration: none;">
                <div class="metric-card">
                    <div class="metric-info">
                        <h3>Total Notices</h3>
                        <p><?php echo $total_notices; ?></p>
                    </div>
                    <div class="metric-icon icon-notices"><i class="fa-solid fa-bullhorn"></i></div>
                </div>
            </a>
        </div>

        <div class="dashboard-split" style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px; align-items: start;">
            
            <div class="panel-card">
                <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 style="color: var(--text-main); margin: 0; font-size: 16px; font-weight: 600;">
                        <i class="fa-solid fa-clipboard-user" style="color: var(--primary); margin-right: 8px;"></i> Registration Activity
                    </h3>
                    <a href="manage_students.php" class="btn-view-all">Manage Students</a>
                </div>
                
                <div style="overflow-x: auto;">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Roll No</th>
                                <th>Class</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Fetch filtered records interactively
                            $res = mysqli_query($conn, "SELECT * FROM students $search_query ORDER BY id DESC LIMIT 5");
                            if($res && mysqli_num_rows($res) > 0) {
                                while($row = mysqli_fetch_assoc($res)){
                                    ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($row['full_name']); ?></strong></td>
                                        <td><span style="background: #f1f5f9; padding: 4px 8px; border-radius: 6px; font-size: 13px; font-weight: 600; color: #334155;">#<?php echo htmlspecialchars($row['roll_no']); ?></span></td>
                                        <td><span style="color: var(--text-muted); font-weight: 500;"><?php echo htmlspecialchars($row['class_name']); ?></span></td>
                                        <td>
                                            <a href="edit_student.php?id=<?php echo $row['id']; ?>" style="color: var(--primary); text-decoration: none; font-weight: 600;">
                                                <i class="fa-solid fa-pen-to-square"></i> Edit
                                            </a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 24px; font-style: italic;">No student records found matching parameters.</td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="panel-card">
                <div class="panel-header" style="border-bottom: 1px solid #f1f5f9; padding-bottom: 12px; margin-bottom: 20px;">
                    <h3 style="color: var(--text-main); margin: 0; font-size: 16px; font-weight: 600;">
                        <i class="fa-solid fa-bullhorn" style="color: #9333ea; margin-right: 8px;"></i> Notice Board
                    </h3>
                </div>
                
                <div style="max-height: 320px; overflow-y: auto; padding-right: 4px;">
                    <?php 
                    if (mysqli_num_rows($check_notices_table) > 0) {
                        $notices = mysqli_query($conn, "SELECT * FROM notices ORDER BY id DESC LIMIT 3");
                        if($notices && mysqli_num_rows($notices) > 0) {
                            while($n = mysqli_fetch_assoc($notices)){
                                $notice_content = $n['message'] ?? $n['description'] ?? '';
                                ?>
                                <div class="notice-item" style="border-bottom: 1px solid #f8fafc; padding-bottom: 12px; margin-bottom: 12px;">
                                    <h4 style="margin: 0 0 4px 0; font-size: 14px; color: var(--text-main);"><?php echo htmlspecialchars($n['title']); ?></h4>
                                    <p style="margin: 0; font-size: 13px; color: var(--text-muted);">
                                        <?php echo htmlspecialchars(substr($notice_content, 0, 80)); ?>...
                                    </p>
                                </div>
                                <?php
                            }
                        } else {
                            echo '<div style="text-align: center; color: var(--text-muted); padding: 16px; font-style: italic;">No active board notices found.</div>';
                        }
                    } else {
                        echo '<div style="text-align: center; color: var(--text-muted); padding: 16px; font-style: italic;">Notice layout offline (Table missing in database).</div>';
                    }
                    ?>
                </div>
                
                <a href="post_notice.php" class="btn-view-all" style="display: block; text-align: center; margin-top: 16px; background: #faf5ff; color: #9333ea; text-decoration: none; padding: 10px; border-radius: 6px; font-weight: 600;">
                    <i class="fa-solid fa-plus-circle"></i> Post New Notice
                </a>
            </div>

        </div> 
    </div> 
</body>
</html>