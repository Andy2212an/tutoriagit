<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <img src="<?= base_url('img/horacios02.jpg') ?>" alt="Escudo" class="sidebar-logo">
        <h3>I.E. "H. Zeballos G."</h3>
        <div class="subtitle">Panel Estudiante</div>
    </div>

    <ul class="sidebar-menu">
        <li>
            <a href="<?= base_url('index.php/estudiante/dashboard') ?>" class="<?= (uri_string() == 'estudiante/dashboard') ? 'active' : '' ?>">
                <i class="bi bi-house-door"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="<?= base_url('index.php/estudiante/carnet') ?>" class="<?= (strpos(uri_string(), 'estudiante/carnet') !== false) ? 'active' : '' ?>">
                <i class="bi bi-credit-card"></i>
                <span>Mi Carnet</span>
            </a>
        </li>
        <li>
            <a href="<?= base_url('index.php/estudiante/asistencias') ?>" class="<?= (uri_string() == 'estudiante/asistencias') ? 'active' : '' ?>">
                <i class="bi bi-calendar-check"></i>
                <span>Mis Asistencias</span>
            </a>
        </li>
        <li>
            <a href="<?= base_url('index.php/estudiante/perfil') ?>" class="<?= (uri_string() == 'estudiante/perfil') ? 'active' : '' ?>">
                <i class="bi bi-person-circle"></i>
                <span>Mi Perfil</span>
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
