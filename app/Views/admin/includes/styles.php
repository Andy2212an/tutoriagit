<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Roboto', sans-serif;
        background-color: #f5f6fa;
    }

    /* Sidebar */
    .sidebar {
        position: fixed;
        left: 0;
        top: 0;
        height: 100vh;
        width: 260px;
        background: linear-gradient(180deg, #991B1B 0%, #7C1111 100%);
        color: white;
        padding: 0;
        z-index: 1000;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
        overflow-y: auto;
    }

    .sidebar-header {
        padding: 25px 20px;
        background: rgba(255,255,255,0.1);
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .sidebar-header h3 {
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        color: white;
    }

    .sidebar-header .subtitle {
        font-size: 12px;
        opacity: 0.8;
        margin-top: 5px;
    }

    .sidebar-menu {
        list-style: none;
        padding: 20px 0;
        margin: 0;
    }

    .sidebar-menu li {
        margin-bottom: 5px;
    }

    .sidebar-menu a {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        transition: all 0.3s;
        font-size: 15px;
    }

    .sidebar-menu a:hover {
        background: rgba(255,255,255,0.1);
        color: white;
        padding-left: 25px;
    }

    .sidebar-menu a.active {
        background: rgba(255,255,255,0.2);
        color: white;
        border-left: 3px solid white;
    }

    .sidebar-menu i {
        margin-right: 15px;
        font-size: 18px;
        width: 20px;
        text-align: center;
    }

    .sidebar-footer {
        position: absolute;
        bottom: 0;
        width: 100%;
        padding: 20px;
        background: rgba(0,0,0,0.1);
    }

    /* Main Content */
    .main-content {
        margin-left: 260px;
        min-height: 100vh;
        padding: 30px;
    }

    /* Card Styles */
    .card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .table thead th {
        background-color: #f8f9fa;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 0.5px;
    }

    /* Sidebar Overlay */
    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 999;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s;
        }

        .sidebar.active {
            transform: translateX(0);
        }

        .main-content {
            margin-left: 0;
        }

        .sidebar-overlay.active {
            display: block;
        }
    }
</style>
