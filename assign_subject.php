<?php
session_start();
include '../db_connect.php';

// Security Check
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admins'){
    header("Location: ../login.php");
    exit();
}

// Logic: Remove/Unassign Specific Course Mapping
if(isset($_GET['remove_assignment_id'])){
    $assignment_id = mysqli_real_escape_string($conn, $_GET['remove_assignment_id']);
    
    // Deletes specific mapping from teacher_subjects
    $delete_sql = "DELETE FROM `teacher_subjects` WHERE id = '$assignment_id'";
    
    if(mysqli_query($conn, $delete_sql)){
        echo "<script>alert('Assignment removed successfully!'); window.location.href='assign_subject.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error occurred while breaking relationship record.'); window.location.href='assign_subject.php';</script>";
        exit();
    }
}

// Dual Table Assignment Process
if(isset($_POST['quick_assign'])){
    $t_id = mysqli_real_escape_string($conn, $_POST['t_id']);
    $chosen_subject_name = mysqli_real_escape_string($conn, $_POST['subject_name']);
    $class_input = mysqli_real_escape_string($conn, $_POST['class_input']);

    if(!empty($chosen_subject_name) && !empty($class_input)){
        
        $final_class_id = "NULL";
        $final_class_name = $class_input;

        // Check if the input is an integer (meaning it came from DB registered classes)
        if(is_numeric($class_input)) {
            $class_db_q = mysqli_query($conn, "SELECT class_id, class_name FROM `classes` WHERE class_id = '$class_input' LIMIT 1");
            if(mysqli_num_rows($class_db_q) > 0) {
                $c_row = mysqli_fetch_assoc($class_db_q);
                $final_class_id = "'".$c_row['class_id']."'";
                $final_class_name = $c_row['class_name'];
            }
        } else {
            // Check if this standard class name already exists in your classes table
            $class_check_db = mysqli_query($conn, "SELECT class_id FROM `classes` WHERE class_name = '$class_input' LIMIT 1");
            if(mysqli_num_rows($class_check_db) > 0) {
                $c_row = mysqli_fetch_assoc($class_check_db);
                $final_class_id = "'".$c_row['class_id']."'";
            } else {
                // Insert fresh into classes table if it doesn't exist
                $insert_class_db = mysqli_query($conn, "INSERT INTO `classes` (class_name, teacher_id) VALUES ('$class_input', '$t_id')");
                if($insert_class_db) {
                    $new_uid = mysqli_insert_id($conn);
                    $final_class_id = "'".$new_uid."'";
                }
            }
        }

        // Clean name string for safe query execution
        $final_class_name_escaped = mysqli_real_escape_string($conn, $final_class_name);

        // Check for duplicate assignments in teacher_subjects to prevent identical records
        $dup_check = mysqli_query($conn, "SELECT id FROM `teacher_subjects` WHERE teacher_id = '$t_id' AND subject_name = '$chosen_subject_name' AND class_name = '$final_class_name_escaped'");
        
        if(mysqli_num_rows($dup_check) > 0) {
            echo "<script>alert('Halt: This teacher is already assigned to this exact subject and class configuration!'); window.location.href='assign_subject.php';</script>";
            exit();
        } else {
            // DATA GOES TO TABLE 1: teacher_subjects (Populating all specific columns properly)
            $sql_subj = "INSERT INTO `teacher_subjects` (teacher_id, class_id, subject_name, class_name) 
                         VALUES ('$t_id', $final_class_id, '$chosen_subject_name', '$final_class_name_escaped')";
            $subject_success = mysqli_query($conn, $sql_subj);
        }

        // DATA GOES TO TABLE 2: classes (Update the main supervisor mapping if class_id is known)
        $class_success = true;
        if($final_class_id !== "NULL") {
            $clean_c_id = str_replace("'", "", $final_class_id);
            $sql_class_update = "UPDATE `classes` SET teacher_id = '$t_id' WHERE class_id = '$clean_c_id'";
            $class_success = mysqli_query($conn, $sql_class_update);
        }

        if($subject_success && $class_success){
            echo "<script>alert('Success: Data distributed to both tables completely!'); window.location.href='assign_subject.php';</script>";
        } else {
            echo "<script>alert('Error: Database insertion encountered a structural issue.'); window.location.href='assign_subject.php';</script>";
        }
    }
}

// Pre-fetching active catalog lists safely
$subjects_array = [];
$subject_query = mysqli_query($conn, "SELECT subject_name FROM subjects ORDER BY subject_name ASC");
while($s_row = mysqli_fetch_assoc($subject_query)) {
    $subjects_array[] = $s_row;
}

$db_classes = [];
$class_query = mysqli_query($conn, "SELECT class_id, class_name, class_section FROM classes ORDER BY class_name ASC");
if($class_query) {
    while($c_row = mysqli_fetch_assoc($class_query)) {
        $db_classes[] = $c_row;
    }
}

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
    <title>Course & Faculty Mapping Allocation</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php include '../includes/admin_theme.php'; ?>
    
    <style>
        .faculty-allocation-card { 
            background: #ffffff; 
            border-radius: 12px; 
            padding: 24px; 
            margin-bottom: 20px; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border: 1px solid #e2e8f0; 
            gap: 24px; 
        }
        .faculty-details-pane { flex: 1; }
        .sub-badge { 
            background: #eff6ff; 
            color: var(--primary); 
            padding: 6px 12px; 
            border-radius: 6px; 
            font-size: 12px; 
            font-weight: 700; 
            border: 1px solid #bfdbfe; 
            display: inline-flex; 
            align-items: center;
            margin-top: 6px; 
            margin-right: 8px;
            gap: 8px;
        }
        .remove-badge-btn {
            color: #ef4444;
            text-decoration: none;
            font-weight: 800;
            cursor: pointer;
        }
        .assign-inline-box { 
            background: #f8fafc; 
            padding: 16px; 
            border-radius: 8px; 
            border: 1px solid #e2e8f0; 
            width: 320px; 
        }
        .inline-field-label {
            font-size: 11px; 
            font-weight: 700; 
            color: var(--text-muted); 
            text-transform: uppercase;
            display: block;
            margin-bottom: 4px;
        }
        .inline-select-control { 
            width: 100%; 
            padding: 8px 12px; 
            border: 1px solid #cbd5e1; 
            border-radius: 6px; 
            font-size: 13px; 
            background-color: #ffffff;
            outline: none;
        }
        .btn-allocate-submit { 
            width: 100%; 
            margin-top: 12px; 
            background: var(--primary); 
            color: white; 
            border: none; 
            padding: 10px 16px; 
            border-radius: 6px; 
            font-weight: 700; 
            cursor: pointer;
        }
    </style>
