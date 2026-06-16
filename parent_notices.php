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

// 4. Fetch notices from teacher_notices table matching the student's class name context or global flags
$notice_master_query = "SELECT tn.*, t.full_name as author_name 
                        FROM teacher_notices tn
                        LEFT JOIN teachers t ON tn.teacher_id = t.id
                        WHERE tn.class_id = '$class_name' OR tn.class_id = 'Global' OR tn.class_id = '0'
                        ORDER BY tn.id DESC";

$notice_master_result = mysqli_query($conn, $notice_master_query);
$total_notices = $notice_master_result ? mysqli_num_rows($notice_master_result) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Notice Bulletins | Parent Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    // Injects standardized core styling properties seamlessly
    include '../includes/parent_theme.php'; 
    ?>
    
    <style>
        /* INTRO HEADER PANEL STYLES */
        .pn-intro-header {
            margin-bottom: 32px;
            border-left: 4px solid var(--primary-brand);
            padding-left: 16px;
        }
        .pn-intro-header h1 { margin: 0; font-size: 24px; font-weight: 800; color: var(--text-main); letter-spacing: -0.5px; }
        .pn-intro-header p { margin: 4px 0 0 0; font-size: 14px; color: var(--text-muted); }

        /* QUICK INFORMATIONAL STAT BAR */
        .pn-stat-strip {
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
        .pn-stat-strip i { color: var(--primary-brand); font-size: 16px; }
        .pn-count-badge { background: rgba(37, 99, 235, 0.08); color: var(--primary-brand); padding: 2px 8px; border-radius: 4px; font-weight: 700; }

        /* NOTICE TIMELINE LAYOUT STRUCTURE */
        .notice-wall-stack {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .notice-premium-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--card-radius);
            padding: 28px;
            box-shadow: var(--premium-shadow);
            position: relative;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .notice-premium-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 20px -8px rgba(0, 0, 0, 0.05);
        }

        /* CARD HEADER COMPONENTS */
        .npc-meta-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .npc-scope-pill {
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .scope-global { background: rgba(16, 185, 129, 0.08); color: var(--success-emerald); }
        .scope-class { background: rgba(37, 99, 235, 0.08); color: var(--primary-brand); }

        .npc-date-stamp {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* CARD TEXT BODY FRAMEWORKS */
        .npc-title {
            margin: 0 0 12px 0;
            font-size: 18px;
            font-weight: 700;
            color: var(--text-main);
            line-height: 1.3;
        }

        .npc-body-message {
            margin: 0;
            font-size: 14px;
            color: #475569;
            line-height: 1.6;
            white-space: pre-line;
        }
    </style>
</head>
<body>

    <?php 
    // Injects standardized navigation layouts
    include '../includes/parent_sidebar.php'; 
    include '../includes/parent_navbar.php'; 
    ?>

    <div class="parent-main-wrapper">
        
        <div class="pn-intro-header">
            <h1>Campus Notice Bulletins</h1>
            <p>Stay up to date with historical school circulars, performance notifications, and administrative updates.</p>
        </div>

        <div class="pn-stat-strip">
            <i class="fa-solid fa-circle-info"></i>
            <span>Showing notices linked to channel stream: <strong><?php echo htmlspecialchars($class_name); ?></strong> & <strong>Global Announcements</strong>. Total active records: <span class="pn-count-badge"><?php echo $total_notices; ?></span></span>
        </div>

        <div class="notice-wall-stack">
            <?php if ($total_notices > 0): ?>
                <?php while ($notice = mysqli_fetch_assoc($notice_master_result)): ?>
                    <?php 
                        $is_global = (empty($notice['class_id']) || strtolower($notice['class_id']) === 'global' || $notice['class_id'] == '0');
                        $pill_class = $is_global ? 'scope-global' : 'scope-class';
                        $icon_class = $is_global ? 'fa-solid fa-earth-americas' : 'fa-solid fa-chalkboard-user';
                        $display_stream = $is_global ? 'Global Broadcast' : 'Classroom: ' . $notice['class_id'];
                        $posted_by = !empty($notice['author_name']) ? $notice['author_name'] : 'Campus Administration';
                    ?>
                    <div class="notice-premium-card">
                        
                        <div class="npc-meta-row">
                            <span class="npc-scope-pill <?php echo $pill_class; ?>">
                                <i class="<?php echo $icon_class; ?>"></i>
                                Stream: <?php echo htmlspecialchars($display_stream); ?>
                            </span>
                            <span class="npc-date-stamp">
                                <i class="fa-solid fa-user" style="margin-right: 4px;"></i> By: <?php echo htmlspecialchars($posted_by); ?>
                                <span style="margin: 0 8px; color: #cbd5e1;">•</span>
                                <i class="fa-regular fa-clock"></i>
                                <?php echo date('d F Y, h:i A', strtotime($notice['created_at'])); ?>
                            </span>
                        </div>

                        <h2 class="npc-title">
                            <?php echo htmlspecialchars($notice['title']); ?>
                        </h2>

                        <p class="npc-body-message"><?php echo htmlspecialchars($notice['content']); ?></p>

                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="notice-premium-card" style="text-align: center; padding: 48px 24px;">
                    <i class="fa-solid fa-mail-forward" style="font-size: 40px; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
                    <h3 style="margin: 0; color: var(--text-main);">No Broadcast Notifications Listed</h3>
                    <p style="color: var(--text-muted); margin: 6px 0 0 0; font-size: 14px;">There are no official institutional notices or circular announcements broadcasted onto this feed context yet.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <?php include "../includes/footer.php"; ?>
</body>
</html>