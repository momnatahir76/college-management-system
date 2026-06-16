<?php
session_start();
include "../db_connect.php";

// Security Gate: Ensure only logged-in teachers can access this script
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teachers') {
    header("Location: ../login.php");
    exit(); 
}

include '../includes/header.php'; 

// Fetch the accurate internal auto-increment ID from the teachers table
$user_id = $_SESSION['user_id'];
$teacher_query = "SELECT id FROM teachers WHERE id = '$user_id' OR email = '" . mysqli_real_escape_string($conn, $_SESSION['user_email'] ?? '') . "' LIMIT 1";
$teacher_res = mysqli_query($conn, $teacher_query);
$teacher_data = mysqli_fetch_assoc($teacher_res);
$real_teacher_id = $teacher_data['id'] ?? 0;

$message_status = "";

if (isset($_POST['submit_notice'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $class_target_id = mysqli_real_escape_string($conn, $_POST['class_id']);

    if (!empty($title) && !empty($content) && !empty($class_target_id) && $real_teacher_id > 0) {
        // ENTITIES UPDATED: Now writing directly into the dedicated teacher_notices table
        $insert_query = "INSERT INTO teacher_notices (teacher_id, class_id, title, content, created_at) 
                         VALUES ('$real_teacher_id', '$class_target_id', '$title', '$content', NOW())";
        
        if (mysqli_query($conn, $insert_query)) {
            $message_status = '<div class="alert-premium success-premium"><i class="fa-solid fa-circle-check"></i> Notice broadcasted and sent to targeted class successfully!</div>';
        } else {
            $message_status = '<div class="alert-premium danger-premium"><i class="fa-solid fa-circle-exclamation"></i> Database error: Failed to log system notice. ' . mysqli_error($conn) . '</div>';
        }
    } else {
        $message_status = '<div class="alert-premium warning-premium"><i class="fa-solid fa-triangle-exclamation"></i> Please complete all mandatory form text fields correctly.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Notice | Teacher Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    // Pulls your unified layout rules and CSS variables seamlessly
    include '../includes/teacher_theme.php'; 
    ?>
    
    <style>
        /* PAGE SUB-HEADER METRIC BAR */
        .page-intro-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-left: 4px solid var(--primary-brand);
            padding-left: 16px;
        }
        .page-intro-header h1 { margin: 0; font-size: 24px; font-weight: 700; color: var(--text-main); }
        .page-intro-header p { margin: 4px 0 0 0; font-size: 14px; color: var(--text-muted); }

        /* NOTICE CREATION FORM CARD CONTAINER */
        .notice-card-box { 
            background: var(--surface-card); 
            border-radius: var(--card-radius); 
            padding: 35px; 
            border: 1px solid var(--border-color); 
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            animation: sheetReveal 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes sheetReveal { 
            from { opacity: 0; transform: translateY(10px); } 
            to { opacity: 1; transform: translateY(0); } 
        }

        .form-group-item { margin-bottom: 24px; }
        
        .form-label-tag { 
            font-size: 11px; 
            font-weight: 700; 
            color: var(--text-muted); 
            text-transform: uppercase; 
            margin-bottom: 8px; 
            display: block; 
            letter-spacing: 0.5px;
        }

        .input-element-field, .select-element-menu, .textarea-element-box { 
            width: 100%; 
            padding: 12px 16px; 
            border-radius: var(--input-radius); 
            border: 1px solid var(--border-color); 
            font-size: 14px; 
            outline: none; 
            box-sizing: border-box; 
            background: #ffffff;
            color: var(--text-main);
            transition: all 0.2s;
        }

        .input-element-field:focus, .select-element-menu:focus, .textarea-element-box:focus {
            border-color: var(--primary-brand);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .textarea-element-box { height: 160px; resize: vertical; font-family: inherit; }

        .btn-broadcast-submit { 
            background: var(--primary-brand); 
            color: #ffffff; 
            border: none; 
            padding: 12px 28px; 
            border-radius: var(--input-radius); 
            font-weight: 600; 
            font-size: 14px;
            cursor: pointer; 
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-broadcast-submit:hover { 
            background: var(--primary-hover);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
        }

        /* PREMIUM APP ALERT NOTIFICATIONS */
        .alert-premium {
            padding: 14px 16px;
            border-radius: var(--input-radius);
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid transparent;
        }
        .success-premium { background: #f0fdf4; color: #166534; border-color: #bbf7d0; }
        .danger-premium { background: #fef2f2; color: #991b1b; border-color: #fca5a5; }
        .warning-premium { background: #fffbec; color: #9a3412; border-color: #fde047; }
    </style>
</head>
<body>

    <?php 
    // Injects structural sidebar and navbar layouts
    include '../includes/teacher_sidebar.php'; 
    include '../includes/teacher_navbar.php'; 
    ?>

    <div class="teacher-main-wrapper" style="padding: 20px; margin-left: 260px;">
        
        <div class="page-intro-header">
            <div>
                <h1>Create Classroom Notice</h1>
                <p>Broadcast formal academic announcements directly to your assigned student classes.</p>
            </div>
        </div>
        
        <?php echo $message_status; ?>

        <div class="notice-card-box">
            <form method="POST">
                
                <div class="form-group-item">
                    <label class="form-label-tag">Target Audience Class</label>
                    <select name="class_id" class="select-element-menu" required>
                        <option value="" disabled selected>Select class context destination</option>
                        <?php
                        // FIXED FALLBACK QUERY: It safely checks for class_id or id, and class_name or name automatically
                        $class_fetch_query = "SELECT * FROM classes";
                        $class_fetch_res = mysqli_query($conn, $class_fetch_query);
                        
                        if ($class_fetch_res && mysqli_num_rows($class_fetch_res) > 0) {
                            while ($class_row = mysqli_fetch_assoc($class_fetch_res)) {
                                // Checking structural keys dynamically
                                $id_key = isset($class_row['class_id']) ? $class_row['class_id'] : ($class_row['id'] ?? '');
                                $name_key = isset($class_row['class_name']) ? $class_row['class_name'] : ($class_row['name'] ?? 'Unnamed Class');
                                $section_key = isset($class_row['class_section']) ? $class_row['class_section'] : ($class_row['section'] ?? '');
                                
                                $display_text = $name_key;
                                if (!empty($section_key)) {
                                    $display_text .= " (" . $section_key . ")";
                                }
                                
                                echo '<option value="' . htmlspecialchars($id_key) . '">' . htmlspecialchars($display_text) . '</option>';
                            }
                        } else {
                            echo '<option value="" disabled>No classes found in system database</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group-item">
                    <label class="form-label-tag">Notice Title</label>
                    <input type="text" name="title" class="input-element-field" placeholder="e.g., Midterm Exam Schedule Adjustment" required>
                </div>

                <div class="form-group-item">
                    <label class="form-label-tag">Notice Announcement Message</label>
                    <textarea name="content" class="textarea-element-box" placeholder="Type instructions, event guidelines, or revision links here..." required></textarea>
                </div>

                <div style="text-align: right; border-top: 1px solid var(--border-color); padding-top: 20px;">
                    <button type="submit" name="submit_notice" class="btn-broadcast-submit">
                        <i class="fa-solid fa-bullhorn"></i> Broadcast Notice
                    </button>
                </div>
            </form>
        </div>
    </div>

<?php include '../includes/footer.php'; ?>
</body>
</html>