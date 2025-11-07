<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>

<style>
    /* Estilos específicos del Dashboard */
    
    /* Stats Cards */
        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: all 0.3s;
            border-left: 4px solid;
            margin-bottom: 20px;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .stats-card.primary {
            border-color: #991B1B;
        }

        .stats-card.success {
            border-color: #2dce89;
        }

        .stats-card.warning {
            border-color: #F59E0B;
        }

        .stats-card.info {
            border-color: #11cdef;
        }

        .stats-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .stats-card-title {
            font-size: 14px;
            color: #7f8c8d;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stats-card-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }

        .stats-card-icon.primary {
            background: linear-gradient(135deg, #991B1B 0%, #DC2626 100%);
        }

        .stats-card-icon.success {
            background: linear-gradient(135deg, #2dce89 0%, #2dcecc 100%);
        }

        .stats-card-icon.warning {
            background: linear-gradient(135deg, #F59E0B 0%, #FBBF24 100%);
        }

        .stats-card-icon.info {
            background: linear-gradient(135deg, #11cdef 0%, #1171ef 100%);
        }

        .stats-card-value {
            font-size: 32px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .stats-card-footer {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 13px;
            color: #7f8c8d;
        }

        .stats-card-footer .badge {
            font-size: 11px;
        }

        /* Badges */
        .badge-custom {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
        }

        /* Custom Table */
        .custom-table {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-top: 30px;
        }

        .custom-table h5 {
            margin-bottom: 20px;
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
        }

        /* Charts Container */
        .chart-container {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-top: 30px;
        }

        .chart-container h5 {
            margin-bottom: 20px;
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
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
           RESPONSIVE DESIGN - MEDIA QUERIES
           ======================================== */

        /* Móviles (max-width: 576px) */
        @media (max-width: 576px) {
            /* Sidebar */
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            /* Main Content */
            .main-content {
                margin-left: 0;
            }

            /* Header */
            .header {
                padding: 12px 15px;
                flex-wrap: wrap;
            }

            .header-left h4 {
                font-size: 18px;
            }

            .header-left p {
                font-size: 12px;
            }

            .menu-toggle {
                display: block;
            }

            .user-info {
                display: none;
            }

            .user-profile {
                padding: 8px;
            }

            /* Dashboard Content */
            .dashboard-content {
                padding: 15px;
            }

            /* Stats Cards */
            .stats-card {
                padding: 20px;
                margin-bottom: 15px;
            }

            .stats-card-title {
                font-size: 12px;
            }

            .stats-card-icon {
                width: 40px;
                height: 40px;
                font-size: 20px;
            }

            .stats-card-value {
                font-size: 24px !important;
            }

            .stats-card-change {
                font-size: 11px !important;
            }

            /* Cards */
            .card {
                margin-bottom: 15px;
            }

            .card-body {
                padding: 15px;
            }

            /* Sidebar en móvil */
            .sidebar-header {
                padding: 20px 15px;
            }

            .sidebar-header h3 {
                font-size: 20px;
            }

            .sidebar-menu a {
                padding: 12px 15px;
                font-size: 14px;
            }

            .sidebar-footer {
                padding: 15px;
            }

            /* Botones */
            .btn {
                padding: 8px 12px;
                font-size: 14px;
            }

            /* Charts */
            canvas {
                max-height: 200px !important;
            }
        }

        /* Tablets (577px - 768px) */
        @media (min-width: 577px) and (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 260px;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .header {
                padding: 15px 20px;
            }

            .header-left h4 {
                font-size: 20px;
            }

            .dashboard-content {
                padding: 20px;
            }

            .user-info span {
                display: none;
            }

            .stats-card {
                padding: 22px;
            }
        }

        /* Tablets Grandes (769px - 992px) */
        @media (min-width: 769px) and (max-width: 992px) {
            .sidebar {
                width: 240px;
            }

            .main-content {
                margin-left: 240px;
            }

            .dashboard-content {
                padding: 25px;
            }

            .header {
                padding: 15px 25px;
            }

            .stats-card {
                padding: 23px;
            }
        }

        /* Landscape Móvil (max-height: 600px) */
        @media (max-height: 600px) and (orientation: landscape) {
            .sidebar {
                overflow-y: auto;
            }

            .sidebar-header {
                padding: 15px;
            }

            .sidebar-header h3 {
                font-size: 18px;
            }

            .sidebar-menu {
                padding: 10px 0;
            }

            .sidebar-menu a {
                padding: 10px 15px;
                font-size: 13px;
            }

            .sidebar-footer {
                position: relative;
            }

            .dashboard-content {
                padding: 15px;
            }

            .stats-card {
                padding: 15px;
            }
        }

        /* Desktop Pequeño (993px - 1200px) */
        @media (min-width: 993px) and (max-width: 1200px) {
            .sidebar {
                width: 250px;
            }

            .main-content {
                margin-left: 250px;
            }
        }
</style>

<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

<!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <h4>Panel de Administración</h4>
                    <p><?= date('l, d F Y') ?></p>
                </div>
            </div>
            <div class="header-right">
                <div class="user-profile">
                    <div class="user-avatar">
                        <?= strtoupper(substr(session('usuario_nombre'), 0, 1)) ?>
                    </div>
                    <div class="user-info">
                        <h6><?= session('usuario_nombre') ?></h6>
                        <span>Administrador</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <!-- Welcome Message -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <strong>¡Bienvenido, <?= session('usuario_nombre') ?>!</strong> Este es tu panel de control donde puedes gestionar toda la plataforma.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <div class="stats-card primary">
                        <div class="stats-card-header">
                            <div class="stats-card-title">Total Estudiantes</div>
                            <div class="stats-card-icon primary">
                                <i class="bi bi-people-fill"></i>
                            </div>
                        </div>
                        <div class="stats-card-value"><?= number_format($total_estudiantes) ?></div>
                        <div class="stats-card-footer">
                            <span class="badge bg-info badge-custom">
                                <i class="bi bi-person-check"></i> Activos
                            </span>
                            <span>en el sistema</span>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="stats-card success">
                        <div class="stats-card-header">
                            <div class="stats-card-title">Asistencias Hoy</div>
                            <div class="stats-card-icon success">
                                <i class="bi bi-calendar-check-fill"></i>
                            </div>
                        </div>
                        <div class="stats-card-value"><?= $asistencias_hoy['total_entradas'] ?></div>
                        <div class="stats-card-footer">
                            <span class="badge bg-success badge-custom">
                                <i class="bi bi-percent"></i> <?= $porcentaje_asistencia ?>%
                            </span>
                            <span>de asistencia</span>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="stats-card warning">
                        <div class="stats-card-header">
                            <div class="stats-card-title">Tardanzas Hoy</div>
                            <div class="stats-card-icon warning">
                                <i class="bi bi-clock-history"></i>
                            </div>
                        </div>
                        <div class="stats-card-value"><?= $asistencias_hoy['tardanzas'] ?></div>
                        <div class="stats-card-footer">
                            <span class="badge bg-warning badge-custom text-dark">
                                <i class="bi bi-exclamation-triangle"></i> Estudiantes
                            </span>
                            <span>llegaron tarde</span>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="stats-card info">
                        <div class="stats-card-header">
                            <div class="stats-card-title">Grupos Activos</div>
                            <div class="stats-card-icon info">
                                <i class="bi bi-collection-fill"></i>
                            </div>
                        </div>
                        <div class="stats-card-value"><?= $total_grupos ?></div>
                        <div class="stats-card-footer">
                            <span class="badge bg-info badge-custom">
                                <i class="bi bi-book"></i> <?= $total_docentes ?>
                            </span>
                            <span>docentes activos</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Table -->
            <div class="custom-table">
                <h5><i class="bi bi-clock-history me-2"></i>Últimas Asistencias Registradas</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Estudiante</th>
                                <th>DNI</th>
                                <th>Grupo</th>
                                <th>Fecha/Hora</th>
                                <th>Estado</th>
                                <th>Método</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($actividad_reciente)): ?>
                                <?php foreach ($actividad_reciente as $registro): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="user-avatar me-2" style="width: 35px; height: 35px; font-size: 14px; background: linear-gradient(135deg, #2dce89 0%, #2dcecc 100%);">
                                                    <?= strtoupper(substr($registro['estudiante'], 0, 1)) ?>
                                                </div>
                                                <div>
                                                    <strong><?= esc($registro['estudiante']) ?></strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td><small class="text-muted"><?= esc($registro['dni']) ?></small></td>
                                        <td>
                                            <span class="badge bg-secondary badge-custom">
                                                <?= esc($registro['nivel']) ?> <?= esc($registro['grado']) ?><?= esc($registro['seccion']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small>
                                                <?= date('d/m/Y', strtotime($registro['fecha'])) ?><br>
                                                <strong><?= date('h:i A', strtotime($registro['hora_entrada'])) ?></strong>
                                            </small>
                                        </td>
                                        <td>
                                            <?php if ($registro['estado'] == 'PRESENTE'): ?>
                                                <span class="badge bg-success badge-custom">
                                                    <i class="bi bi-check-circle"></i> Presente
                                                </span>
                                            <?php elseif ($registro['estado'] == 'TARDANZA'): ?>
                                                <span class="badge bg-warning badge-custom text-dark">
                                                    <i class="bi bi-clock"></i> Tardanza
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-danger badge-custom">
                                                    <i class="bi bi-x-circle"></i> <?= esc($registro['estado']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($registro['metodo_registro'] == 'QR'): ?>
                                                <span class="badge bg-info badge-custom">
                                                    <i class="bi bi-qr-code"></i> QR
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary badge-custom">
                                                    <i class="bi bi-pencil"></i> Manual
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox" style="font-size: 48px; opacity: 0.3;"></i>
                                        <p class="mt-2">No hay registros de asistencia aún</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Chart Placeholder -->
            <div class="row mt-4">
                <div class="col-xl-8">
                    <div class="chart-container">
                        <h5><i class="bi bi-bar-chart-fill me-2"></i>Asistencias de los Últimos 7 Días</h5>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Día</th>
                                        <th>Total Asistencias</th>
                                        <th>Tardanzas</th>
                                        <th>Porcentaje</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($estadisticas_semana)): ?>
                                        <?php foreach ($estadisticas_semana as $dia): ?>
                                            <?php 
                                                $porcentaje_dia = $total_estudiantes > 0 ? round(($dia['total_asistencias'] / $total_estudiantes) * 100, 1) : 0;
                                            ?>
                                            <tr>
                                                <td><strong><?= esc($dia['fecha_corta']) ?></strong></td>
                                                <td><?= esc($dia['dia']) ?></td>
                                                <td>
                                                    <span class="badge bg-success badge-custom"><?= $dia['total_asistencias'] ?></span>
                                                </td>
                                                <td>
                                                    <?php if ($dia['tardanzas'] > 0): ?>
                                                        <span class="badge bg-warning badge-custom text-dark"><?= $dia['tardanzas'] ?></span>
                                                    <?php else: ?>
                                                        <span class="text-muted">0</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div class="progress" style="height: 20px;">
                                                        <div class="progress-bar bg-success" role="progressbar" 
                                                             style="width: <?= $porcentaje_dia ?>%;" 
                                                             aria-valuenow="<?= $porcentaje_dia ?>" 
                                                             aria-valuemin="0" 
                                                             aria-valuemax="100">
                                                            <?= $porcentaje_dia ?>%
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-3">
                                                No hay datos de asistencias esta semana
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="chart-container">
                        <h5><i class="bi bi-exclamation-triangle-fill me-2"></i>Salidas Anticipadas Recientes</h5>
                        <div class="list-group list-group-flush">
                            <?php if (!empty($salidas_anticipadas_recientes)): ?>
                                <?php foreach ($salidas_anticipadas_recientes as $salida): ?>
                                    <div class="list-group-item px-0">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1"><?= esc($salida['estudiante']) ?></h6>
                                            <small><?= date('d/m', strtotime($salida['fecha'])) ?></small>
                                        </div>
                                        <p class="mb-1">
                                            <span class="badge bg-secondary badge-custom">
                                                <?= esc($salida['nivel']) ?> <?= esc($salida['grado']) ?><?= esc($salida['seccion']) ?>
                                            </span>
                                            <span class="badge bg-warning badge-custom text-dark">
                                                <?= date('h:i A', strtotime($salida['hora_salida'])) ?>
                                            </span>
                                        </p>
                                        <?php if (!empty($salida['observaciones'])): ?>
                                            <small class="text-muted">
                                                <i class="bi bi-chat-left-text"></i> <?= esc($salida['observaciones']) ?>
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center py-4 text-muted">
                                    <i class="bi bi-check-circle" style="font-size: 48px; opacity: 0.3;"></i>
                                    <p class="mt-2">No hay salidas anticipadas recientes</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
