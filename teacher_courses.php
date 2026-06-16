<?php
session_start();
include "../db_connect.php"; // Database connection

// Security Check: Safe multi-role mapping fallback validation setup
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['students', 'teachers'])) {
    header("Location: ../login.php");
    exit();
}

include '../includes/header.php'; 

$user_id = $_SESSION['user_id']; 
$my_class_display = "Assigned Course Channels";
$has_courses = false;

// 1. DYNAMIC ROUTING LAYER BASED ON USER ROLE MATRIX
if ($_SESSION['user_role'] === 'students') {
    // Student logic: matching dynamic profiles securely
    $student_query = "SELECT s.class_id, c.class_name, c.class_section 
                      FROM students s
                      JOIN classes c ON s.class_id = c.class_id
                      WHERE s.user_id = '$user_id' LIMIT 1";
                      
    $student_res = mysqli_query($conn, $student_query);
    if ($student_res && mysqli_num_rows($student_res) > 0) {
        $student_data = mysqli_fetch_assoc($student_res);
        $my_class_id = $student_data['class_id'];
        $my_class_display = $student_data['class_name'] . " (" . $student_data['class_section'] . ")";
        
        // Fixed Query: Fetch records from structural teacher_subjects mapping using verified names
        $course_query = "SELECT ts.subject_name, t.full_name as teacher_name, t.department
                         FROM teacher_subjects ts
                         JOIN teachers t ON ts.teacher_id = t.id
                         WHERE ts.class_id = '$my_class_id'
                         ORDER BY ts.subject_name ASC";
        $course_result = mysqli_query($conn, $course_query);
        $has_courses = ($course_result && mysqli_num_rows($course_result) > 0);
    }
} else if ($_SESSION['user_role'] === 'teachers') {
    // FIXED LINE 44 BUG: Fetching directly using 'id' or 'email' matching the active session context
    // Since teachers table doesn't have user_id, we fetch via session id matching primary id or email
    $teacher_query = "SELECT id, full_name, department FROM teachers WHERE id = '$user_id' OR email = '" . mysqli_real_escape_string($conn, $_SESSION['user_email'] ?? '') . "' LIMIT 1";
    $teacher_res = mysqli_query($conn, $teacher_query);
    
    if ($teacher_res && mysqli_num_rows($teacher_res) > 0) {
        $teacher_data = mysqli_fetch_assoc($teacher_res);
        $real_teacher_id = $teacher_data['id'];
        $my_class_display = "Faculty Roster - " . $teacher_data['full_name'];
        
        $course_query = "SELECT ts.subject_name, ts.class_name as class_display_text, t.department, t.full_name as teacher_name
                         FROM teacher_subjects ts
                         JOIN teachers t ON ts.teacher_id = t.id
                         WHERE ts.teacher_id = '$real_teacher_id'
                         ORDER BY ts.subject_name ASC";
        $course_result = mysqli_query($conn, $course_query);
        $has_courses = ($course_result && mysqli_num_rows($course_result) > 0);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class List Matrix | Portal Control</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    if ($_SESSION['user_role'] == 'teachers' && file_exists('../includes/teacher_theme.php')) {
        include '../includes/teacher_theme.php'; 
    } elseif (file_exists('../includes/student_theme.php')) {
        include '../includes/student_theme.php'; 
    }
    ?>
    
    <style>
        .page-intro-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-left: 4px solid var(--primary-brand, #2563eb);
            padding-left: 16px;
        }
        .page-intro-header h1 { margin: 0; font-size: 24px; font-weight: 700; color: var(--text-main, #0f172a); }
        .page-intro-header p { margin: 4px 0 0 0; font-size: 14px; color: var(--text-muted, #64748b); }

        .class-badge {
            background: var(--primary-brand, #2563eb);
            color: #ffffff;
            padding: 4px 12px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 13px;
        }

        .courses-grid-matrix {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 24px;
        }

        .premium-course-card {
            background: var(--surface-card, #ffffff);
            border: 1px solid var(--border-color, #e2e8f0);
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        .course-card-top { display: flex; align-items: center; gap: 16px; margin-bottom: 20px; }
        .icon-avatar-shape {
            width: 48px; height: 48px; border-radius: 12px; background: #f1f5f9;
            display: flex; align-items: center; justify-content: center; font-size: 20px; color: #2563eb;
        }

        .course-title-text { margin: 0; font-size: 18px; font-weight: 700; color: #0f172a; }
        .card-divider-line { border: 0; height: 1px; background: #f1f5f9; margin: 0 0 20px 0; }
        .instructor-meta-wrapper { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
        .instructor-name-label { margin: 0; font-size: 14px; font-weight: 600; color: #0f172a; }

        .btn-navigation-back {
            background: #ffffff; color: #0f172a; border: 1px solid #e2e8f0;
            padding: 10px 20px; border-radius: 8px; font-weight: 600; text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px;
        }

        .empty-state-card {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px;
            padding: 60px 20px; text-align: center;
        }
    </style>
</head>
<body>

    <?php 
    if ($_SESSION['user_role'] == 'teachers') {
        if (file_exists('../includes/teacher_sidebar.php')) include '../includes/teacher_sidebar.php'; 
        if (file_exists('../includes/teacher_navbar.php')) include '../includes/teacher_navbar.php'; 
    } else {
        if (file_exists('../includes/student_sidebar.php')) include '../includes/student_sidebar.php'; 
        if (file_exists('../includes/student_navbar.php')) include '../includes/student_navbar.php'; 
    }
    ?>

    <div class="main-workspace-wrapper" style="padding: 20px; margin-left: 260px;">
        
        <div class="page-intro-header">
            <div>
                <h1>Academic Course Allocation</h1>
                <p>Scope Area: <span class="class-badge"><?php echo htmlspecialchars($my_class_display); ?></span></p>
            </div>
            <div>
                <a href="<?php echo ($_SESSION['user_role'] == 'teachers') ? 'teacher_dashboard.php' : 'student_dashboard.php'; ?>" class="btn-navigation-back">
                    <i class="fa-solid fa-arrow-left-long"></i> Return Home
                </a>
            </div>
        </div>

        <?php if ($has_courses): ?>
            <div class="courses-grid-matrix">
                <?php while($row = mysqli_fetch_assoc($course_result)): ?>
                    <div class="premium-course-card">
                        <div>
                            <div class="course-card-top">
                                <div class="icon-avatar-shape"><i class="fa-solid fa-book-bookmark"></i></div>
                                <h5 class="course-title-text"><?php echo htmlspecialchars($row['subject_name']); ?></h5>
                            </div>
                            <hr class="card-divider-line">
                            <div class="instructor-meta-wrapper">
                                <div class="instructor-name-label">
                                    <span style="display: block; font-size: 11px; text-transform: uppercase; color: #64748b;">Context Group</span>
                                    <strong><?php echo htmlspecialchars($row['class_display_text'] ?? $my_class_display); ?></strong>
                                </div>
                            </div>
                        </div>
                        <div style="margin-top: 8px;">
                            <span style="font-size: 13px; color: #64748b;">
                                <i class="fa-solid fa-user-tie"></i> Staff Account: <?php echo htmlspecialchars($row['teacher_name']); ?>
                            </span>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state-card">
                <div style="font-size: 48px; color: #cbd5e1; margin-bottom: 16px;"><i class="fa-solid fa-folder-open"></i></div>
                <h4 style="font-weight: 700; margin-bottom: 8px;">No Direct Core Alignments Found</h4>
                <p style="color: #64748b; max-width: 500px; margin: 0 auto;">No subjects or active rosters correspond directly to your authentication layer profile settings inside this entity context matrix index.</p>
            </div>
        <?php endif; ?>

    </div>

<?php if (file_exists('../includes/footer.php')) include '../includes/footer.php'; ?>
</body>
</html>