<?php
// Prevent unauthorized layout engine resource exposure
if (basename($_SERVER['PHP_SELF']) == 'teacher_theme.php') {
    exit('Direct engine linkage access is blocked.');
}
?>
<style>
    :root {
        /* Academic Blue SaaS Palette Tokens */
        --primary-brand: #2563eb;
        --primary-hover: #1d4ed8;
        --surface-canvas: #f8fafc;
        --surface-card: #ffffff;
        --border-color: #e2e8f0;
        
        /* Typography Contrast Channels */
        --text-main: #0f172a;
        --text-muted: #64748b;
        
        /* Contextual Status Tokens */
        --status-success: #10b981;
        --status-warning: #f59e0b;
        --status-danger: #ef4444;
        
        /* Grid Layout Metric Anchors */
        --sidebar-width: 260px;
        --header-height: 70px;
        --card-radius: 12px;
        --input-radius: 8px;
    }

    /* Core Reset Rules */
    body {
        margin: 0;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        background-color: var(--surface-canvas);
        color: var(--text-main);
        -webkit-font-smoothing: antialiased;
        overflow-x: hidden;
    }

    /* Primary Fluid Responsive Content Space Container System */
    .teacher-main-wrapper {
        margin-left: var(--sidebar-width);
        padding-top: calc(var(--header-height) + 30px);
        padding-left: 30px;
        padding-right: 30px;
        padding-bottom: 40px;
        min-height: 100vh;
        box-sizing: border-box;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Modern Floating Dashboard Grid Component Surfaces */
    .dashboard-panel-card {
        background: var(--surface-card);
        border: 1px solid var(--border-color);
        border-radius: var(--card-radius);
        padding: 24px;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px -1px rgba(0, 0, 0, 0.05);
        margin-bottom: 24px;
        box-sizing: border-box;
        width: 100%;
    }

    /* Custom App Scrollbar Experience for Data-Dense Tables */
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

    /* Responsive Viewport Grid Compression Breakpoints */
    @media (max-width: 1024px) {
        .teacher-main-wrapper {
            margin-left: 0 !important;
            padding-left: 16px;
            padding-right: 16px;
        }
    }
</style>