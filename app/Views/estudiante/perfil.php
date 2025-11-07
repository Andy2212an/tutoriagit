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
    
    <style>
        .info-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .info-label {
            font-weight: 600;
            color: #6c757d;
            font-size: 0.875rem;
            margin-bottom: 5px;
        }
        .info-value {
            font-size: 1rem;
            color: #212529;
            margin-bottom: 15px;
        }
        .qr-container {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }
    </style>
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
                <h2><i class="bi bi-person-badge me-2"></i>Mi Información de Matrícula</h2>
                <a href="<?= base_url('index.php/estudiante/dashboard') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Volver
                </a>
            </div>

            <div class="row">
                <!-- COLUMNA IZQUIERDA -->
                <div class="col-md-8">
                    <!-- DATOS DEL ESTUDIANTE -->
                    <div class="info-card">
                        <h5 class="border-bottom pb-2 mb-3">
                            <i class="bi bi-person-fill text-primary me-2"></i>Datos del Estudiante
                        </h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-label">DNI</div>
                                <div class="info-value">
                                    <span class="badge bg-secondary fs-6"><?= esc($estudiante['dni']) ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-label">Usuario de Acceso</div>
                                <div class="info-value">
                                    <code><?= esc($estudiante['nomusuario']) ?></code>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="info-label">Apellidos y Nombres</div>
                                <div class="info-value">
                                    <strong><?= esc($estudiante['apellidos']) ?>, <?= esc($estudiante['nombres']) ?></strong>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="info-label">Fecha de Nacimiento</div>
                                <div class="info-value">
                                    <?php if ($estudiante['fecha_nacimiento']): ?>
                                        <?= date('d/m/Y', strtotime($estudiante['fecha_nacimiento'])) ?>
                                        <br><small class="text-muted">
                                            <?php
                                            $edad = date_diff(date_create($estudiante['fecha_nacimiento']), date_create('today'))->y;
                                            echo "$edad años";
                                            ?>
                                        </small>
                                    <?php else: ?>
                                        <span class="text-muted">No registrado</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-label">Teléfono</div>
                                <div class="info-value">
                                    <?= $estudiante['telefono'] ? '<i class="bi bi-telephone"></i> '.esc($estudiante['telefono']) : '<span class="text-muted">-</span>' ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-label">Email</div>
                                <div class="info-value">
                                    <?= $estudiante['email'] ? '<i class="bi bi-envelope"></i> '.esc($estudiante['email']) : '<span class="text-muted">-</span>' ?>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="info-label">Dirección</div>
                                <div class="info-value">
                                    <?= $estudiante['direccion'] ? '<i class="bi bi-geo-alt"></i> '.esc($estudiante['direccion']) : '<span class="text-muted">-</span>' ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- INFORMACIÓN DE MATRÍCULA -->
                    <div class="info-card">
                        <h5 class="border-bottom pb-2 mb-3">
                            <i class="bi bi-folder-check text-success me-2"></i>Información de Matrícula
                        </h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-label">Grupo / Aula</div>
                                <div class="info-value">
                                    <?php if ($estudiante['nivel']): ?>
                                        <span class="badge bg-primary fs-6">
                                            <?= esc($estudiante['nivel']) ?> <?= esc($estudiante['grado']) ?>-<?= esc($estudiante['seccion']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">No asignado</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-label">Año Lectivo</div>
                                <div class="info-value">
                                    <strong><?= $estudiante['alectivo'] ? esc($estudiante['alectivo']) : 'No asignado' ?></strong>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-label">Fecha de Matrícula</div>
                                <div class="info-value">
                                    <?php if ($estudiante['fecha_matricula']): ?>
                                        <i class="bi bi-calendar-event"></i> 
                                        <?= date('d/m/Y', strtotime($estudiante['fecha_matricula'])) ?>
                                    <?php else: ?>
                                        <span class="text-muted">No registrado</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-label">Estado</div>
                                <div class="info-value">
                                    <?php if ($estudiante['estado_matricula'] == 'ACTIVO'): ?>
                                        <span class="badge bg-success fs-6">
                                            <i class="bi bi-check-circle"></i> ACTIVO
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary fs-6"><?= esc($estudiante['estado_matricula'] ?? 'SIN MATRÍCULA') ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <?php if (!empty($estudiante['turno'])): ?>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="info-label">Turno</div>
                                    <div class="info-value">
                                        <span class="badge bg-info">
                                            <?= esc($estudiante['turno']) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($estudiante['observaciones']): ?>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="info-label">Observaciones</div>
                                    <div class="info-value">
                                        <div class="alert alert-info mb-0">
                                            <?= nl2br(esc($estudiante['observaciones'])) ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- APODERADOS -->
                    <div class="info-card">
                        <h5 class="border-bottom pb-2 mb-3">
                            <i class="bi bi-people-fill text-info me-2"></i>Mis Apoderados
                        </h5>
                        <?php if (!empty($apoderados)): ?>
                            <div class="list-group">
                                <?php foreach ($apoderados as $apod): ?>
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1">
                                                    <?= esc($apod['nombre_completo']) ?>
                                                    <?php if ($apod['es_principal']): ?>
                                                        <span class="badge bg-warning text-dark">Principal</span>
                                                    <?php endif; ?>
                                                </h6>
                                                <p class="mb-1">
                                                    <small>
                                                        <i class="bi bi-person"></i> <strong>Relación:</strong> <?= esc($apod['relacion']) ?><br>
                                                        <i class="bi bi-card-text"></i> <strong>DNI:</strong> <?= esc($apod['dni']) ?><br>
                                                        <?php if ($apod['telefono']): ?>
                                                            <i class="bi bi-telephone"></i> <strong>Teléfono:</strong> <?= esc($apod['telefono']) ?><br>
                                                        <?php endif; ?>
                                                        <?php if ($apod['email']): ?>
                                                            <i class="bi bi-envelope"></i> <strong>Email:</strong> <?= esc($apod['email']) ?>
                                                        <?php endif; ?>
                                                    </small>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <strong>Sin apoderados asignados</strong>
                                <p class="mb-0">No tienes apoderados registrados.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- COLUMNA DERECHA -->
                <div class="col-md-4">
                    <!-- FOTO DEL ESTUDIANTE -->
                    <div class="info-card text-center">
                        <h5 class="border-bottom pb-2 mb-3">
                            <i class="bi bi-person-circle text-primary me-2"></i>Mi Foto
                        </h5>
                        <?php if (!empty($estudiante['foto'])): ?>
                            <img src="<?= base_url($estudiante['foto']) ?>" 
                                 alt="Foto de <?= $estudiante['nombres'] ?>" 
                                 class="rounded-circle mx-auto mb-3" 
                                 style="width: 150px; height: 150px; object-fit: cover; border: 4px solid #991B1B;">
                        <?php else: ?>
                            <div class="user-avatar mx-auto mb-3" style="width: 150px; height: 150px; font-size: 64px; background: linear-gradient(135deg, #991B1B 0%, #DC2626 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                                <?= strtoupper(substr($estudiante['nombres'], 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                        <h5><?= esc($estudiante['nombres']) ?> <?= esc($estudiante['apellidos']) ?></h5>
                        <p class="text-muted">Estudiante</p>
                    </div>

                    <!-- CÓDIGO QR -->
                    <div class="info-card">
                        <h5 class="border-bottom pb-2 mb-3 text-center">
                            <i class="bi bi-qr-code text-success me-2"></i>Código QR
                        </h5>
                        <div class="qr-container">
                            <?php if (!empty($estudiante['codigo_qr'])): ?>
                                <div id="qrcode" class="mb-3"></div>
                                <p class="mb-2"><strong>Código:</strong></p>
                                <code class="d-block mb-3"><?= esc($estudiante['codigo_qr']) ?></code>
                                <button class="btn btn-success btn-sm" onclick="descargarQR()">
                                    <i class="bi bi-download me-2"></i>Descargar QR
                                </button>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <i class="bi bi-exclamation-triangle"></i>
                                    <p>Código QR no generado aún</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- ACCIONES RÁPIDAS -->
                    <div class="info-card">
                        <h5 class="border-bottom pb-2 mb-3">
                            <i class="bi bi-lightning-fill text-warning me-2"></i>Acciones Rápidas
                        </h5>
                        <div class="d-grid gap-2">
                            <a href="<?= base_url('index.php/estudiante/carnet') ?>" class="btn btn-success">
                                <i class="bi bi-person-badge me-2"></i>Ver Mi Carnet
                            </a>
                            <a href="<?= base_url('index.php/estudiante/asistencias') ?>" class="btn btn-primary">
                                <i class="bi bi-calendar-check me-2"></i>Mis Asistencias
                            </a>
                            <a href="<?= base_url('index.php/estudiante/dashboard') ?>" class="btn btn-secondary">
                                <i class="bi bi-house me-2"></i>Ir al Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    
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

        // Generar QR Code
        <?php if (!empty($estudiante['codigo_qr'])): ?>
        const qrcode = new QRCode(document.getElementById("qrcode"), {
            text: "<?= esc($estudiante['codigo_qr']) ?>",
            width: 200,
            height: 200,
            colorDark: "#000000",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });

        function descargarQR() {
            const canvas = document.querySelector('#qrcode canvas');
            const url = canvas.toDataURL("image/png");
            const link = document.createElement('a');
            link.download = 'QR_<?= esc($estudiante['dni']) ?>_<?= esc($estudiante['apellidos']) ?>.png';
            link.href = url;
            link.click();
        }
        <?php endif; ?>
    </script>
</body>
</html>
