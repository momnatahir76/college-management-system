<?php
session_start();
include "../db_connect.php";
include "CommunicationHelper.php";

// Authorization Guard
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'parents') {
    header("Location: ../login.php");
    exit();
}

$current_user_id = $_SESSION['user_id'];
$current_role = $_SESSION['user_role']; 

$helper = new CommunicationHelper($conn);
$msg_status = "";

// 1. Automatically fetch the parent's single linked student details
$student_lookup = "SELECT s.id AS s_pk, s.full_name AS student_name, s.class_name 
                   FROM parents p 
                   JOIN students s ON p.student_roll_no = s.roll_no 
                   WHERE p.id = '$current_user_id' LIMIT 1";
$student_res = mysqli_query($conn, $student_lookup);
$student_data = mysqli_fetch_assoc($student_res);

if (!$student_data) {
    die("<div style='color:red; padding:20px; font-family:sans-serif;'>Error: No student profile linked to this parent account.</div>");
}

$student_pk = $student_data['s_pk'];
$class_name = $student_data['class_name'];

// Handle New Thread Creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['start_conversation'])) {
    $teacher_id = intval($_POST['teacher_id']);
    $message_body = trim($_POST['message_body']);

    if (!empty($teacher_id) && !empty($message_body)) {
        // Create or find the conversation thread using the auto-detected student ID
        $conversation_id = $helper->getOrCreateConversation($current_user_id, $teacher_id, $student_pk);
        
        if ($conversation_id) {
            $helper->sendMessage($conversation_id, $current_user_id, 'parent', $message_body);
            header("Location: messages_chat.php?conversation_id=" . $conversation_id);
            exit();
        } else {
            $msg_status = "<div class='alert alert-danger'>Error initializing chat room.</div>";
        }
    }
}

// 2. Optimized Inbox Query
$inbox_query = "SELECT c.id AS conversation_id, c.updated_at, t.full_name AS partner_name, s.full_name AS student_name 
                FROM conversations c
                JOIN teachers t ON c.teacher_id = t.id
                JOIN students s ON c.student_id = s.id
                WHERE c.parent_id = '$current_user_id'
                ORDER BY c.updated_at DESC";
