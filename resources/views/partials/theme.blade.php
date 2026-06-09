<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap');

    /*  CSS VARIABLES (dark default)  */
    :root {
        --bg-base: #0d1117;
        --bg-card: #161b22;
        --bg-sidebar: #0d1117;
        --border-base: rgba(255, 255, 255, .08);
        --text-primary: #f0f6fc;
        --text-secondary: #8b949e;
        --gold-400: #fbbf24;
        --gold-500: #f59e0b;
    }

    /*  LIGHT OVERRIDE  */
    html.light {
        --bg-base: #f1f5f9;
        --bg-card: #ffffff;
        --bg-sidebar: #1e293b;
        --border-base: rgba(0, 0, 0, .1);
        --text-primary: #0f172a;
        --text-secondary: #1e293b;
    }

    /*  BASE  */
    body {
        background: var(--bg-base);
        color: var(--text-primary);
        font-family: 'Inter', sans-serif;
        min-height: 100vh;
    }

    /*  SIDEBAR  */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 220px;
        height: 100vh;
        background: var(--bg-sidebar);
        border-right: 1px solid var(--border-base);
        z-index: 50;
        display: flex;
        flex-direction: column;
        transition: transform .25s ease;
    }

    .sidebar-logo {
        padding: 20px 16px;
        border-bottom: 1px solid var(--border-base);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .sidebar-logo .icon {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, #16a34a, #22c55e);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .sidebar-logo .brand {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: 15px;
        color: var(--text-primary);
        line-height: 1.1;
    }

    .sidebar-logo .brand-sub {
        font-size: 10px;
        color: #94a3b8;
        font-weight: 500;
    }

    html.light .sidebar-logo .brand-sub {
        color: #94a3b8;
    }

    html.light .sidebar-logo .brand {
        color: #f1f5f9;
    }

    .sidebar-nav {
        flex: 1;
        padding: 12px 10px;
        overflow-y: auto;
    }

    .nav-section {
        font-size: 10px;
        font-weight: 600;
        color: #6e7681;
        text-transform: uppercase;
        letter-spacing: .08em;
        padding: 12px 8px 6px;
    }

    .nav-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 12px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 500;
        color: #c9d1d9;
        text-decoration: none;
        transition: all .18s;
        margin-bottom: 2px;
    }

    .nav-item:hover {
        background: rgba(255, 255, 255, .08);
        color: #ffffff;
    }

    .nav-item.active {
        background: rgba(245, 158, 11, .12);
        color: var(--gold-400);
        font-weight: 600;
    }

    html.light .nav-item {
        color: #cbd5e1;
    }

    html.light .nav-item:hover {
        background: rgba(255, 255, 255, .08);
        color: #ffffff;
    }

    html.light .nav-section {
        color: #94a3b8;
    }

    html.light .nav-item.active {
        background: rgba(245, 158, 11, .15);
        color: var(--gold-400);
    }

    .nav-item svg {
        flex-shrink: 0;
    }

    .sidebar-footer {
        padding: 12px 10px;
        border-top: 1px solid var(--border-base);
    }

    .sidebar-footer .nav-item {
        color: #c9d1d9;
    }

    html.light .sidebar-footer .nav-item {
        color: #cbd5e1;
    }

    /*  MAIN CONTENT  */
    .main-content {
        margin-left: 220px;
        min-height: 100vh;
        transition: margin-left .25s ease;
    }

    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.open {
            transform: translateX(0);
        }

        .main-content {
            margin-left: 0;
        }
    }

    /*  TOPBAR  */
    .topbar {
        background: var(--bg-base);
        border-bottom: 1px solid var(--border-base);
        position: sticky;
        top: 0;
        z-index: 40;
    }

    html.light .topbar {
        background: var(--bg-card);
    }

    /*  INPUT FIELD  */
    .input-field {
        width: 100%;
        background: rgba(255, 255, 255, .05);
        border: 1px solid var(--border-base);
        border-radius: 10px;
        padding: 10px 14px;
        color: var(--text-primary);
        font-size: .875rem;
        font-family: 'Inter', sans-serif;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .input-field:focus {
        border-color: rgba(245, 158, 11, .4);
        box-shadow: 0 0 0 3px rgba(245, 158, 11, .06);
    }

    html.light .input-field {
        background: #f8fafc;
        border-color: #e2e8f0;
        color: #0f172a;
    }

    html.light .input-field:focus {
        border-color: rgba(245, 158, 11, .5);
        background: #fffbeb;
    }

    html.light .input-field option {
        background: #ffffff;
        color: #0f172a;
    }

    /*  MODAL  */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .7);
        z-index: 100;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        backdrop-filter: blur(4px);
    }

    .modal-box {
        background: var(--bg-card);
        border: 1px solid var(--border-base);
        border-radius: 20px;
        width: 100%;
        overflow: hidden;
    }

    html.light .modal-box {
        background: #ffffff;
        border-color: #e2e8f0;
    }

    /*  UTILS  */
    .text-white {
        color: var(--text-primary) !important;
    }

    .text-gray-400 {
        color: #a0aec0 !important;
    }

    .text-gray-500 {
        color: #a0aec0 !important;
    }

    html.light .text-white {
        color: #0f172a !important;
    }

    html.light .text-gray-400 {
        color: #374151 !important;
    }

    html.light .text-gray-500 {
        color: #374151 !important;
    }

    html.light .meja-nonaktif {
        background: linear-gradient(135deg, #475569, #64748b) !important;
    }

    html.light .pos-left,
    html.light .pos-right {
        background: #ffffff;
    }

    html.light .barang-card {
        background: #f8fafc;
        border-color: #e2e8f0;
    }

    html.light .barang-card:hover {
        background: rgba(245, 158, 11, .06);
        border-color: rgba(245, 158, 11, .4);
    }
</style>
