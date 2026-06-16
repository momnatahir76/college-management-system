<style>
    /* Sidebar ko Top Navbar mein convert kiya gaya h */
    .sidebar { 
        width: 100%;             /* Poori screen ki width */
        background: #1e293b; 
        color: white; 
        height: 70px;            /* Height kam kar di */
        position: fixed; 
        top: 0; 
        left: 0; 
        padding: 0 30px;         /* Side padding */
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        z-index: 1000;
        display: flex;           /* Items ko ek line mein lane ke liye */
        align-items: center;     /* Vertically center */
        justify-content: flex-start; /* Items shuru se start honge */
        box-sizing: border-box;
    }

    .sidebar h3 { 
        margin: 0;
        margin-right: 40px;      /* Logo aur menu ke darmiyan fasla */
        font-size: 20px; 
        color: #6366f1; 
        font-weight: 800;
        letter-spacing: 1px;
        white-space: nowrap;
    }

    /* Links ko ek row mein dikhane ke liye wrapper (Optional but better) */
    .nav-container {
        display: flex;
        align-items: center;
        flex-grow: 1;
    }

    .sidebar a { 
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 0 15px; 
        height: 70px;            /* Navbar ki poori height cover kare */
        color: #94a3b8; 
        text-decoration: none; 
        font-size: 14px;
        font-weight: 500;
        transition: 0.3s; 
        border-left: 0;          /* Purana border khatam */
        border-bottom: 4px solid transparent; /* Naya border bottom mein */
    }

    .sidebar a:hover { 
        background: #334155; 
        color: white; 
        border-bottom: 4px solid #6366f1; /* Bottom border on hover */
        border-left: 0;
        padding-left: 15px;      /* Extra padding khatam */
    }

    .logout-link { 
        color: #f87171 !important; 
        margin-left: auto;       /* Logout ko bilkul right side par bhejne ke liye */
        margin-top: 0 !important;
    }

    .logout-link:hover {
        background: #450a0a !important;
    }

    /* Horizontal line ko navbar mein hide kar dete hain */
    hr { display: none; }
</style>

<div class="sidebar">
    <h3>CMS PANEL</h3>
    
   
    <?php if($_SESSION['user_role'] == 'admins'): ?>
        <a href="/COLLEGE_SYSTEM/dashboards/manage_students.php">👨‍🎓 Students</a>
        <a href="/COLLEGE_SYSTEM/dashboards/manage_teachers.php">👨‍🏫 Teachers</a>
        <a href="/COLLEGE_SYSTEM/dashboards/manage_parents.php">👪 Parents</a>
        <a href="/COLLEGE_SYSTEM/dashboards/assign_subject.php">Assign Teacher Courses</a>
        <a href="manage_admins.php" class="nav-link">
    <i class="fa fa-user-shield"></i> Manage Admins
</a>
        <a href="/COLLEGE_SYSTEM/dashboards/settings.php">⚙️ Settings</a>

    <?php elseif($_SESSION['user_role'] == 'students'): ?>
       <a href="/COLLEGE_SYSTEM/dashboards/my_courses.php">📚 My Courses</a>
    <a href="/COLLEGE_SYSTEM/dashboards/view_attendance.php">✅ Attendance</a>
    <a href="/COLLEGE_SYSTEM/dashboards/view_results.php">📊 My Grades</a>
    <a href="/COLLEGE_SYSTEM/dashboards/student_profile.php" class="nav-link">👤 My Profile</a>

    <?php elseif($_SESSION['user_role'] == 'teachers'): ?>
        <a href="/COLLEGE_SYSTEM/dashboards/mark_attendance.php">✅ Attendance</a>
        <a href="/COLLEGE_SYSTEM/dashboards/manage_marks.php">📊 Marks</a>
        <a href="/COLLEGE_SYSTEM/dashboards/teacher_courses.php">📚 Courses</a>
        <a href="/COLLEGE_SYSTEM/dashboards/class_list.php">👥 Class List</a>
       <a href="/COLLEGE_SYSTEM/dashboards/apply_leave.php" class="nav-link">🍂Apply Leave</a>

        <a href="/COLLEGE_SYSTEM/dashboards/teacher_profile.php" class="nav-link">👤 My Profile</a>
        <a href="/COLLEGE_SYSTEM/dashboards/teacher_notices.php" class="nav-link">📢Manage Notice</a>
        
    <?php endif; ?>

    <a href="/COLLEGE_SYSTEM/logout.php" class="logout-link">🚪 Logout</a>
</div>