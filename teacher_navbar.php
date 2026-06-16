<?php
// Secure the component so it cannot be accessed directly via URL tampering
if (basename($_SERVER['PHP_SELF']) == 'teacher_navbar.php') {
    exit('Direct engine linkage access is blocked.');
}

// Safely access fallback greeting parameters if name session data is missing
$display_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Faculty Member';
$initial = strtoupper(substr($display_name, 0, 1));
?>
<style>
    .teacher-navbar {
        height: var(--header-height, 70px);
        background: #ffffff;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
        position: fixed;
        top: 0;
        right: 0;
        left: var(--sidebar-width, 260px);
        z-index: 999;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 30px;
        transition: all 0.3s ease;
    }

    .tn-left-meta {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Mobile Menu Drawer Toggle Switch Trigger */
    .tn-mobile-toggle {
        display: none;
        background: none;
        border: none;
        font-size: 20px;
        color: var(--text-main, #0f172a);
        cursor: pointer;
        padding: 4px;
    }

    .tn-date-badge {
        font-size: 13px;
        color: var(--text-muted, #64748b);
        background: var(--surface-canvas, #f8fafc);
        padding: 6px 12px;
        border-radius: 30px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
        border: 1px solid var(--border-color, #e2e8f0);
    }

    .tn-right-profile {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .tn-profile-card {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
    }

    .tn-avatar-circle {
        width: 38px;
        height: 38px;
        background: var(--primary-brand, #2563eb);
        color: #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.2);
    }

    .tn-meta-box {
        display: flex;
        flex-direction: column;
    }

    .tn-greeting {
        font-size: 11px;
        color: var(--text-muted, #64748b);
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    .tn-user-name {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-main, #0f172a);
    }

    /* Responsive Alignment Layout Adapters */
    @media (max-width: 1024px) {
        .teacher-navbar {
            left: 0 !important;
            padding: 0 16px;
        }
        .tn-mobile-toggle {
            display: block;
        }
        .tn-date-badge {
            display: none; /* Hide date stamp context on tiny viewports */
        }
    }
</style>

<nav class="teacher-navbar">
    <div class="tn-left-meta">
        <button class="tn-mobile-toggle" id="mobileMenuButton" onclick="toggleMobileSidebar()">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="tn-date-badge">
            <i class="fa-regular fa-calendar-days" style="color: var(--primary-brand);"></i>
            <span><?php echo date('l, d M Y'); ?></span>
        </div>
    </div>

    <div class="tn-right-profile">
        <div class="tn-profile-card">
            <div class="tn-meta-box" style="text-align: right;">
                <span class="tn-greeting">Welcome Back</span>
                <span class="tn-user-name"><?php echo htmlspecialchars($display_name); ?></span>
            </div>
            <div class="tn-avatar-circle">
                <?php echo $initial; ?>
            </div>
        </div>
    </div>
</nav>

<script>
    // Lightweight toggle engine to drop menu access inside tablet screens
    function toggleMobileSidebar() {
        const sidebar = document.getElementById('teacherSidebarLayout');
        if (sidebar) {
            if (sidebar.style.transform === 'translateX(0px)' || sidebar.classList.contains('mobile-open')) {
                sidebar.style.transform = 'translateX(-260px)';
                sidebar.classList.remove('mobile-open');
            } else {
                sidebar.style.transform = 'translateX(0px)';
                sidebar.classList.add('mobile-open');
            }
        }
    }
</script>