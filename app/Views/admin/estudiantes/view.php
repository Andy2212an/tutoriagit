<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Estudiante - Tutoria</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <?php include(APPPATH . 'Views/admin/includes/responsive_styles.php'); ?>
</head>
<body>
    
    <?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle"><i class="bi bi-list"></i></button>
                <div>
                    <h4>Detalle del Estudiante</h4>
                    <p><?= date('l, d F Y') ?></p>
                </div>
            </div>
            <div class="header-right">
                <div class="user-profile">
                    <div class="user-avatar"><?= strtoupper(substr(session('usuario_nombre'), 0, 1)) ?></div>
                    <div class="user-info">
                        <h6><?= session('usuario_nombre') ?></h6>
                        <span>Administrador</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="dashboard-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-person-circle me-2"></i>Información del Estudiante</h2>
                <div class="d-flex gap-2">
                    <a href="<?= base_url('index.php/admin/estudiantes/carnet/' . $estudiante['idestudiante']) ?>" 
                       class="btn btn-success" target="_blank">
                        <i class="bi bi-credit-card me-2"></i>Generar Carnet
                    </a>
                    <a href="<?= base_url('index.php/admin/estudiantes/edit/' . $estudiante['idestudiante']) ?>" class="btn btn-warning">
                        <i class="bi bi-pencil me-2"></i>Editar
                    </a>
                    <a href="<?= base_url('index.php/admin/estudiantes') ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Volver
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <div class="user-avatar mx-auto mb-3" style="width: 100px; height: 100px; font-size: 48px;">
                                <?= strtoupper(substr($estudiante['nombres'], 0, 1)) ?>
                            </div>
                            <h4><?= $estudiante['nombres'] ?> <?= $estudiante['apellidos'] ?></h4>
                            <p class="text-muted mb-3">Estudiante</p>
                            
                            <div class="mb-3">
                                <div style="background: white; padding: 20px; border-radius: 10px; display: inline-block;">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?= $estudiante['codigo_qr'] ?>" 
                                         alt="Código QR" style="max-width: 200px;">
                                </div>
                                <p class="mt-2"><strong>Código QR:</strong><br><code><?= $estudiante['codigo_qr'] ?></code></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="mb-3"><i class="bi bi-person-badge me-2"></i>Datos Personales</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>DNI:</strong><br>
                                    <?= $estudiante['dni'] ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Fecha de Nacimiento:</strong><br>
                                    <?= date('d/m/Y', strtotime($estudiante['fecha_nacimiento'])) ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Teléfono:</strong><br>
                                    <?= $estudiante['telefono'] ?: 'No registrado' ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Email:</strong><br>
                                    <?= $estudiante['email'] ?: 'No registrado' ?>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <strong>Dirección:</strong><br>
                                    <?= $estudiante['direccion'] ?: 'No registrada' ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="mb-3"><i class="bi bi-people me-2"></i>Datos del Apoderado</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>Nombre:</strong><br>
                                    <?= $estudiante['nombre_apoderado'] ?: 'No registrado' ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Teléfono:</strong><br>
                                    <?= $estudiante['telefono_apoderado'] ?: 'No registrado' ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($matricula)): ?>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3"><i class="bi bi-door-open me-2"></i>Matrícula Actual</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>Grupo:</strong><br>
                                    <span class="badge bg-primary">
                                        <?= $matricula['nivel'] ?> <?= $matricula['grado'] ?><?= $matricula['seccion'] ?>
                                    </span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Año Lectivo:</strong><br>
                                    <?= $matricula['alectivo'] ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Fecha de Matrícula:</strong><br>
                                    <?= date('d/m/Y', strtotime($matricula['fecha_matricula'])) ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Estado:</strong><br>
                                    <span class="badge bg-success"><?= $matricula['estado'] ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="bi bi-exclamation-circle" style="font-size: 48px; color: #ffc107;"></i>
                            <p class="mt-3">Este estudiante no tiene matrícula activa</p>
                        </div>
                    </div>
                    <?php endif; ?>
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
