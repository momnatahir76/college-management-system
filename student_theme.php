<?php
/**
 * Student Dashboard Unified UI Theme System
 * Applied to the Core PHP Student Workspace Framework
 */
?>
<style>
    /* SYSTEM STYLE VARIABLE ARRAYS */
    :root {
        /* Academic Palette Grid */
        --primary-brand: #2563eb;       /* Deep Academic Blue */
        --primary-hover: #1d4ed8;       /* Darker tone focus state */
        --secondary-accent: #0f172a;    /* Dark slate typography canvas */
        --bg-workspace: #f8fafc;        /* Soft neutral page background */
        --surface-card: #ffffff;        /* Pure white component panels */
        
        /* Status Feedback Contexts */
        --success-emerald: #10b981;    /* Safe boundaries, checked state */
        --warning-amber: #f59e0b;      /* Pending actions warning */
        --danger-rose: #f43f5e;        /* Alert status drops */
        
        /* Typography Scale Engine */
        --text-main: #1e293b;           /* Default primary copy readable space */
        --text-muted: #64748b;          /* Secondary metadata labels */
        --border-color: #e2e8f0;        /* Card hairline layouts and rules */
        
        /* Layout Framework Bounds */
        --sidebar-width: 260px;
        --navbar-height: 70px;
        --card-radius: 16px;
        --input-radius: 10px;
    }

    /* GLOBAL SYSTEM RESET OVERRIDES */
    body {
        background-color: var(--bg-workspace) !important;
        color: var(--text-main) !important;
        font-family: 'Inter', system-ui, -apple-system, sans-serif !important;
        margin: 0;
        padding: 0;
        min-height: 100vh;
        overflow-x: hidden;
    }

    /* SHARED WORKSPACE WRAPPER SHEET */
    .student-main-wrapper {
        min-height: calc(100vh - var(--navbar-height));
        margin-left: var(--sidebar-width);
        padding: 40px 32px;
        box-sizing: border-box;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* PREMIUM EMBEDDED COMPONENT HOVER INTERACTION PACKS */
    .premium-hover-effect {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .premium-hover-effect:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.04), 0 4px 6px -2px rgba(15, 23, 42, 0.02);
    }

    /* CUSTOM ENGINE SCROLLBARS FOR CHAT PANELS AND DATA GRIDS */
    ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    ::-webkit-scrollbar-track {
        background: transparent;
    }
    ::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* RESPONSIVE LAYOUT TRANSITION BREAKPOINTS */
    @media (max-width: 992px) {
        .student-main-wrapper {
            margin-left: 0 !important;
            padding: 24px 16px !important;
        }
    }
</style>