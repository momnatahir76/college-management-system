<?php
/**
 * Parent Dashboard Universal Top Navbar Component
 * Handles layout toggle handlers and profile display matrices
 */
if (basename($_SERVER['PHP_SELF']) == 'parent_navbar.php') {
    exit('Direct navigation header resource linkage access is blocked.');
}
?>
<style>
    /* MASTER REGISTRATION SYSTEM TOP NAVBAR CONTAINER */
    .parent-navbar-header {
        position: fixed;
        top: 0;
        right: 0;
        left: var(--sidebar-width, 260px);
        height: var(--navbar-height, 70px);
        background: #ffffff;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 40px;
        z-index: 1030;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.03);
        transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-sizing: border-box;
    }

    /* MOBILE DRAW TRIGGER OVERRIDES */
    .pn-mobile-toggle-btn {
        display: none;
        background: none;
        border: none;
        color: var(--text-main, #1e293b);
        font-size: 20px;
        cursor: pointer;
        padding: 8px;
        border-radius: var(--input-radius, 8px);
        transition: background 0.2s;
        align-items: center;
        justify-content: center;
    }

    .pn-mobile-toggle-btn:hover {
        background: var(--bg-workspace, #f8fafc);
    }

    /* DESKTOP CONTEXT CONTEXT INFORMATION DISPLAY */
    .pn-context-display {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 500;
        color: var(--text-muted, #64748b);
    }

    .pn-context-pill {
        background: rgba(37, 99, 235, 0.08);
        color: var(--primary-brand, #2563eb);
        padding: 4px 10px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
    }

    /* RIGHT ALIGNED USER METRIC PROFILE LAYOUT */
    .pn-profile-cluster {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .pn-profile-info-box {
        text-align: right;
    }

    .pn-profile-username {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--text-main, #1e293b);
        line-height: 1.2;
    }

    .pn-profile-role-tag {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: var(--text-muted, #64748b);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 2px;
    }

    .pn-profile-avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #f1f5f9;
        border: 2px solid var(--border-color, #e2e8f0);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-muted, #64748b);
        font-size: 16px;
    }

    /* RESPONSIVE LAYOUT BREAKPOINTS FOR TOP BANNER INTERFACES */
    @media (max-width: 992px) {
        .parent-navbar-header {
            left: 0;
            padding: 0 20px;
        }
        .pn-mobile-toggle-btn {
            display: inline-flex;
        }
        .pn-context-display {
            display: none; /* Hide auxiliary text framing on tight mobile displays */
        }
    }
</style>

<header class="parent-navbar-header">
    
    <button class="pn-mobile-toggle-btn" id="parentMobileDrawerTrigger" aria-label="Toggle Navigation Drawer">
        <i class="fa-solid fa-bars-staggered"></i>
    </button>

    <div class="pn-context-display">
        <i class="fa-regular fa-folder-open"></i>
        <span>Portal Environment Scope:</span>
        <span class="pn-context-pill">Parent Security Workspace</span>
    </div>

    <div class="pn-profile-cluster">
        <div class="pn-profile-info-box">
            <span class="pn-profile-username">
                <?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Portal Parent'; ?>
            </span>
            <span class="pn-profile-role-tag">Family Monitor Account</span>
        </div>
        <div class="pn-profile-avatar-circle">
            <i class="fa-solid fa-user-shield"></i>
        </div>
    </div>

</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mobileTrigger = document.getElementById('parentMobileDrawerTrigger');
        const sidebarPanel = document.getElementById('parentSidebarPanel');

        if (mobileTrigger && sidebarPanel) {
            mobileTrigger.addEventListener('click', function(e) {
                e.stopPropagation();
                sidebarPanel.classList.toggle('sidebar-open-mobile');
            });

            // Tap anywhere on the workspace outer layout frame to close panel drawer handles 
            document.addEventListener('click', function(e) {
                if (!sidebarPanel.contains(e.target) && e.target !== mobileTrigger) {
                    sidebarPanel.classList.remove('sidebar-open-mobile');
                }
            });
        }
    });
</script>