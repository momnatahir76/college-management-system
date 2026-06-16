<?php
// Initialize session tracking securely before handling DOM renders
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Verify access security parameters 
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'parents') {
    header("Location: ../login.php");
    exit();
}

// 2. Include database link infrastructure
include "../db_connect.php";

$parent_id = $_SESSION['user_id'];

// 3. Resolve parent relational keys to pull the active student class targeting scope
$query = "SELECT s.full_name as student_name, s.class_name, s.roll_no 
          FROM parents p 
          JOIN students s ON p.student_roll_no = s.roll_no 
          WHERE p.id = '$parent_id'";

$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    exit("<div style='padding: 50px; text-align: center; font-family: sans-serif; color: red;'>Security Context Error: Ward identity mapping missing.</div>");
}

$class_name = $data['class_name'];

// 4. SAFELY FETCH THE LIST FROM teacher_subjects
// Since 'teacher_name' threw an error, we will dynamically select 'subject_name' 
// and check for alternative columns like 'teacher_id' or 'teacher' to prevent crashes.
$faculty_query = "SELECT * FROM teacher_subjects WHERE class_name = '$class_name' ORDER BY subject_name ASC";
$faculty_result = mysqli_query($conn, $faculty_query);
$total_teachers = $faculty_result ? mysqli_num_rows($faculty_result) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assigned Faculty Directory | Parent Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    // Injects standardized core styling properties seamlessly
    include '../includes/parent_theme.php'; 
    ?>
    
    <style>
        /* INTRO HEADER PANEL STYLES */
        .pt-intro-header {
            margin-bottom: 32px;
            border-left: 4px solid var(--primary-brand);
            padding-left: 16px;
        }
        .pt-intro-header h1 { margin: 0; font-size: 24px; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px; }
        .pt-intro-header p { margin: 4px 0 0 0; font-size: 14px; color: var(--text-muted); }

        /* INFORMATIONAL CONTEXT BANNER STRIP */
        .pt-stat-strip {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--card-radius);
            padding: 16px 24px;
            margin-bottom: 32px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: var(--premium-shadow);
            font-size: 14px;
            color: var(--text-main);
            font-weight: 500;
        }
        .pt-stat-strip i { color: var(--primary-brand); font-size: 16px; }
        .pt-count-badge { background: rgba(37, 99, 235, 0.08); color: var(--primary-brand); padding: 2px 8px; border-radius: 4px; font-weight: 700; }

        /* GRID MESH LAYOUT FOR FACULTY CARDS */
        .faculty-grid-mesh {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
        }

        .faculty-premium-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--card-radius);
            padding: 24px;
            box-shadow: var(--premium-shadow);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .faculty-premium-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px -10px rgba(0, 0, 0, 0.08);
        }

        /* CARD COMPONENT STYLES */
        .fpc-avatar-badge {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: rgba(37, 99, 235, 0.06);
            color: var(--primary-brand);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 16px;
            border: 2px solid var(--border-color);
        }

        .fpc-name {
            margin: 0 0 4px 0;
            font-size: 16px;
            font-weight: 700;
            color: var(--text-main);
        }

        .fpc-role-title {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 14px;
        }

        .fpc-subject-pill {
            background: #f8fafc;
            border: 1px solid var(--border-color);
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            justify-content: center;
            box-sizing: border-box;
        }
        .fpc-subject-pill i { color: var(--primary-brand); }
    </style>
</head>
<body>

    <?php 
    // Injects structural sidebar and navbar layouts
    include '../includes/parent_sidebar.php'; 
    include '../includes/parent_navbar.php'; 
    ?>

    <div class="parent-main-wrapper">
        
        <div class="pt-intro-header">
            <h1>Assigned Classroom Faculty</h1>
            <p>View the profiles and curriculum responsibilities of the instructors teaching your child.</p>
        </div>

        <div class="pt-stat-strip">
            <i class="fa-solid fa-graduation-cap"></i>
            <span>Active instructors linked to class stream <strong><?php echo htmlspecialchars($class_name); ?></strong>: <span class="pt-count-badge"><?php echo $total_teachers; ?> Course Mappings</span></span>
        </div>

        <div class="faculty-grid-mesh">
            <?php if ($total_teachers > 0): ?>
                <?php while ($faculty = mysqli_fetch_assoc($faculty_result)): ?>
                    <?php
                    // Dynamic fallback check to find your actual column name
                    $display_name = 'Assigned Instructor';
                    if (isset($faculty['teacher_name'])) {
                        $display_name = $faculty['teacher_name'];
                    } elseif (isset($faculty['teacher_id'])) {
                        $display_name = "Instructor ID: " . $faculty['teacher_id'];
                    } elseif (isset($faculty['teacher'])) {
                        $display_name = $faculty['teacher'];
                    }
                    ?>
                    <div class="faculty-premium-card">
                        
                        <div class="fpc-avatar-badge">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>

                        <h2 class="fpc-name">
                            <?php echo htmlspecialchars($display_name); ?>
                        </h2>
                        <span class="fpc-role-title">Course Instructor</span>

                        <div class="fpc-subject-pill">
                            <i class="fa-regular fa-bookmark"></i>
                            <span><?php echo htmlspecialchars($faculty['subject_name'] ?? 'General Syllabus'); ?></span>
                        </div>

                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="faculty-premium-card" style="grid-column: 1 / -1; padding: 48px 24px;">
                    <i class="fa-solid fa-users-slash" style="font-size: 40px; color: #cbd5e1; margin-bottom: 12px;"></i>
                    <h3 style="margin: 0; color: var(--text-main);">No Faculty Members Found</h3>
                    <p style="color: var(--text-muted); margin: 6px 0 0 0; font-size: 14px;">There are no active instructor course rows found mapped onto classroom profile context **<?php echo htmlspecialchars($class_name); ?>** yet.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <?php include "../includes/footer.php"; ?>
</body>
</html>