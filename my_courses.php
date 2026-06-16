<?php
session_start();
include "../db_connect.php"; // Database connection

// Security: Ensure only logged-in students access this
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'students') {
    header("Location: ../login.php");
    exit();
}

include '../includes/header.php'; 

$student_id = $_SESSION['user_id'];

// 1. Fetch student's assigned class name
$student_query = "SELECT class_name FROM students WHERE id = '$student_id' OR student_id = '$student_id' OR roll_no = '$student_id' LIMIT 1";
$student_res = mysqli_query($conn, $student_query);

if (!$student_res) {
    die("Database Query Error: " . mysqli_error($conn));
}

$student_data = mysqli_fetch_assoc($student_res);

if (!$student_data) {
    die("Student record not found inside the tracking index. Logged ID: " . htmlspecialchars($student_id));
}

$my_class = $student_data['class_name'];
$escaped_class = mysqli_real_escape_string($conn, $my_class);

// Direct logic fallback for 1st(ICS) vs 1st Year (ICS) discrepancy 
$alternate_class = "";
if (strpos($my_class, '1st(ICS)') !== false) {
    $alternate_class = "1st Year (ICS)";
} elseif (strpos($my_class, '1st Year (ICS)') !== false) {
    $alternate_class = "1st(ICS)";
}
$escaped_alternate = mysqli_real_escape_string($conn, $alternate_class);

// 2. STABLE QUERY: Direct fallback evaluation for dynamic class strings
$course_query = "SELECT ts.subject_name, 
                        COALESCE(t.full_name, 'Assigned Teacher') as teacher_name, 
                        COALESCE(t.email, '') as teacher_email, 
                        t.department
                 FROM teacher_subjects ts
                 LEFT JOIN teachers t ON ts.teacher_id = t.id
                 WHERE ts.class_name = '$escaped_class'";

if (!empty($alternate_class)) {
    $course_query .= " OR ts.class_name = '$escaped_alternate'";
}

$course_query .= " ORDER BY ts.subject_name ASC";

$course_result = mysqli_query($conn, $course_query);

if (!$course_result) {
    die("Course Query Error: " . mysqli_error($conn));
}