</head>
<body>

    <?php 
    include '../includes/admin_sidebar.php'; 
    include '../includes/admin_navbar.php'; 
    ?>

    <div class="main-content">
        
        <div style="border-left: 6px solid var(--primary); padding-left: 20px; margin-bottom: 32px;">
            <h1 style="font-size: 28px; font-weight: 700; color: var(--text-main); margin: 0;">Course & Class Assignments</h1>
            <p style="color: var(--text-muted); margin-top: 4px;">Assign subjects and classes to active faculty profiles without schema breakdown.</p>
        </div>

        <?php
        $q = "SELECT id, full_name, email FROM `teachers` ORDER BY full_name ASC";
        $all_teachers = mysqli_query($conn, $q);
        
        if($all_teachers && mysqli_num_rows($all_teachers) > 0) {
            while($t = mysqli_fetch_assoc($all_teachers)){
                $tid = $t['id'];
                ?>
                <div class="faculty-allocation-card">
                    
                    <div class="faculty-details-pane">
                        <h3 style="margin: 0; color: var(--text-main); font-size: 18px; font-weight: 700;">
                            <i class="fa-solid fa-chalkboard-user" style="color: var(--text-muted); margin-right: 6px;"></i>
                            <?php echo htmlspecialchars($t['full_name']); ?>
                        </h3>
                        <p style="margin: 2px 0 0 24px; font-size: 13px; color: var(--text-muted);"><?php echo htmlspecialchars($t['email']); ?></p>
                        
                        <div style="margin-top: 16px; margin-left: 24px;">
                            <p style="font-size: 11px; font-weight: 700; color: #94a3b8; margin: 0 0 4px 0;">ASSIGNED COURSE MAPPINGS:</p>
                            <div style="display: flex; flex-wrap: wrap;">
                                <?php
                                // FIXED QUERY: Clean selection directly referencing your explicit columns without breaking joins
                                $sub_q = "SELECT id, subject_name, class_name FROM `teacher_subjects` WHERE teacher_id = '$tid' ORDER BY id DESC";
                                $assigned_list = mysqli_query($conn, $sub_q);
                                
                                if($assigned_list && mysqli_num_rows($assigned_list) > 0){
                                    while($s = mysqli_fetch_assoc($assigned_list)){
                                        ?>
                                        <span class="sub-badge">
                                            <i class="fa-regular fa-bookmark"></i> 
                                            <?php echo htmlspecialchars($s['subject_name']); ?> 
                                            (<?php echo htmlspecialchars($s['class_name'] ?? 'General'); ?>)
                                            <a href="?remove_assignment_id=<?php echo $s['id']; ?>" 
                                               class="remove-badge-btn" 
                                               onclick="return confirm('Remove assignment?');">&times;</a>
                                        </span>
                                        <?php
                                    }
                                } else {
                                    echo "<span style='color: #cbd5e1; font-size: 12px; font-style: italic; margin-top: 4px;'>No courses allocated yet.</span>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="assign-inline-box">
                        <form method="POST">
                            <input type="hidden" name="t_id" value="<?php echo $tid; ?>">
                            
                            <div style="margin-bottom: 10px;">
                                <label class="inline-field-label">Class Section</label>
                                <select name="class_input" class="inline-select-control" required>
                                    <option value="" disabled selected>Select Class...</option>
                                    
                                    <?php if(!empty($db_classes)): ?>
                                        <optgroup label="Database Registered Classes">
                                            <?php foreach($db_classes as $cls): ?>
                                                <option value="<?php echo $cls['class_id']; ?>">
                                                    <?php echo htmlspecialchars($cls['class_name']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </optgroup>
                                    <?php endif; ?>

                                    <optgroup label="Standard College Classes">
                                        <?php foreach($standard_college_classes as $std_class): ?>
                                            <option value="<?php echo htmlspecialchars($std_class); ?>">
                                                <?php echo htmlspecialchars($std_class); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                </select>
                            </div>

                            <div style="margin-bottom: 4px;">
                                <label class="inline-field-label">Subject Name</label>
                                <select name="subject_name" class="inline-select-control" required>
                                    <option value="" disabled selected>Select Subject...</option>
                                    <?php foreach($subjects_array as $subj): ?>
                                        <option value="<?php echo htmlspecialchars($subj['subject_name']); ?>">
                                            <?php echo htmlspecialchars($subj['subject_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <button type="submit" name="quick_assign" class="btn-allocate-submit">
                                <i class="fa-solid fa-plus" style="font-size: 11px;"></i> Assign Mapping
                            </button>
                        </form>
                    </div>
                    
                </div>
                <?php
            }
        }
        ?>
    </div>

</body>
</html>