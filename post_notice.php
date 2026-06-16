<?php
session_start();
include '../db_connect.php';

// Security Check (YOUR EXACT ORIGINAL LOGIC)
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admins'){
    header("Location: ../login.php");
    exit();
}

// Form Interception Action
if(isset($_POST['post_notice'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    // CHANGED: Matching your content database field schema
    $content = mysqli_real_escape_string($conn, $_POST['message']); 
    
    // ENTITY UPDATED: Now inserting directly into the dedicated admin_notices table
    $query = "INSERT INTO admin_notices (title, content, created_at) VALUES ('$title', '$content', NOW())";
    if(mysqli_query($conn, $query)){
        echo "<script>alert('✅ Official Admin Notice Posted Successfully!'); window.location.href='post_notice.php';</script>";
    } else {
        echo "<script>alert('❌ Database Error: Failed to post notice. " . mysqli_real_escape_string($conn, mysqli_error($conn)) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Announcements Registry</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php 
    // Calls your new unified style sheet engine
    include '../includes/admin_theme.php'; 
    ?>
    
    <style>
        /* Centered form wrapper matching your workspace padding grid */
        .notice-card-container {
            max-width: 720px;
            margin: 0 auto;
        }
        
        .form-group { 
            display: flex; 
            flex-direction: column;
            margin-bottom: 24px; 
        }
        
        .form-group label {
            margin-bottom: 8px; 
            font-weight: 600; 
            color: var(--text-main); 
            font-size: 13px; 
            text-transform: uppercase; 
            letter-spacing: 0.5px;
        }

        /* Responsive form field styling */
        .form-input-field {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #ffffff;
            font-size: 14px;
            color: var(--text-main);
            outline: none;
            box-sizing: border-box;
            font-family: inherit;
            transition: all 0.2s ease-in-out;
        }
        
        .form-input-field:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Styled icon heading background component */
        .icon-badge {
            background: rgba(37, 99, 235, 0.08);
            color: var(--primary);
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 20px;
        }

        .submit-notice-btn {
            background: var(--primary);
            color: #ffffff;
            padding: 14px 32px;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            width: 100%;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .submit-notice-btn:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

    <?php 
    // Calls your workspace navigation components 
    include '../includes/admin_sidebar.php'; 
    include '../includes/admin_navbar.php'; 
    ?>

    <div class="main-content" style="padding: 20px; margin-left: 260px;">
        
        <div style="border-left: 6px solid var(--primary); padding-left: 20px; margin-bottom: 32px;">
            <h1 style="font-size: 28px; font-weight: 700; color: var(--text-main); margin: 0;">Campus Notices</h1>
            <p style="color: var(--text-muted); margin-top: 4px;">Broadcast emergency alerts, term updates, or generic campus-wide memos.</p>
        </div>

        <div class="notice-card-container">
            <div class="panel-card" style="padding: 40px; background: var(--surface-card); border-radius: 8px; border: 1px solid #e2e8f0;">
                
                <div class="icon-badge">
                    <i class="fa-solid fa-bullhorn"></i>
                </div>
                
                <h2 style="color: var(--text-main); margin: 0 0 6px 0; font-size: 22px; font-weight: 700;">Post New Announcement</h2>
                <p style="color: var(--text-muted); margin-bottom: 32px; font-size: 14px;">The details published here will display instantly on student and teacher message feeds.</p>

                <form method="POST">
                    <div class="form-group">
                        <label>Notice Title</label>
                        <input type="text" name="title" class="form-input-field" placeholder="e.g. Mid-Term Examination Schedule" required>
                    </div>

                    <div class="form-group">
                        <label>Detailed Message</label>
                        <textarea name="message" class="form-input-field" style="height: 160px; resize: none;" placeholder="Provide all the necessary context, timelines, or location descriptions here..." required></textarea>
                    </div>

                    <button type="submit" name="post_notice" class="submit-notice-btn">
                        <i class="fa-solid fa-paper-plane" style="font-size: 13px;"></i> Publish Official Notice
                    </button>
                </form>
                
            </div>
            
            <p style="text-align: center; color: var(--text-muted); margin-top: 24px; font-size: 13px;">
                <i class="fa-regular fa-lightbulb" style="color: #eab308; margin-right: 4px;"></i> Tip: Keep titles direct and add dates directly to the body for clarity.
            </p>
        </div>
    </div>

</body>
</html>