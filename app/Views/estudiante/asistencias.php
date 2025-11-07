<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Tutoria</title>
    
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
                    <h4><?= $title ?></h4>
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

        <div class="dashboard-content" style="padding-top: 2rem;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-calendar-check me-2"></i><?= $title ?></h2>
                <a href="<?= base_url('index.php/estudiante/dashboard') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
            </div>

            <!-- Estadísticas -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card text-center" style="border-left: 4px solid #991B1B;">
                        <div class="card-body">
                            <h3 class="mb-0"><?= $stats['total'] ?></h3>
                            <small class="text-muted">Total</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-center" style="border-left: 4px solid #10b981;">
                        <div class="card-body">
                            <h3 class="mb-0 text-success"><?= $stats['presente'] ?></h3>
                            <small class="text-muted">Presente</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-center" style="border-left: 4px solid #f59e0b;">
                        <div class="card-body">
                            <h3 class="mb-0 text-warning"><?= $stats['tardanza'] ?></h3>
                            <small class="text-muted">Tardanza</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-center" style="border-left: 4px solid #DC2626;">
                        <div class="card-body">
                            <h3 class="mb-0 text-danger"><?= $stats['justificado'] ?></h3>
                            <small class="text-muted">Justificado</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtro de Fechas -->
            <div class="card mb-3">
                <div class="card-body">
                    <form method="GET" action="<?= base_url('index.php/estudiante/asistencias') ?>">
                        <div class="row">
                            <div class="col-md-4">
                                <label>Fecha Inicio:</label>
                                <input type="date" name="fecha_inicio" class="form-control" 
                                       value="<?= $fecha_inicio ?>">
                            </div>
                            <div class="col-md-4">
                                <label>Fecha Fin:</label>
                                <input type="date" name="fecha_fin" class="form-control" 
                                       value="<?= $fecha_fin ?>">
                            </div>
                            <div class="col-md-4">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-search me-2"></i>Buscar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabla de Asistencias -->
            <div class="card">
                <div class="card-body">
                    <h5>Historial de Asistencias</h5>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Hora Entrada</th>
                                    <th>Estado</th>
                                    <th>Método</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($asistencias)): ?>
                                    <?php foreach ($asistencias as $asist): ?>
                                        <tr>
                                            <td><?= date('d/m/Y', strtotime($asist['fecha'])) ?></td>
                                            <td><?= date('h:i A', strtotime($asist['hora_entrada'])) ?></td>
                                            <td>
                                                <?php if ($asist['estado'] == 'PRESENTE'): ?>
                                                    <span class="badge bg-success">✅ PRESENTE</span>
                                                <?php elseif ($asist['estado'] == 'TARDANZA'): ?>
                                                    <span class="badge bg-warning">⚠️ TARDANZA</span>
                                                <?php elseif ($asist['estado'] == 'JUSTIFICADO'): ?>
                                                    <span class="badge bg-info">📋 JUSTIFICADO</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">❌ AUSENTE</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($asist['metodo_registro'] == 'QR'): ?>
                                                    <i class="bi bi-qr-code text-primary" title="Código QR"></i> QR
                                                <?php else: ?>
                                                    <i class="bi bi-pencil text-secondary" title="Manual"></i> Manual
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4">
                                            <i class="bi bi-calendar-x" style="font-size: 48px; color: #dee2e6;"></i>
                                            <p class="text-muted mt-3">No hay asistencias registradas para el período seleccionado</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Información Adicional -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-3"><i class="bi bi-info-circle me-2"></i>Información</h5>
                            <ul class="mb-0">
                                <li class="mb-2"><strong>Presente:</strong> Llegaste antes de las 8:00 AM</li>
                                <li class="mb-2"><strong>Tardanza:</strong> Llegaste después de las 8:00 AM</li>
                                <li class="mb-2"><strong>Justificado:</strong> Tu ausencia fue justificada</li>
                                <li><strong>Ausente:</strong> No registraste tu asistencia</li>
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
</body>
</html>
