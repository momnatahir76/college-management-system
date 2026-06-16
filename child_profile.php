<?php
session_start();
include "../db_connect.php"; // Database connection

// Security: Ensure only logged-in parents access this
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'parents') {
    header("Location: ../login.php");
    exit();
}

include '../includes/header.php'; 

$parent_user_id = $_SESSION['user_id']; // Parent's user_id from sessions

// 1. DYNAMIC RELATIONAL QUERY: Fetching child profile metrics cleanly
$student_query = "SELECT s.id as student_internal_id, s.roll_no, u_stud.name as student_name, u_stud.email as student_email,
                         p.program_name, c.academic_year, c.class_section, u_parent.name as parent_name
                  FROM parents pr
                  JOIN users u_parent ON pr.user_id = u_parent.id
                  JOIN students s ON pr.student_id = s.id
                  JOIN users u_stud ON s.user_id = u_stud.id
                  JOIN classes c ON s.class_id = c.class_id
                  JOIN programs p ON c.program_id = p.id
                  WHERE pr.user_id = '$parent_user_id' 
                  LIMIT 1";

$student_res = mysqli_query($conn, $student_query);

if (!$student_res) {
    die("Database Query Error: " . mysqli_error($conn));
}

$student = mysqli_fetch_assoc($student_res);

if (!$student) {
    die("Student mapping not found. Please ensure parent profile is linked to a valid student ID.");
}

$student_internal_id = $student['student_internal_id'];
$my_class_display = $student['program_name'] . " - " . $student['academic_year'] . " (" . $student['class_section'] . ")";

// 2. ACADEMIC MARKS QUERY: Fetching real assessment data safely from grades table
$marks_query = "SELECT sub.subject_name, g.total_marks, g.obtained_marks, g.grade, g.remarks
                FROM grades g
                JOIN subjects sub ON g.subject_id = sub.id
                WHERE g.student_id = '$student_internal_id'
                ORDER BY sub.subject_name ASC";

$marks_result = mysqli_query($conn, $marks_query);
$has_marks = ($marks_result && mysqli_num_rows($marks_result) > 0);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Child Profile | Parent Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; }
        .sidebar { height: 100vh; background: #2c3e50; color: white; position: fixed; width: 250px; }
        .main-content { margin-left: 250px; padding: 30px; }
        .nav-link { color: #bdc3c7; padding: 15px; text-decoration: none; display: block; }
        .nav-link:hover { background: #34495e; color: white; }
        .profile-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .report-header { background: #3498db; color: white; padding: 20px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="p-4"><h4 class="text-center">PARENT PORTAL</h4></div>
    <a href="parent_dashboard.php" class="nav-link"><i class="fas fa-home me-2"></i> Dashboard</a>
    <a href="child_profile.php" class="nav-link active bg-primary text-white"><i class="fas fa-user-graduate me-2"></i> Child Profile</a>
    <a href="logout.php" class="nav-link text-danger mt-5"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
</div>

<div class="main-content">
    <div class="container">
        <h2 class="fw-bold mb-4">Child Detailed Profile</h2>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="profile-card text-center p-4">
                    <div class="mb-3">
                        <i class="fas fa-user-circle fa-5x text-secondary"></i>
                    </div>
                    <h4 class="fw-bold"><?php echo htmlspecialchars($student['student_name']); ?></h4>
                    <p class="text-muted">Roll No: <?php echo htmlspecialchars($student['roll_no']); ?></p>
                    <hr>
                    <div class="text-start">
                        <p><strong>Class:</strong> <?php echo htmlspecialchars($my_class_display); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($student['student_email']); ?></p>
                        <p><strong>Parent:</strong> <?php echo htmlspecialchars($student['parent_name']); ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="profile-card">
                    <div class="report-header">
                        <h5 class="mb-0"><i class="fas fa-file-invoice me-2"></i> Academic Performance Report</h5>
                    </div>
                    <div class="p-4">
                        <?php if ($has_marks): ?>
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Subject</th>
                                        <th>Total Marks</th>
                                        <th>Obtained</th>
                                        <th>Grade</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $general_remarks = [];
                                    while($row = mysqli_fetch_assoc($marks_result)): 
                                        if(!empty($row['remarks'])) {
                                            $general_remarks[$row['subject_name']] = $row['remarks'];
                                        }
                                        
                                        // Grade Badge Color Rule Matrix
                                        $badge_class = "bg-secondary";
                                        if(strpos($row['grade'], 'A') !== false) { $badge_class = "bg-success"; }
                                        elseif(strpos($row['grade'], 'B') !== false) { $badge_class = "bg-info"; }
                                        elseif(strpos($row['grade'], 'C') !== false) { $badge_class = "bg-warning"; }
                                        elseif(strpos($row['grade'], 'F') !== false) { $badge_class = "bg-danger"; }
                                    ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['subject_name']); ?></td>
                                            <td><?php echo htmlspecialchars($row['total_marks']); ?></td>
                                            <td><?php echo htmlspecialchars($row['obtained_marks']); ?></td>
                                            <td><span class="badge <?php echo $badge_class; ?>"><?php echo htmlspecialchars($row['grade']); ?></span></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                            
                            <?php if (!empty($general_remarks)): ?>
                                <div class="mt-4 p-3 bg-light border-start border-4 border-primary">
                                    <strong>Teacher's Remarks:</strong><br>
                                    <?php foreach($general_remarks as $sub_title => $rem_text): ?>
                                        <div class="small text-muted mb-1"><strong><?php echo htmlspecialchars($sub_title); ?>:</strong> <?php echo htmlspecialchars($rem_text); ?></div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-0">No exam result layers or marks uploaded for this profile yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>