<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Estudiante - Tutoria</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <?php include(APPPATH . 'Views/admin/includes/responsive_styles.php'); ?>
</head>
<body>
    
    <?php include(APPPATH . 'Views/estudiante/includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle"><i class="bi bi-list"></i></button>
                <div>
                    <h4>Panel de Estudiante</h4>
                    <p><?= date('l, d F Y') ?></p>
                </div>
            </div>
            <div class="header-right">
                <div class="user-profile">
                    <div class="user-avatar"><?= strtoupper(substr(session('usuario_nombre'), 0, 1)) ?></div>
                    <div class="user-info">
                        <h6><?= session('usuario_nombre') ?></h6>
                        <span>Estudiante</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="dashboard-content">
            <div class="row">
                <div class="col-12 mb-4">
                    <h2><i class="bi bi-house-door me-2"></i>Bienvenido, <?= session('usuario_nombre') ?></h2>
                    <?php if (isset($estudiante)): ?>
                        <p class="text-muted">
                            <?= $estudiante['nivel'] ?> - <?= $estudiante['grado'] ?> "<?= $estudiante['seccion'] ?>" 
                            | Turno: <?= $estudiante['turno'] ?? 'No asignado' ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Alerta de día no laborable -->
            <?php if (isset($diaNoLaborableHoy) && $diaNoLaborableHoy): ?>
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <h5 class="alert-heading">
                                <i class="bi bi-calendar-x me-2"></i>
                                <?php if($diaNoLaborableHoy['tipo'] == 'FERIADO'): ?>
                                    🎉 Hoy es Feriado
                                <?php elseif($diaNoLaborableHoy['tipo'] == 'VACACIONES'): ?>
                                    ☀️ Hoy es día de Vacaciones
                                <?php elseif($diaNoLaborableHoy['tipo'] == 'SUSPENSION'): ?>
                                    ⚠️ Clases Suspendidas Hoy
                                <?php else: ?>
                                    📌 Día No Laborable
                                <?php endif; ?>
                            </h5>
                            <hr>
                            <p class="mb-0">
                                <strong><?= esc($diaNoLaborableHoy['descripcion']) ?></strong><br>
                                <small>No habrá clases el día de hoy. ¡Disfruta tu descanso!</small>
                            </p>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Estadísticas del mes -->
            <?php if (isset($stats) && $stats['total'] > 0): ?>
                <div class="row mb-4">
                    <div class="col-12">
                        <h5 class="mb-3"><i class="bi bi-graph-up me-2"></i>Mis Asistencias este Mes</h5>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="card text-center" style="border-left: 4px solid #10b981;">
                            <div class="card-body">
                                <h3 class="mb-0 text-success"><?= $stats['presente'] ?></h3>
                                <small class="text-muted">Presente</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="card text-center" style="border-left: 4px solid #F59E0B;">
                            <div class="card-body">
                                <h3 class="mb-0 text-warning"><?= $stats['tardanza'] ?></h3>
                                <small class="text-muted">Tardanza</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="card text-center" style="border-left: 4px solid #EF4444;">
                            <div class="card-body">
                                <h3 class="mb-0 text-danger"><?= $stats['ausente'] ?></h3>
                                <small class="text-muted">Ausente</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="card text-center" style="border-left: 4px solid #3B82F6;">
                            <div class="card-body">
                                <h3 class="mb-0 text-primary"><?= $stats['justificado'] ?></h3>
                                <small class="text-muted">Justificado</small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="row">
                <!-- Card: Mi Carnet -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card card-hover" style="border-left: 4px solid #991B1B;">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="bi bi-credit-card" style="font-size: 48px; color: #991B1B;"></i>
                            </div>
                            <h5 class="card-title mb-3">Mi Carnet</h5>
                            <p class="text-muted mb-4">Visualiza y descarga tu carnet estudiantil con código QR</p>
                            <a href="<?= base_url('index.php/estudiante/carnet') ?>" class="btn btn-lg w-100" style="background: #991B1B; color: white;">
                                <i class="bi bi-card-image me-2"></i>Ver Carnet
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card: Mis Asistencias -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card card-hover" style="border-left: 4px solid #F59E0B;">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="bi bi-calendar-check" style="font-size: 48px; color: #F59E0B;"></i>
                            </div>
                            <h5 class="card-title mb-3">Mis Asistencias</h5>
                            <p class="text-muted mb-4">Consulta tu registro de asistencias al colegio</p>
                            <a href="<?= base_url('index.php/estudiante/asistencias') ?>" class="btn btn-lg w-100" style="background: #F59E0B; color: white;">
                                <i class="bi bi-list-check me-2"></i>Ver Registro
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card: Mi Información -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card card-hover" style="border-left: 4px solid #10b981;">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="bi bi-person-circle" style="font-size: 48px; color: #10b981;"></i>
                            </div>
                            <h5 class="card-title mb-3">Mi Información</h5>
                            <p class="text-muted mb-4">Revisa tus datos personales y académicos</p>
                            <a href="<?= base_url('index.php/estudiante/perfil') ?>" class="btn btn-success btn-lg w-100">
                                <i class="bi bi-info-circle me-2"></i>Ver Perfil
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Próximos días no laborables -->
            <?php if (isset($diasNoLaborables) && count($diasNoLaborables) > 0): ?>
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card" style="border-left: 4px solid #8B5CF6;">
                            <div class="card-body">
                                <h5 class="card-title mb-3">
                                    <i class="bi bi-calendar-event me-2" style="color: #8B5CF6;"></i>
                                    Próximos Días No Laborables
                                </h5>
                                <div class="list-group list-group-flush">
                                    <?php foreach($diasNoLaborables as $dia): ?>
                                        <div class="list-group-item px-0">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="mb-1">
                                                        <?php if($dia['tipo'] == 'FERIADO'): ?>
                                                            🎉
                                                        <?php elseif($dia['tipo'] == 'VACACIONES'): ?>
                                                            ☀️
                                                        <?php elseif($dia['tipo'] == 'SUSPENSION'): ?>
                                                            ⚠️
                                                        <?php else: ?>
                                                            📌
                                                        <?php endif; ?>
                                                        <?= esc($dia['descripcion']) ?>
                                                    </h6>
                                                    <small class="text-muted">
                                                        <?= date('l, d F Y', strtotime($dia['fecha'])) ?>
                                                    </small>
                                                </div>
                                                <span class="badge bg-<?= $dia['tipo'] == 'FERIADO' ? 'success' : ($dia['tipo'] == 'VACACIONES' ? 'info' : 'warning') ?>">
                                                    <?= $dia['tipo'] ?>
                                                </span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-3"><i class="bi bi-info-circle me-2"></i>Información Importante</h5>
                            <ul class="mb-0">
                                <li class="mb-2"><strong>Carnet Estudiantil:</strong> Descarga tu carnet con código QR para registrar tu asistencia diaria.</li>
                                <li class="mb-2"><strong>Asistencias:</strong> Consulta tu historial de asistencias y puntualidad.</li>
                                <li class="mb-2"><strong>Código QR:</strong> Presenta tu código QR al llegar al colegio para registrar tu entrada.</li>
                                <?php if (isset($estudiante) && $estudiante['horainicio']): ?>
                                    <li class="mb-2">
                                        <strong>Horario:</strong> 
                                        <?= date('g:i A', strtotime($estudiante['horainicio'])) ?> - 
                                        <?= date('g:i A', strtotime($estudiante['horafin'])) ?>
                                        (Turno <?= $estudiante['turno'] ?>)
                                    </li>
                                <?php else: ?>
                                    <li class="mb-2"><strong>Horario:</strong> Recuerda llegar antes de las 8:00 AM para ser marcado como PRESENTE.</li>
                                <?php endif; ?>
                                <li><strong>Días no laborables:</strong> En feriados y vacaciones no se registran asistencias.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        menuToggle?.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
        });

        sidebarOverlay?.addEventListener('click', function() {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
        });
    </script>

    <style>
        .card-hover {
            transition: all 0.3s;
            cursor: pointer;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
    </style>
</body>
</html>