// Check if any mapped data layers exist
$has_courses = ($course_result && mysqli_num_rows($course_result) > 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses | Student Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    if (file_exists('../includes/student_theme.php')) {
        include '../includes/student_theme.php'; 
    }
    ?>
    
    <style>
        /* PAGE SUB-HEADER METRIC BAR */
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
            letter-spacing: 0.5px;
        }

        /* GRID INTERFACE CONTROLS */
        .courses-grid-matrix {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 24px;
        }

        /* PREMIUM PLATFORM COURSE CARDS */
        .premium-course-card {
            background: var(--surface-card, #ffffff);
            border: 1px solid var(--border-color, #e2e8f0);
            border-radius: var(--card-radius, 12px);
            padding: 24px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        .premium-course-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--primary-brand, #2563eb);
            opacity: 0;
            transition: opacity 0.2s ease;
        }
        .premium-course-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.08);
            border-color: #cbd5e1;
        }
        .premium-course-card:hover::before {
            opacity: 1;
        }

        .course-card-top {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
        }
        
        .icon-avatar-shape {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: var(--primary-brand, #2563eb);
            flex-shrink: 0;
        }

        .course-title-text {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
            color: var(--text-main, #0f172a);
            text-transform: capitalize;
        }

        .card-divider-line {
            border: 0;
            height: 1px;
            background: #f1f5f9;
            margin: 0 0 20px 0;
        }

        /* INSTRUCTOR INFORMATION SUB-BLOCK */
        .instructor-meta-wrapper {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }
        
        .instructor-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #eff6ff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-brand, #2563eb);
            font-size: 16px;
            border: 1px solid #dbeafe;
        }

        .instructor-name-label {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main, #0f172a);
        }
        
        .department-badge-pill {
            display: inline-block;
            background: #f8fafc;
            color: var(--text-muted, #64748b);
            border: 1px solid var(--border-color, #e2e8f0);
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-navigation-back {
            background: #ffffff;
            color: var(--text-main, #0f172a);
            border: 1px solid var(--border-color, #e2e8f0);
            padding: 10px 20px;
            border-radius: var(--input-radius, 8px);
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-navigation-back:hover {
            background: #f8fafc;
            color: var(--primary-brand, #2563eb);
            border-color: #cbd5e1;
        }

        .empty-state-card {
            background: var(--surface-card, #ffffff);
            border: 1px solid var(--border-color, #e2e8f0);
            border-radius: var(--card-radius, 12px);
            padding: 60px 20px;
            text-align: center;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }

        @media (max-width: 768px) {
            .page-intro-header { flex-direction: column; align-items: flex-start; gap: 16px; }
            .btn-navigation-back { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>

    <?php 
    if (file_exists('../includes/student_sidebar.php')) include '../includes/student_sidebar.php'; 
    if (file_exists('../includes/student_navbar.php')) include '../includes/student_navbar.php'; 
    ?>

    <div class="student-main-wrapper" style="padding: 20px; margin-left: 260px;">
        
        <div class="page-intro-header">
            <div>
                <h1>My Registered Courses</h1>
                <p>Class Allocation: <span class="class-badge"><?php echo htmlspecialchars($my_class); ?></span></p>
            </div>
            <div>
                <a href="student_dashboard.php" class="btn-navigation-back">
                    <i class="fa-solid fa-arrow-left-long"></i> Back to Dashboard
                </a>
            </div>
        </div>

        <?php if ($has_courses): ?>
            <div class="courses-grid-matrix">
                <?php while($row = mysqli_fetch_assoc($course_result)): ?>
                    <div class="premium-course-card">
                        <div>
                            <div class="course-card-top">
                                <div class="icon-avatar-shape">
                                    <i class="fa-solid fa-book-bookmark"></i>
                                </div>
                                <h5 class="course-title-text">
                                    <?php echo htmlspecialchars($row['subject_name']); ?>
                                </h5>
                            </div>
                            
                            <hr class="card-divider-line">
                            
                            <div class="instructor-meta-wrapper">
                                <div class="instructor-avatar">
                                    <i class="fa-solid fa-user-tie"></i>
                                </div>
                                <div>
                                    <span style="display: block; font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; letter-spacing: 0.5px;">Course Instructor</span>
                                    <h6 class="instructor-name-label"><?php echo htmlspecialchars($row['teacher_name']); ?></h6>
                                </div>
                            </div>
                        </div>
                        
                        <div style="margin-top: 8px;">
                            <span class="department-badge-pill">
                                <i class="fa-solid fa-building-user" style="margin-right: 4px; color: #94a3b8;"></i> <?php echo htmlspecialchars($row['department'] ?? 'General Faculty'); ?>
                            </span>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state-card">
                <div style="font-size: 48px; color: #cbd5e1; margin-bottom: 16px;">
                    <i class="fa-solid fa-folder-open"></i>
                </div>
                <h4 style="font-weight: 700; color: var(--text-main); margin-bottom: 8px;">No Assigned Courses Located</h4>
                <p style="color: var(--text-muted); max-width: 500px; margin: 0 auto 24px auto; font-size: 14px;">
                    Your tracking profile class (<strong><?php echo htmlspecialchars($my_class); ?></strong>) has not been mapped to any subject channels inside the database system.
                </p>
                <span style="font-size: 13px; font-weight: 600; color: var(--primary-brand); background: #eff6ff; padding: 6px 16px; border-radius: 50px;">
                    <i class="fa-solid fa-circle-info"></i> Please contact institutional administrators for roster assignment.
                </span>
            </div>
        <?php endif; ?>

    </div>

<?php if (file_exists('../includes/footer.php')) include '../includes/footer.php'; ?>
</body>
</html>