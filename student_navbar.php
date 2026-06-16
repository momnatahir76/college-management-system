<?php
/**
 * Student Dashboard Core Top Navbar Component
 * Integrates directly with active student session records
 */

// Safe-fallbacks for display elements if session variables aren't fully synchronized yet
$session_student_name = $_SESSION['user_name'] ?? 'Student Learner';
$session_student_role = $_SESSION['user_role'] ?? 'Student';
?>
<style>
    /* MAIN PLATFORM NAV ENGINE OVERLAYS */
    .student-navbar-header {
        height: var(--navbar-height);
        background: #ffffff;
        border-bottom: 1px solid var(--border-color);
        position: sticky;
        top: 0;
        margin-left: var(--sidebar-width);
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 32px;
        z-index: 1030;
        box-sizing: border-box;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* LEFT CONTROLS CONTAINER GRID */
    .nav-left-control-box {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .mobile-hamburger-toggle {
        display: none;
        background: #f1f5f9;
        border: 1px solid var(--border-color);
        color: var(--text-main);
        font-size: 18px;
        padding: 8px 12px;
        border-radius: var(--input-radius);
        cursor: pointer;
        transition: all 0.2s;
    }
    .mobile-hamburger-toggle:hover {
        background: #e2e8f0;
        color: var(--primary-brand);
    }

    .nav-academic-term-label {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-muted);
        background: #f8fafc;
        border: 1px solid var(--border-color);
        padding: 6px 14px;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    /* RIGHT METADATA DISPATCH CLUSTER */
    .nav-right-identity-cluster {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .student-profile-badge-pill {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 6px 12px;
        border-radius: 50px;
        background: #f8fafc;
        border: 1px solid var(--border-color);
    }

    .avatar-placeholder-circle {
        width: 32px;
        height: 32px;
        background: rgba(37, 99, 235, 0.1);
        color: var(--primary-brand);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 13px;
    }

    .identity-meta-details {
        display: flex;
        flex-direction: column;
    }
    .identity-meta-details .student-label-name {
        font-size: 13px;
        font-weight: 700;
        color: var(--text-main);
        line-height: 1.2;
    }
    .identity-meta-details .student-sub-role {
        font-size: 11px;
        color: var(--text-muted);
        font-weight: 500;
        margin-top: 1px;
        text-transform: uppercase;
        letter-spacing: 0.25px;
    }

    /* RESPONSIVE LAYOUT HEIGHT MEDIA BREAKPOINTS */
    @media (max-width: 992px) {
        .student-navbar-header {
            margin-left: 0 !important;
            padding: 0 16px !important;
        }
        .mobile-hamburger-toggle {
            display: block;
        }
    }
</style>

<header class="student-navbar-header">
    
    <div class="nav-left-control-box">
        <button class="mobile-hamburger-toggle" id="mobileSidebarTrigger" onclick="toggleMobileSidebar()">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="nav-academic-term-label">
            <i class="fa-solid fa-clock-three" style="color: var(--primary-brand);"></i>
            <span>Active Academic Session Portal</span>
        </div>
    </div>

    <div class="nav-right-identity-cluster">
        
        <div class="student-profile-badge-pill">
            <div class="avatar-placeholder-circle">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
            <div class="identity-meta-details">
                <span class="student-label-name"><?php echo htmlspecialchars($session_student_name); ?></span>
                <span class="student-sub-role"><?php echo htmlspecialchars($session_student_role); ?> Portal</span>
            </div>
        </div>

    </div>

</header>

<script>
    /**
     * Toggles layout visibility responsive sidebar panels for mobile screen metrics
     */
    function toggleMobileSidebar() {
        const sidebar = document.getElementById('studentSidebarPanel');
        if (sidebar) {
            sidebar.classList.toggle('sidebar-open-mobile');
        }
    }

    // Dismiss sidebar when clicking outside on mobile views
    document.addEventListener('click', function(event) {
        const sidebar = document.getElementById('studentSidebarPanel');
        const trigger = document.getElementById('mobileSidebarTrigger');
        
        if (window.innerWidth <= 992 && sidebar && sidebar.classList.contains('sidebar-open-mobile')) {
            if (!sidebar.contains(event.target) && !trigger.contains(event.target)) {
                sidebar.classList.remove('sidebar-open-mobile');
            }
        }
    });
</script>