$inbox_resource = mysqli_query($conn, $inbox_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages Inbox | Parent Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <?php 
    // Injects standardized core styling properties seamlessly
    include '../includes/parent_theme.php'; 
    ?>
    
    <style>
        /* WRAPPER ADJUSTMENTS FOR SYSTEM COMPATIBILITY */
        body { font-family: 'Inter', sans-serif !important; background-color: #f8fafc !important; }
        .mi-intro-header {
            margin-bottom: 32px;
            border-left: 4px solid var(--primary-brand);
            padding-left: 16px;
        }
        .mi-intro-header h1 { margin: 0; font-size: 24px; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px; }
        .mi-intro-header p { margin: 4px 0 0 0; font-size: 14px; color: var(--text-muted); }

        /* THEME COHESION FOR BOOTSTRAP CARDS */
        .card {
            border: 1px solid var(--border-color) !important;
            border-radius: var(--card-radius) !important;
            box-shadow: var(--premium-shadow) !important;
        }
        .card-header {
            border-top-left-radius: var(--card-radius) !important;
            border-top-right-radius: var(--card-radius) !important;
        }

        /* PREMIUM LIST CONVERSATIONS LINKS */
        .inbox-chat-link {
            transition: all 0.2s ease;
            border: 1px solid var(--border-color) !important;
        }
        .inbox-chat-link:hover {
            transform: translateY(-1px);
            background-color: #f8fafc !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        }
        
        /* OVERRIDE PRIMARY UTILITIES FOR SYSTEM STYLE */
        .btn-primary {
            background-color: var(--primary-brand) !important;
            border-color: var(--primary-brand) !important;
        }
        .btn-primary:hover {
            opacity: 0.9;
        }
        .text-primary { color: var(--primary-brand) !important; }
        .bg-primary-subtle { background-color: rgba(37, 99, 235, 0.06) !important; }
    </style>
</head>
<body>

    <?php 
    // Injects structural sidebar and top navigation panels
    include '../includes/parent_sidebar.php'; 
    include '../includes/parent_navbar.php'; 
    ?>

    <div class="parent-main-wrapper">
        
        <div class="mi-intro-header">
            <h1>Communications Portal</h1>
            <p>Initiate text lines directly with faculty teachers or view your active chat channels ledger history loops.</p>
        </div>

        <div class="row g-4">
            
            <div class="col-lg-5">
                <div class="card border-0">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="mb-0 fw-bold text-dark">Assigned Faculty Teachers</h5>
                        <small class="text-muted">Class Stream Scope: <?php echo htmlspecialchars($class_name); ?></small>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Teacher</th>
                                        <th>Subject</th>
                                        <th class="text-end pe-3">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Fetch all teachers assigned to this specific student's class
                                    $teachers_query = "SELECT DISTINCT t.id AS t_id, t.full_name AS t_name, ts.subject_name 
                                                       FROM teacher_subjects ts
                                                       JOIN teachers t ON ts.teacher_id = t.id
                                                       WHERE ts.class_name = '$class_name'";
                                    $teachers_res = mysqli_query($conn, $teachers_query);

                                    if (mysqli_num_rows($teachers_res) > 0) {
                                        while($teacher = mysqli_fetch_assoc($teachers_res)) {
                                            ?>
                                            <tr>
                                                <td class="ps-3">
                                                    <span class="text-muted small" style="font-size: 11px; font-weight: 600; text-transform: uppercase;">Faculty Staff</span>
                                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($teacher['t_name']); ?></div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-primary-subtle text-primary fw-semibold"><?php echo htmlspecialchars($teacher['subject_name']); ?></span>
                                                </td>
                                                <td class="text-end pe-3">
                                                    <button type="button" 
                                                            class="btn btn-sm btn-primary fw-bold px-3 open-msg-modal" 
                                                            data-id="<?php echo $teacher['t_id']; ?>" 
                                                            data-name="<?php echo htmlspecialchars($teacher['t_name']); ?>">
                                                        <i class="fa-regular fa-paper-plane me-1"></i> Message
                                                    </button>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='3' class='text-center py-4 text-muted italic'>No assigned teachers found for this class stream.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="mb-0 fw-bold text-dark">Active Conversations History</h5>
                    </div>
                    <div class="card-body">
                        <?php echo $msg_status; ?>
                        
                        <?php if (mysqli_num_rows($inbox_resource) > 0): ?>
                            <div class="d-flex flex-column gap-3">
                                <?php while($row = mysqli_fetch_assoc($inbox_resource)): 
                                    $c_id = $row['conversation_id'];
                                    $unread_res = mysqli_query($conn, "SELECT COUNT(id) AS total FROM messages WHERE conversation_id = '$c_id' AND sender_type = 'teacher' AND is_read = 0");
                                    $unread_row = mysqli_fetch_assoc($unread_res);
                                    $unread_count = $unread_row['total'] ?? 0;
                                ?>
                                    <a href="messages_chat.php?conversation_id=<?php echo $row['conversation_id']; ?>" class="text-decoration-none d-flex justify-content-between align-items-center p-3 rounded-3 inbox-chat-link <?php echo ($unread_count > 0) ? 'bg-light border-primary' : 'bg-white text-dark'; ?>">
                                        <div>
                                            <div class="fw-bold text-dark">
                                                <i class="fa-regular fa-user text-muted me-2" style="font-size: 14px;"></i>Professor <?php echo htmlspecialchars($row['partner_name']); ?>
                                                <?php if($unread_count > 0): ?>
                                                    <span class="badge bg-danger ms-2" style="font-size: 10px; padding: 3px 6px;">New</span>
                                                <?php endif; ?>
                                            </div>
                                            <small class="text-muted d-block mt-1">Student Context: <?php echo htmlspecialchars($row['student_name']); ?></small>
                                        </div>
                                        <div class="text-muted small flex-shrink-0 text-end">
                                            <i class="fa-regular fa-clock me-1" style="font-size: 11px;"></i><?php echo date('M d, h:i A', strtotime($row['updated_at'])); ?>
                                        </div>
                                    </a>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5 text-muted bg-transparent">
                                <i class="fa-regular fa-envelope-open" style="font-size: 36px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                <p class="mb-0 small text-muted font-monospace">No conversation threads found indexed to your profile.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <form action="messages_inbox.php" method="POST" class="modal-content" style="border-radius: 12px; overflow: hidden;">
          <div class="modal-header bg-light">
            <h5 class="modal-title fw-bold text-dark" id="modalTeacherName">Send Message</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body py-4">
                <input type="hidden" name="teacher_id" id="modalTeacherId">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted text-uppercase" style="letter-spacing: 0.5px;">Your Message Text</label>
                    <textarea name="message_body" rows="4" class="form-control shadow-none" placeholder="Ask about attendance records, test performance, sheets context, or specific grades concerns safely here..." required style="resize: none; border-radius: 6px;"></textarea>
                </div>
          </div>
          <div class="modal-footer border-top-0 bg-light">
            <button type="button" class="btn btn-secondary btn-sm fw-semibold px-3" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" name="start_conversation" class="btn btn-primary btn-sm fw-semibold px-4">Send System Message</button>
          </div>
        </form>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.querySelectorAll('.open-msg-modal').forEach(button => {
        button.addEventListener('click', function() {
            const teacherId = this.getAttribute('data-id');
            const teacherName = this.getAttribute('data-name');
            
            document.getElementById('modalTeacherId').value = teacherId;
            document.getElementById('modalTeacherName').textContent = "Compose Message to: " + teacherName;
            
            const myModal = new bootstrap.Modal(document.getElementById('messageModal'));
            myModal.show();
        });
    });
    </script>
</body>
</html>