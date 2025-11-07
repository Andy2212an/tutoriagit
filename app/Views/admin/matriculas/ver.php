<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>
    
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

<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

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
                        <span>Administrador</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="dashboard-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-person-badge me-2"></i><?= $title ?></h2>
                <div class="btn-group">
                    <a href="<?= base_url('index.php/admin/matriculas') ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Volver
                    </a>
                    <a href="<?= base_url('index.php/admin/matriculas/carnet/'.$matricula['idmatricula']) ?>" 
                       class="btn btn-success" target="_blank">
                        <i class="bi bi-person-badge me-2"></i>Ver Carnet
                    </a>
                    <a href="<?= base_url('index.php/admin/matriculas/editar/'.$matricula['idmatricula']) ?>" 
                       class="btn btn-warning">
                        <i class="bi bi-pencil me-2"></i>Editar
                    </a>
                </div>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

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
                                    <span class="badge bg-secondary fs-6"><?= esc($matricula['dni']) ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-label">Usuario de Acceso</div>
                                <div class="info-value">
                                    <code><?= esc($matricula['nomusuario']) ?></code>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="info-label">Apellidos y Nombres</div>
                                <div class="info-value">
                                    <strong><?= esc($matricula['apellidos']) ?>, <?= esc($matricula['nombres']) ?></strong>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="info-label">Fecha de Nacimiento</div>
                                <div class="info-value">
                                    <?php if ($matricula['fecha_nacimiento']): ?>
                                        <?= date('d/m/Y', strtotime($matricula['fecha_nacimiento'])) ?>
                                        <br><small class="text-muted">
                                            <?php
                                            $edad = date_diff(date_create($matricula['fecha_nacimiento']), date_create('today'))->y;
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
                                    <?= $matricula['telefono'] ? '<i class="bi bi-telephone"></i> '.esc($matricula['telefono']) : '<span class="text-muted">-</span>' ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-label">Email</div>
                                <div class="info-value">
                                    <?= $matricula['email'] ? '<i class="bi bi-envelope"></i> '.esc($matricula['email']) : '<span class="text-muted">-</span>' ?>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="info-label">Dirección</div>
                                <div class="info-value">
                                    <?= $matricula['direccion'] ? '<i class="bi bi-geo-alt"></i> '.esc($matricula['direccion']) : '<span class="text-muted">-</span>' ?>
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
                                    <span class="badge bg-primary fs-6">
                                        <?= esc($matricula['nivel']) ?> <?= esc($matricula['grado']) ?>-<?= esc($matricula['seccion']) ?>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-label">Año Lectivo</div>
                                <div class="info-value">
                                    <strong><?= esc($matricula['alectivo']) ?></strong>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-label">Fecha de Matrícula</div>
                                <div class="info-value">
                                    <i class="bi bi-calendar-event"></i> 
                                    <?= date('d/m/Y', strtotime($matricula['fecha_matricula'])) ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-label">Estado</div>
                                <div class="info-value">
                                    <?php if ($matricula['estado'] == 'ACTIVO'): ?>
                                        <span class="badge bg-success fs-6">
                                            <i class="bi bi-check-circle"></i> ACTIVO
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary fs-6"><?= esc($matricula['estado']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <?php if ($matricula['observaciones']): ?>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="info-label">Observaciones</div>
                                    <div class="info-value">
                                        <div class="alert alert-info mb-0">
                                            <?= nl2br(esc($matricula['observaciones'])) ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- APODERADOS -->
                    <div class="info-card">
                        <h5 class="border-bottom pb-2 mb-3">
                            <i class="bi bi-people-fill text-info me-2"></i>Apoderados Asignados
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
                                            <a href="<?= base_url('index.php/admin/personas/ver/'.$apod['idpersona']) ?>" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <strong>Sin apoderados asignados</strong>
                                <p class="mb-0">Este estudiante no tiene apoderados registrados.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- COLUMNA DERECHA -->
                <div class="col-md-4">
                    <!-- CÓDIGO QR -->
                    <div class="info-card">
                        <h5 class="border-bottom pb-2 mb-3 text-center">
                            <i class="bi bi-qr-code text-success me-2"></i>Código QR
                        </h5>
                        <div class="qr-container">
                            <?php if (!empty($matricula['codigo_qr'])): ?>
                                <div id="qrcode" class="mb-3"></div>
                                <p class="mb-2"><strong>Código:</strong></p>
                                <code class="d-block mb-3"><?= esc($matricula['codigo_qr']) ?></code>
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
                            <a href="<?= base_url('index.php/admin/matriculas/carnet/'.$matricula['idmatricula']) ?>" 
                               class="btn btn-success" target="_blank">
                                <i class="bi bi-person-badge me-2"></i>Generar Carnet
                            </a>
                            <a href="<?= base_url('index.php/admin/personas/editar/'.$matricula['idpersona']) ?>" 
                               class="btn btn-primary">
                                <i class="bi bi-pencil me-2"></i>Editar Datos Personales
                            </a>
                            <a href="<?= base_url('index.php/admin/matriculas/editar/'.$matricula['idmatricula']) ?>" 
                               class="btn btn-warning">
                                <i class="bi bi-folder-check me-2"></i>Editar Matrícula
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    
    <script>
        <?php if (!empty($matricula['codigo_qr'])): ?>
        // Generar QR Code
        const qrcode = new QRCode(document.getElementById("qrcode"), {
            text: "<?= esc($matricula['codigo_qr']) ?>",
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
            link.download = 'QR_<?= esc($matricula['dni']) ?>_<?= esc($matricula['apellidos']) ?>.png';
            link.href = url;
            link.click();
        }
        <?php endif; ?>
    </script>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
