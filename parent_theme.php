<?php
/**
 * Parent Dashboard UI Master Theme Configuration
 * Establishes consistent SaaS-style visual rules across the portal workspace
 */
if (basename($_SERVER['PHP_SELF']) == 'parent_theme.php') {
    exit('Direct stylesheet resource linkage access is blocked.');
}
?>
<style>
    :root {
        /* Academic Blue Branding & Accents */
        --primary-brand: #2563eb;       /* Vibrant Academic Blue */
        --primary-hover: #1d4ed8;       /* Deep Accent Interactive Blue */
        --secondary-accent: #0f172a;    /* Premium Slate/Dark Sidebar background */
        --surface-card: #ffffff;        /* Crisp white card structures */
        --bg-workspace: #f8fafc;        /* Soft gray neutral platform backdrop */
        
        /* Typography Scale & Palette */
        --text-main: #1e293b;           /* High contrast slate text for readability */
        --text-muted: #64748b;          /* Soft secondary gray for labels and dates */
        --border-color: #e2e8f0;        /* Grid border definition lines */
        
        /* Functional Safety Notifications */
        --success-emerald: #10b981;    /* For healthy attendance and passing grades */
        --danger-rose: #f43f5e;         /* For absences or alert status warnings */
        --warning-amber: #f59e0b;       /* For pending actions or review items */

        /* Layout Geometry & Grid Sizing Rules */
        --sidebar-width: 260px;
        --navbar-height: 70px;
        --card-radius: 12px;
        --input-radius: 8px;
        --premium-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    }

    /* Core Baseline Body Reset Styles */
    body {
        margin: 0;
        padding: 0;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        background-color: var(--bg-workspace);
        color: var(--text-main);
        -webkit-font-smoothing: antialiased;
        overflow-x: hidden;
    }

    /* Global Dashboard Workspace Shell Wrap Wrapper */
    .parent-main-wrapper {
        min-height: 100vh;
        margin-left: var(--sidebar-width);
        padding: 40px;
        padding-top: calc(var(--navbar-height) + 30px);
        box-sizing: border-box;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Scrollbar Optimization for Clean Panels */
    ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    ::-webkit-scrollbar-track {
        background: transparent;
    }
    ::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Responsive Handling for Wrapper Viewports */
    @media (max-width: 992px) {
        .parent-main-wrapper {
            margin-left: 0;
            padding: 20px;
            padding-top: calc(var(--navbar-height) + 20px);
        }
    }
</style>