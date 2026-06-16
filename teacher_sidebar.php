<?php
// Secure the sidebar component so it cannot be accessed directly via URL tampering
if (basename($_SERVER['PHP_SELF']) == 'teacher_sidebar.php') {
    exit('Direct menu resource linkage access is blocked.');
}

// Get the current running filename to calculate active CSS highlight markers dynamically
$current_page = basename($_SERVER['PHP_SELF']);
?>
<style>
    .teacher-sidebar {
        width: var(--sidebar-width, 260px);
        background: #1e1e2f; /* Deep dark professional slate theme */
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        color: #ffffff;
        box-shadow: 4px 0 15px rgba(0, 0, 0, 0.05);
        z-index: 1000;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
    }

    .ts-brand-box {
        padding: 24px;
        font-size: 18px;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #ffffff;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .ts-menu-wrapper {
        padding: 20px 14px;
        list-style: none;
        margin: 0;
        overflow-y: auto;
        flex-grow: 1;
    }

    .ts-menu-wrapper li {
        margin-bottom: 4px;
    }

    .ts-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        color: #94a3b8;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    .ts-link i {
        font-size: 16px;
        width: 20px;
        text-align: center;
        transition: transform 0.2s;
    }

    .ts-link:hover {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.03);
    }

    .ts-link:hover i {
        transform: scale(1.1);
    }

    /* Active navigation indicator logic class */
    .sidebar-item.active .ts-link {
        color: #ffffff;
        background: var(--primary-brand, #2563eb);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    }

    .sidebar-item.active .ts-link i {
        color: #ffffff;
    }
</style>

<div class="teacher-sidebar" id="teacherSidebarLayout">
    <div class="ts-brand-box">
        <i class="fa-solid fa-graduation-cap" style="color: var(--primary-brand, #2563eb);"></i>
        <span>Faculty Portal</span>
    </div>

    <ul class="ts-menu-wrapper">
        <li class="sidebar-item <?php echo ($current_page == 'teacher_dashboard.php') ? 'active' : ''; ?>">
            <a href="/COLLEGE_SYSTEM/dashboards/teacher_dashboard.php" class="ts-link">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Dashboard Home</span>
            </a>
        </li>

        <li class="sidebar-item <?php echo ($current_page == 'mark_attendance.php') ? 'active' : ''; ?>">
            <a href="/COLLEGE_SYSTEM/dashboards/mark_attendance.php" class="ts-link">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Attendance</span>
            </a>
        </li>

        <li class="sidebar-item <?php echo ($current_page == 'manage_marks.php') ? 'active' : ''; ?>">
            <a href="/COLLEGE_SYSTEM/dashboards/manage_marks.php" class="ts-link">
                <i class="fa-solid fa-square-poll-vertical"></i>
                <span>Marks Registry</span>
            </a>
        </li>

        <li class="sidebar-item <?php echo ($current_page == 'teacher_courses.php') ? 'active' : ''; ?>">
            <a href="/COLLEGE_SYSTEM/dashboards/teacher_courses.php" class="ts-link">
                <i class="fa-solid fa-book-bookmark"></i>
                <span>My Courses</span>
            </a>
        </li>

        <li class="sidebar-item <?php echo ($current_page == 'class_list.php') ? 'active' : ''; ?>">
            <a href="/COLLEGE_SYSTEM/dashboards/class_list.php" class="ts-link">
                <i class="fa-solid fa-users-rectangle"></i>
                <span>Class List</span>
            </a>
        </li>

        <li class="sidebar-item <?php echo ($current_page == 'teacher_notices.php') ? 'active' : ''; ?>">
            <a href="/COLLEGE_SYSTEM/dashboards/teacher_notices.php" class="ts-link">
                <i class="fa-solid fa-bullhorn"></i>
                <span>Manage Notices</span>
            </a>
        </li>

        <li class="sidebar-item <?php echo ($current_page == 'apply_leave.php') ? 'active' : ''; ?>">
            <a href="/COLLEGE_SYSTEM/dashboards/apply_leave.php" class="ts-link">
                <i class="fa-solid fa-envelope-open-text"></i>
                <span>Apply Leave</span>
            </a>
        </li>

        <li class="sidebar-item <?php echo ($current_page == 'teacher_profile.php') ? 'active' : ''; ?>">
            <a href="/COLLEGE_SYSTEM/dashboards/teacher_profile.php" class="ts-link">
                <i class="fa-regular fa-id-card"></i>
                <span>My Profile</span>
            </a>
        </li>

        <li style="margin-top: 24px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 16px;">
            <a href="/COLLEGE_SYSTEM/logout.php" class="ts-link" style="color: #ef4444;">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <span>Secure Logout</span>
            </a>
        </li>
    </ul>
</div>