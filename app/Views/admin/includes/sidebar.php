<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <img src="<?= base_url('img/horacios02.jpg') ?>" alt="Escudo" class="sidebar-logo">
        <h3>I.E. "H. Zeballos G."</h3>
        <p class="subtitle">Panel de Administración</p>
    </div>
    
    <ul class="sidebar-menu">
        <li>
            <a href="<?= base_url('index.php/admin/dashboard') ?>" class="<?= (current_url() == base_url('index.php/admin/dashboard')) ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="<?= base_url('index.php/admin/carrusel') ?>" class="<?= (strpos(current_url(), 'admin/carrusel') !== false) ? 'active' : '' ?>">
                <i class="bi bi-images"></i> Gestionar Carrusel
            </a>
        </li>
        <li>
            <a href="<?= base_url('index.php/admin/personas') ?>" class="<?= (strpos(current_url(), 'admin/personas') !== false) ? 'active' : '' ?>">
                <i class="bi bi-person-vcard"></i> Gestionar Personas
            </a>
        </li>
        <li>
            <a href="<?= base_url('index.php/admin/usuarios') ?>" class="<?= (strpos(current_url(), 'admin/usuarios') !== false) ? 'active' : '' ?>">
                <i class="bi bi-people-fill"></i> Gestionar Usuarios
            </a>
        </li>
        <li>
            <a href="<?= base_url('index.php/admin/docentes') ?>" class="<?= (strpos(current_url(), 'admin/docentes') !== false) ? 'active' : '' ?>">
                <i class="bi bi-person-workspace"></i> Docentes
            </a>
        </li>
        <li>
            <a href="<?= base_url('index.php/admin/calendarizaciones') ?>" class="<?= (strpos(current_url(), 'admin/calendarizaciones') !== false) ? 'active' : '' ?>">
                <i class="bi bi-calendar-range"></i> Calendarizaciones
            </a>
        </li>
        <li>
            <a href="<?= base_url('index.php/admin/dias-no-laborables') ?>" class="<?= (strpos(current_url(), 'admin/dias-no-laborables') !== false) ? 'active' : '' ?>">
                <i class="bi bi-calendar-x"></i> Días No Laborables
            </a>
        </li>
        <li>
            <a href="<?= base_url('index.php/admin/grupos') ?>" class="<?= (strpos(current_url(), 'admin/grupos') !== false) ? 'active' : '' ?>">
                <i class="bi bi-collection"></i> Grupos
            </a>
        </li>
        <li>
            <a href="<?= base_url('index.php/admin/matriculas') ?>" class="<?= (strpos(current_url(), 'admin/matriculas') !== false) ? 'active' : '' ?>">
                <i class="bi bi-folder-check"></i> Matrículas
            </a>
        </li>
        <li>
            <a href="<?= base_url('index.php/admin/asistencias') ?>" class="<?= (strpos(current_url(), 'admin/asistencias') !== false) ? 'active' : '' ?>">
                <i class="bi bi-clipboard-check"></i> Asistencias
            </a>
        </li>
        <li>
            <a href="<?= base_url('index.php/admin/reportes') ?>" class="<?= (strpos(current_url(), 'admin/reportes') !== false) ? 'active' : '' ?>">
                <i class="bi bi-graph-up-arrow"></i> Reportes
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <a href="<?= base_url('index.php/logout') ?>" class="btn btn-light w-100">
            <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
        </a>
    </div>
</div>

<!-- Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>
