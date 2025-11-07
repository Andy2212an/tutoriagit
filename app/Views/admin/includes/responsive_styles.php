<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Roboto', sans-serif;
        background-color: #f5f6fa;
        overflow-x: hidden;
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
        transition: all 0.3s;
        z-index: 1000;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
    }

    .sidebar-header {
        padding: 25px 20px;
        background: rgba(255,255,255,0.1);
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .sidebar-logo {
        width: 60px;
        height: 60px;
        margin: 0 auto 15px;
        display: block;
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
        border-radius: 50%;
        object-fit: cover;
    }

    .sidebar-header h3 {
        font-size: 18px;
        font-weight: 700;
        margin: 0;
        color: white;
        text-align: center;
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
        height: calc(100vh - 240px);
        overflow-y: auto;
        overflow-x: hidden;
    }

    .sidebar-menu::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar-menu::-webkit-scrollbar-track {
        background: rgba(255,255,255,0.1);
    }

    .sidebar-menu::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.3);
        border-radius: 3px;
    }

    .sidebar-menu::-webkit-scrollbar-thumb:hover {
        background: rgba(255,255,255,0.5);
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
        transition: all 0.3s;
    }

    /* Header */
    .header {
        background: white;
        padding: 15px 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .header-left h4 {
        margin: 0;
        font-size: 24px;
        font-weight: 500;
        color: #2c3e50;
    }

    .header-left p {
        margin: 0;
        font-size: 14px;
        color: #7f8c8d;
    }

    .header-right {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .user-profile {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 15px;
        background: #f8f9fa;
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .user-profile:hover {
        background: #e9ecef;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #991B1B 0%, #DC2626 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 16px;
    }

    .user-info h6 {
        margin: 0;
        font-size: 14px;
        font-weight: 500;
        color: #2c3e50;
    }

    .user-info span {
        font-size: 12px;
        color: #7f8c8d;
    }

    /* Dashboard Content */
    .dashboard-content {
        padding: 30px;
    }

    /* Table */
    .custom-table {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        margin-top: 20px;
    }

    .custom-table h5 {
        margin-bottom: 20px;
        font-size: 18px;
        font-weight: 600;
        color: #2c3e50;
    }

    .table {
        margin-bottom: 0;
    }

    .table thead th {
        background: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
        color: #495057;
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 15px;
    }

    .table tbody td {
        padding: 15px;
        vertical-align: middle;
        font-size: 14px;
    }

    /* Card */
    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    /* Toggle Button */
    .menu-toggle {
        display: none;
        background: #991B1B;
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 20px;
        transition: all 0.3s;
    }

    .menu-toggle:hover {
        background: #7C1111;
    }

    /* Overlay para móvil */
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

    .sidebar-overlay.active {
        display: block;
    }

    /* ========================================
       🔹 RESPONSIVE DESIGN - MEDIA QUERIES
       ======================================== */

    /* 📱 Móviles (max-width: 576px) */
    @media (max-width: 576px) {
        /* Sidebar */
        .sidebar {
            transform: translateX(-100%);
            width: 280px !important;
        }

        .sidebar.active {
            transform: translateX(0);
        }

        /* Main Content */
        .main-content {
            margin-left: 0 !important;
        }

        .menu-toggle {
            display: block;
        }

        /* Cards y Tablas */
        .card {
            margin-bottom: 15px;
        }

        .card-body {
            padding: 15px !important;
        }

        .table-responsive {
            font-size: 13px;
        }

        .table th,
        .table td {
            padding: 8px 5px !important;
            font-size: 13px;
        }

        .table-image {
            width: 60px !important;
            height: 45px !important;
        }

        /* Botones */
        .btn {
            padding: 8px 12px !important;
            font-size: 13px !important;
        }

        .btn-sm {
            padding: 5px 8px !important;
            font-size: 12px !important;
        }

        .btn-group {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }

        /* Forms */
        .form-control,
        .form-select {
            font-size: 14px !important;
            padding: 10px !important;
        }

        .form-label {
            font-size: 13px !important;
        }

        /* Alerts */
        .alert {
            font-size: 13px !important;
            padding: 10px !important;
        }

        /* Sidebar */
        .sidebar-header {
            padding: 20px 15px !important;
        }

        .sidebar-header h3 {
            font-size: 20px !important;
        }

        .sidebar-menu a {
            padding: 12px 15px !important;
            font-size: 14px !important;
        }

        /* Headers de página */
        h2 {
            font-size: 1.5rem !important;
        }

        h3 {
            font-size: 1.3rem !important;
        }

        h4 {
            font-size: 1.1rem !important;
        }

        h5 {
            font-size: 1rem !important;
        }

        /* Texto descriptivo */
        p.text-muted {
            font-size: 13px !important;
        }

        /* Badges */
        .badge {
            font-size: 11px !important;
            padding: 4px 8px !important;
        }

        /* Image Preview */
        .image-preview,
        .current-image {
            max-width: 100% !important;
            height: auto !important;
        }

        /* Spacing */
        .mb-4 {
            margin-bottom: 1rem !important;
        }

        .mb-3 {
            margin-bottom: 0.75rem !important;
        }

        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 15px;
        }

        .d-flex.justify-content-between > div {
            width: 100%;
        }

        .d-flex.justify-content-between .btn {
            width: 100%;
        }
    }

    /* 📱 Tablets (577px - 768px) */
    @media (min-width: 577px) and (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
            width: 260px !important;
        }

        .sidebar.active {
            transform: translateX(0);
        }

        .main-content {
            margin-left: 0 !important;
        }

        .menu-toggle {
            display: block;
        }

        .card-body {
            padding: 20px !important;
        }

        .table {
            font-size: 14px;
        }

        .sidebar-menu a {
            font-size: 14px !important;
        }

        h2 {
            font-size: 1.75rem !important;
        }
    }

    /* 📱 Tablets Grandes (769px - 992px) */
    @media (min-width: 769px) and (max-width: 992px) {
        .sidebar {
            width: 240px !important;
        }

        .main-content {
            margin-left: 240px !important;
        }

        .card-body {
            padding: 22px !important;
        }
    }

    /* 📱 Landscape Móvil (max-height: 600px) */
    @media (max-height: 600px) and (orientation: landscape) {
        .sidebar {
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 15px !important;
        }

        .sidebar-header h3 {
            font-size: 18px !important;
        }

        .sidebar-menu {
            padding: 10px 0 !important;
        }

        .sidebar-menu a {
            padding: 10px 15px !important;
            font-size: 13px !important;
        }

        .card-body {
            padding: 15px !important;
        }

        h2 {
            font-size: 1.4rem !important;
        }
    }

    /* 🖥️ Desktop Pequeño (993px - 1200px) */
    @media (min-width: 993px) and (max-width: 1200px) {
        .sidebar {
            width: 250px !important;
        }

        .main-content {
            margin-left: 250px !important;
        }
    }
</style>
