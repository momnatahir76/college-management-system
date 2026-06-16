<?php
/**
 * Student Dashboard Core Sidebar Component
 * Coordinates link tracking using your exact session routes
 */
$current_page = basename($_SERVER['PHP_SELF']);
?>
<style>
    /* SIDEBAR SYSTEM MASTER OVERLAYS */
    .student-sidebar-container {
        width: var(--sidebar-width);
        height: 100vh;
        background: var(--secondary-accent);
        position: fixed;
        top: 0;
        left: 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        z-index: 1040;
        border-right: 1px solid rgba(255, 255, 255, 0.05);
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* INSTITUTIONAL ACADEMIC LOGO FRAME */
    .sidebar-branding-box {
        height: var(--navbar-height);
        display: flex;
        align-items: center;
        padding: 0 24px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }
    .branding-logo-text {
        color: #ffffff;
        font-size: 16px;
        font-weight: 800;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        text-transform: uppercase;
    }

    /* ACTION LINKS NAVIGATION STACK */
    .sidebar-links-stack {
        flex: 1;
        padding: 24px 16px;
        list-style: none;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 6px;
        overflow-y: auto;
    }

    .sidebar-link-item {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #94a3b8;
        text-decoration: none;
        padding: 12px 16px;
        border-radius: var(--input-radius);
        font-size: 14px;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    /* HOVER AND CURRENT LAYER TRACKING STATES */
    .sidebar-link-item:hover {
        background: rgba(255, 255, 255, 0.03);
        color: #f1f5f9;
    }

    .sidebar-link-item.link-active {
        background: var(--primary-brand);
        color: #ffffff;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
    }

    /* BOTTOM UTILITY USER PLATFORM CONTAINER */
    .sidebar-footer-profile {
        padding: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        background: rgba(0, 0, 0, 0.15);
    }

    .footer-action-logout {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        background: rgba(244, 63, 94, 0.1);
        color: var(--danger-rose);
        border: 1px solid rgba(244, 63, 94, 0.15);
        padding: 10px;
        border-radius: var(--input-radius);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
    }
    .footer-action-logout:hover {
        background: var(--danger-rose);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(244, 63, 94, 0.15);
    }

    /* RESPONSIVE COLLAPSIBLE MEDIA OVERRIDES */
    @media (max-width: 992px) {
        .student-sidebar-container {
            transform: translateX(-100%);
        }
        .student-sidebar-container.sidebar-open-mobile {
            transform: translateX(0);
        }
    }
</style>

<nav class="student-sidebar-container" id="studentSidebarPanel">
    
    <div class="sidebar-branding-box">
        <h2 class="branding-logo-text">
            <i class="fa-solid fa-graduation-cap" style="color: var(--primary-brand); font-size: 20px;"></i>
            <span>Portal Campus</span>
        </h2>
    </div>

    <div class="sidebar-links-stack">
        
        <a href="/COLLEGE_SYSTEM/dashboards/student_dashboard.php" 
           class="sidebar-link-item <?php echo ($current_page == 'student_dashboard.php') ? 'link-active' : ''; ?>">
            <i class="fa-solid fa-grid-2" style="width: 20px;"></i>
            <span>Dashboard Home</span>
        </a>

        <a href="/COLLEGE_SYSTEM/dashboards/my_courses.php" 
           class="sidebar-link-item <?php echo ($current_page == 'my_courses.php') ? 'link-active' : ''; ?>">
            <i class="fa-solid fa-book-open" style="width: 20px;"></i>
            <span>My Courses</span>
        </a>

        <a href="/COLLEGE_SYSTEM/dashboards/view_attendance.php" 
           class="sidebar-link-item <?php echo ($current_page == 'view_attendance.php') ? 'link-active' : ''; ?>">
            <i class="fa-solid fa-calendar-check" style="width: 20px;"></i>
            <span>Attendance Status</span>
        </a>

        <a href="/COLLEGE_SYSTEM/dashboards/view_results.php" 
           class="sidebar-link-item <?php echo ($current_page == 'view_results.php') ? 'link-active' : ''; ?>">
            <i class="fa-solid fa-chart-user" style="width: 20px;"></i>
            <span>My Grades Ledger</span>
        </a>

        <a href="/COLLEGE_SYSTEM/dashboards/student_profile.php" 
           class="sidebar-link-item <?php echo ($current_page == 'student_profile.php') ? 'link-active' : ''; ?>">
            <i class="fa-solid fa-user-gear" style="width: 20px;"></i>
            <span>My Profile Workspace</span>
        </a>

    </div>

    <div class="sidebar-footer-profile">
        <a href="/COLLEGE_SYSTEM/logout.php" class="footer-action-logout">
            <i class="fa-solid fa-power-off"></i>
            <span>Log Out Account</span>
        </a>
    </div>

</nav>