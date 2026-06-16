<?php
/**
 * Parent Dashboard Core Navigation Sidebar Component
 * Coordinates link tracking using your exact session routes
 */
if (basename($_SERVER['PHP_SELF']) == 'parent_sidebar.php') {
    exit('Direct menu resource linkage access is blocked.');
}

// Get the current running filename to calculate active CSS highlight markers dynamically
$current_page = basename($_SERVER['PHP_SELF']);
?>
<style>
    /* SIDEBAR SYSTEM MASTER CONTAINER */
    .parent-sidebar-container {
        width: var(--sidebar-width, 260px);
        height: 100vh;
        background: var(--secondary-accent, #0f172a);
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

    /* INSTITUTIONAL BRANDING LOGO FRAME */
    .ps-branding-box {
        height: var(--navbar-height, 70px);
        display: flex;
        align-items: center;
        padding: 0 24px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }
    
    .ps-branding-text {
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
    .ps-menu-stack {
        flex: 1;
        padding: 24px 16px;
        list-style: none;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 4px;
        overflow-y: auto;
    }

    .ps-menu-item {
        margin: 0;
        padding: 0;
    }

    .ps-link {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #94a3b8;
        text-decoration: none;
        padding: 12px 16px;
        border-radius: var(--input-radius, 8px);
        font-size: 14px;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .ps-link i {
        font-size: 16px;
        width: 20px;
        text-align: center;
        transition: transform 0.2s;
    }

    /* HOVER STATE EFFECTS */
    .ps-link:hover {
        background: rgba(255, 255, 255, 0.03);
        color: #f1f5f9;
    }

    .ps-link:hover i {
        transform: scale(1.1);
    }

    /* ACTIVE NAVIGATION HIGHLIGHT STATES */
    .ps-menu-item.active .ps-link {
        background: var(--primary-brand, #2563eb);
        color: #ffffff;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    }

    .ps-menu-item.active .ps-link i {
        color: #ffffff;
    }

    /* BOTTOM UTILITY LOGOUT CONTAINER */
    .ps-footer-actions {
        padding: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        background: rgba(0, 0, 0, 0.15);
    }

    .ps-logout-button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        background: rgba(244, 63, 94, 0.1);
        color: var(--danger-rose, #f43f5e);
        border: 1px solid rgba(244, 63, 94, 0.15);
        padding: 10px;
        border-radius: var(--input-radius, 8px);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
        box-sizing: border-box;
    }

    .ps-logout-button:hover {
        background: var(--danger-rose, #f43f5e);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(244, 63, 94, 0.15);
    }

    /* RESPONSIVE DRAWER MEDIA OVERRIDES */
    @media (max-width: 992px) {
        .parent-sidebar-container {
            transform: translateX(-100%);
        }
        .parent-sidebar-container.sidebar-open-mobile {
            transform: translateX(0);
        }
    }
</style>

<nav class="parent-sidebar-container" id="parentSidebarPanel">
    
    <div class="ps-branding-box">
        <h2 class="ps-branding-text">
            <i class="fa-solid fa-shield-heart" style="color: var(--primary-brand, #2563eb); font-size: 20px;"></i>
            <span>Parent Portal</span>
        </h2>
    </div>

    <ul class="ps-menu-stack">
        
        <li class="ps-menu-item <?php echo ($current_page == 'parent_dashboard.php') ? 'active' : ''; ?>">
            <a href="/COLLEGE_SYSTEM/dashboards/parent_dashboard.php" class="ps-link">
                <i class="fa-solid fa-chart-line"></i>
                <span>Dashboard Home</span>
            </a>
        </li>

        <li class="ps-menu-item <?php echo ($current_page == 'parent_attendance.php') ? 'active' : ''; ?>">
            <a href="/COLLEGE_SYSTEM/dashboards/parent_attendance.php" class="ps-link">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Attendance Matrix</span>
            </a>
        </li>

        <li class="ps-menu-item <?php echo ($current_page == 'parent_grades.php') ? 'active' : ''; ?>">
            <a href="/COLLEGE_SYSTEM/dashboards/parent_grades.php" class="ps-link">
                <i class="fa-solid fa-graduation-cap"></i>
                <span>Grades & Performance</span>
            </a>
        </li>

        <li class="ps-menu-item <?php echo ($current_page == 'parent_teachers.php') ? 'active' : ''; ?>">
            <a href="/COLLEGE_SYSTEM/dashboards/parent_teachers.php" class="ps-link">
                <i class="fa-solid fa-user-tie"></i>
                <span>Faculty Directory</span>
            </a>
        </li>

        <li class="ps-menu-item <?php echo ($current_page == 'messages_inbox.php' || $current_page == 'messages_chat.php') ? 'active' : ''; ?>">
            <a href="/COLLEGE_SYSTEM/dashboards/messages_inbox.php" class="ps-link d-flex align-items-center justify-content-between w-100">
                <div class="d-flex align-items-center gap-3">
                    <i class="fa-regular fa-comment-dots"></i>
                    <span>Teacher Messages</span>
                </div>
                <?php
                if (isset($_SESSION['user_id']) && isset($conn)) {
                    $sidebar_user_id = mysqli_real_escape_string($conn, $_SESSION['user_id']);
                    $unread_sql = "SELECT COUNT(m.id) AS total_unread 
                                   FROM messages m 
                                   JOIN conversations c ON m.conversation_id = c.id 
                                   WHERE c.parent_id = '$sidebar_user_id' 
                                   AND m.sender_type = 'teacher' 
                                   AND m.is_read = 0";
                    $unread_res = mysqli_query($conn, $unread_sql);
                    if ($unread_res) {
                        $unread_row = mysqli_fetch_assoc($unread_res);
                        $total_unread = $unread_row['total_unread'] ?? 0;
                        if ($total_unread > 0) {
                            echo '<span class="badge bg-danger rounded-pill px-2" style="font-size: 11px; font-weight: 700; border: 1px solid rgba(255,255,255,0.2);">' . $total_unread . '</span>';
                        }
                    }
                }
                ?>
            </a>
        </li>

        <li class="ps-menu-item <?php echo ($current_page == 'parent_notices.php') ? 'active' : ''; ?>">
            <a href="/COLLEGE_SYSTEM/dashboards/parent_notices.php" class="ps-link">
                <i class="fa-solid fa-bullhorn"></i>
                <span>Notice Announcements</span>
            </a>
        </li>

    </ul>

    <div class="ps-footer-actions">
       <a href="../logout.php" class="dropdown-item text-danger">
    <i class="fa-solid fa-right-from-bracket me-2"></i> Secure Logout
</a>
    </div>

</nav>