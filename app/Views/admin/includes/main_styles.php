<style>
    /* ========================================
       🎨 ESTILOS GLOBALES
       ======================================== */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    :root {
        --primary-color: #991B1B;
        --primary-dark: #7C1111;
        --secondary-color: #DC2626;
        --sidebar-width: 260px;
        --header-height: 70px;
    }

    body {
        font-family: 'Roboto', sans-serif;
        background-color: #f5f7fa;
        overflow-x: hidden;
    }

    /* ========================================
       📱 SIDEBAR
       ======================================== */
    .sidebar {
        position: fixed;
        left: 0;
        top: 0;
        height: 100vh;
        width: var(--sidebar-width);
        background: linear-gradient(180deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        transition: all 0.3s ease;
        z-index: 1000;
        box-shadow: 2px 0 15px rgba(0,0,0,0.1);
        overflow-y: auto;
    }

    .sidebar::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar::-webkit-scrollbar-track {
        background: rgba(255,255,255,0.1);
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.3);
        border-radius: 3px;
    }

    .sidebar::-webkit-scrollbar-thumb:hover {
        background: rgba(255,255,255,0.5);
    }

    .sidebar-header {
        padding: 25px 20px;
        background: rgba(255,255,255,0.1);
        border-bottom: 1px solid rgba(255,255,255,0.15);
        text-align: center;
    }

    .sidebar-logo {
        width: 70px;
        height: 70px;
        margin: 0 auto 15px;
        display: block;
        filter: drop-shadow(0 4px 6px rgba(0,0,0,0.3));
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid rgba(255,255,255,0.3);
    }

    .sidebar-header h3 {
        font-size: 17px;
        font-weight: 700;
        margin: 0 0 5px 0;
        color: white;
        line-height: 1.3;
    }

    .sidebar-header .subtitle {
        font-size: 11px;
        opacity: 0.85;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .sidebar-menu {
        list-style: none;
        padding: 15px 0;
        margin: 0;
    }

    .sidebar-menu li {
        margin-bottom: 3px;
    }

    .sidebar-menu a {
        display: flex;
        align-items: center;
        padding: 13px 20px;
        color: rgba(255,255,255,0.85);
        text-decoration: none;
        transition: all 0.2s ease;
        font-size: 14px;
        font-weight: 400;
    }

    .sidebar-menu a:hover {
        background: rgba(255,255,255,0.12);
        color: white;
        padding-left: 25px;
    }

    .sidebar-menu a.active {
        background: rgba(255,255,255,0.2);
        color: white;
        border-left: 4px solid white;
        font-weight: 500;
    }

    .sidebar-menu i {
        margin-right: 12px;
        font-size: 18px;
        width: 22px;
        text-align: center;
    }

    .sidebar-footer {
        position: sticky;
        bottom: 0;
        width: 100%;
        padding: 15px;
        background: rgba(0,0,0,0.15);
        border-top: 1px solid rgba(255,255,255,0.1);
    }

    .sidebar-footer .btn {
        width: 100%;
        padding: 10px;
        font-size: 14px;
        font-weight: 500;
    }

    /* ========================================
       📄 MAIN CONTENT
       ======================================== */
    .main-content {
        margin-left: var(--sidebar-width);
        min-height: 100vh;
        transition: all 0.3s ease;
    }

    /* ========================================
       🎯 HEADER
       ======================================== */
    .header {
        background: white;
        padding: 15px 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        z-index: 100;
        height: var(--header-height);
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .header-left h4 {
        margin: 0;
        font-size: 22px;
        font-weight: 600;
        color: #2c3e50;
    }

    .header-left p {
        margin: 0;
        font-size: 13px;
        color: #95a5a6;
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
        padding: 8px 16px;
        background: #f8f9fa;
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .user-profile:hover {
        background: #e9ecef;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .user-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }

    .user-info h6 {
        margin: 0;
        font-size: 14px;
        font-weight: 600;
        color: #2c3e50;
    }

    .user-info span {
        font-size: 12px;
        color: #7f8c8d;
    }

    /* ========================================
       📊 DASHBOARD CONTENT
       ======================================== */
    .dashboard-content {
        padding: 30px;
    }

    /* ========================================
       📋 CARDS & TABLES
       ======================================== */
    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }

    .card:hover {
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    .card-header {
        background: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
        padding: 15px 20px;
        font-weight: 600;
    }

    .card-body {
        padding: 25px;
    }

    .table {
        margin-bottom: 0;
    }

    .table thead th {
        background: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
        color: #495057;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 15px;
        white-space: nowrap;
    }

    .table tbody td {
        padding: 15px;
        vertical-align: middle;
        font-size: 14px;
        border-bottom: 1px solid #f1f3f5;
    }

    .table tbody tr:hover {
        background-color: #f8f9fa;
    }

    .table-responsive {
        border-radius: 8px;
        overflow: hidden;
    }

    /* ========================================
       🔘 BUTTONS
       ======================================== */
    .btn {
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    /* Botones normales (no en tablas) */
    .btn:not(.table .btn):not(.btn-sm) {
        padding: 10px 20px;
        font-size: 14px;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        border: none;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(153, 27, 27, 0.3);
    }

    /* Botones pequeños en tablas */
    .btn-sm {
        padding: 4px 8px !important;
        font-size: 12px !important;
        border-radius: 4px !important;
    }

    /* Botones de acciones en tablas */
    .table .btn {
        padding: 5px 10px;
        font-size: 12px;
        border-radius: 4px;
        min-width: 35px;
    }

    .table .btn i {
        font-size: 14px;
    }

    /* Grupo de botones en tablas */
    .table .btn-group {
        gap: 0;
        display: inline-flex;
    }

    .table .btn-group .btn {
        margin: 0;
        border-radius: 0;
    }

    .table .btn-group .btn:first-child {
        border-top-left-radius: 4px;
        border-bottom-left-radius: 4px;
    }

    .table .btn-group .btn:last-child {
        border-top-right-radius: 4px;
        border-bottom-right-radius: 4px;
    }

    /* Botones individuales sin grupo */
    .table td .btn:not(.btn-group .btn) {
        margin: 0 2px;
    }

    /* ========================================
       📱 MENU TOGGLE (Mobile)
       ======================================== */
    .menu-toggle {
        display: none;
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 20px;
        transition: all 0.3s ease;
    }

    .menu-toggle:hover {
        background: var(--primary-dark);
    }

    /* ========================================
       🔲 OVERLAY
       ======================================== */
    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 999;
        backdrop-filter: blur(2px);
    }

    .sidebar-overlay.active {
        display: block;
    }

    /* ========================================
       📦 BADGES
       ======================================== */
    .badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 500;
        font-size: 12px;
    }

    /* ========================================
       ⚠️ ALERTS
       ======================================== */
    .alert {
        border-radius: 10px;
        border: none;
        padding: 15px 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    /* ========================================
       📝 FORMS
       ======================================== */
    .form-control,
    .form-select {
        border-radius: 8px;
        border: 1px solid #dee2e6;
        padding: 10px 15px;
        transition: all 0.3s ease;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(153, 27, 27, 0.1);
    }

    .form-label {
        font-weight: 500;
        color: #495057;
        margin-bottom: 8px;
    }

    /* ========================================
       📱 RESPONSIVE DESIGN
       ======================================== */
    
    /* Móviles (max-width: 576px) */
    @media (max-width: 576px) {
        :root {
            --sidebar-width: 280px;
        }

        .sidebar {
            transform: translateX(-100%);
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

        .header {
            padding: 12px 15px;
        }

        .header-left h4 {
            font-size: 18px;
        }

        .header-left p {
            display: none;
        }

        .user-info {
            display: none;
        }

        .dashboard-content {
            padding: 15px;
        }

        .card-body {
            padding: 15px !important;
        }

        .table {
            font-size: 13px;
        }

        .table th,
        .table td {
            padding: 10px 8px !important;
        }

        h2 {
            font-size: 1.4rem !important;
        }

        /* Botones normales en móvil (no en tablas) */
        .btn:not(.table .btn):not(.btn-sm) {
            font-size: 13px !important;
            padding: 8px 15px !important;
        }

        /* Mantener botones de tabla pequeños en móvil */
        .table .btn {
            padding: 4px 8px !important;
            font-size: 11px !important;
        }

        .table .btn i {
            font-size: 12px !important;
        }
    }

    /* Tablets (577px - 768px) */
    @media (min-width: 577px) and (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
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

        .dashboard-content {
            padding: 20px;
        }
    }

    /* Tablets grandes (769px - 992px) */
    @media (min-width: 769px) and (max-width: 992px) {
        :root {
            --sidebar-width: 240px;
        }

        .main-content {
            margin-left: 240px !important;
        }
    }

    /* Desktop pequeño (993px - 1200px) */
    @media (min-width: 993px) and (max-width: 1200px) {
        :root {
            --sidebar-width: 250px;
        }

        .main-content {
            margin-left: 250px !important;
        }
    }

    /* Landscape móvil */
    @media (max-height: 600px) and (orientation: landscape) {
        .sidebar-header {
            padding: 15px !important;
        }

        .sidebar-logo {
            width: 50px !important;
            height: 50px !important;
        }

        .sidebar-header h3 {
            font-size: 15px !important;
        }

        .sidebar-menu a {
            padding: 10px 15px !important;
            font-size: 13px !important;
        }
    }
</style>
