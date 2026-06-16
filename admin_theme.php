<style>
    :root {
        --primary: #2563eb;
        --primary-dark: #1e40af;
        --bg-canvas: #f8fafc;
        --text-main: #0f172a;
        --text-muted: #64748b;
        --sidebar-width: 260px;
        --transition: all 0.25s ease;
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        background-color: var(--bg-canvas);
        color: var(--text-main);
        overflow-x: hidden;
    }

    /* Fixed Left Sidebar Module UI */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: var(--sidebar-width);
        height: 100vh;
        background-color: #ffffff;
        border-right: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        z-index: 100;
        transition: var(--transition);
    }

    .sidebar-brand {
        padding: 24px;
        font-size: 20px;
        font-weight: 700;
        color: var(--primary-dark);
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .sidebar-menu {
        list-style: none;
        padding: 24px 16px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .sidebar-item a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        color: var(--text-muted);
        text-decoration: none;
        font-weight: 500;
        border-radius: 8px;
        transition: var(--transition);
    }

    .sidebar-item a:hover, .sidebar-item.active a {
        background-color: #eff6ff;
        color: var(--primary);
    }

    /* Fixed Top Navbar Module UI */
    .navbar {
        position: fixed;
        top: 0;
        left: var(--sidebar-width);
        right: 0;
        height: 75px;
        background-color: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 32px;
        z-index: 90;
    }

    .navbar h2 {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-main);
    }

    .navbar-user {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .user-avatar {
        width: 38px;
        height: 38px;
        background-color: #eff6ff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        color: var(--primary);
    }

    .logout-btn {
        background-color: #f1f5f9;
        color: #64748b;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        font-size: 13px;
        transition: var(--transition);
    }

    .logout-btn:hover {
        background-color: #fee2e2;
        color: #ef4444;
    }

    /* Core Application Content Framing Box */
    .main-content {
        margin-left: var(--sidebar-width);
        padding: 105px 32px 50px 32px;
        min-height: 100vh;
    }

    /* Responsive Presentation Grids */
    .metric-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        margin-bottom: 32px;
    }

    .metric-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    }

    .metric-info h3 {
        font-size: 12px;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
    }

    .metric-info p {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-main);
    }

    .metric-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .icon-students { background-color: #eff6ff; color: #2563eb; }
    .icon-teachers { background-color: #f0fdf4; color: #16a34a; }
    .icon-leaves { background-color: #fff7ed; color: #ea580c; }
    .icon-notices { background-color: #faf5ff; color: #9333ea; }

    /* Layout Splits for Workspace Modules */
    .dashboard-split {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
    }

    .panel-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    }

    .panel-header {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }

    .panel-header h3 {
        font-size: 16px;
        font-weight: 600;
    }

    /* Premium Data Presentational Tables */
    .custom-table {
        width: 100%;
        border-collapse: collapse;
    }

    .custom-table th {
        padding: 12px 16px;
        background-color: #f8fafc;
        color: var(--text-muted);
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
    }

    .custom-table td {
        padding: 16px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 14px;
    }

    .status-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    .status-pending { background-color: #fef3c7; color: #d97706; }

    .notice-item {
        padding: 14px;
        border-left: 4px solid var(--primary);
        background-color: #f8fafc;
        border-radius: 0 8px 8px 0;
        margin-bottom: 12px;
    }
    .notice-item h4 { font-size: 14px; margin-bottom: 4px; color: #1e293b; }
    .notice-item p { font-size: 13px; color: var(--text-muted); line-height: 1.5; }

    /* Media Layout Scaling Targets */
    @media (max-width: 1024px) {
        .metric-grid { grid-template-columns: repeat(2, 1fr); }
        .dashboard-split { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) {
        .metric-grid { grid-template-columns: 1fr; }
    }
</style>