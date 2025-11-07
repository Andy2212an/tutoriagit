<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <img src="<?= base_url('img/horacios02.jpg') ?>" alt="Escudo" class="sidebar-logo">
        <h3>I.E. "H. Zeballos G."</h3>
        <div class="subtitle">Panel Docente</div>
    </div>

    <ul class="sidebar-menu">
        <li>
            <a href="<?= base_url('index.php/docente/dashboard') ?>" class="<?= (uri_string() == 'docente/dashboard') ? 'active' : '' ?>">
                <i class="bi bi-house-door"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="<?= base_url('index.php/docente/asistencias/scanner') ?>" class="<?= (strpos(uri_string(), 'asistencias/scanner') !== false) ? 'active' : '' ?>">
                <i class="bi bi-qr-code-scan"></i>
                <span>Tomar Asistencia</span>
            </a>
        </li>
        <li>
            <a href="<?= base_url('index.php/docente/asistencias') ?>" class="<?= (uri_string() == 'docente/asistencias') ? 'active' : '' ?>">
                <i class="bi bi-clipboard-check"></i>
                <span>Ver Asistencias</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <a href="<?= base_url('index.php/logout') ?>" class="sidebar-menu">
            <i class="bi bi-box-arrow-right"></i>
            <span>Cerrar Sesión</span>
        </a>
    </div>
</div>
