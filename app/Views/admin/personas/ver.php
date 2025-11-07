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
                    <h4><?= $title ?></h4>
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-person-circle me-2"></i><?= $title ?></h2>
                <div class="btn-group">
                    <a href="<?= base_url('index.php/admin/personas') ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Volver
                    </a>
                    <a href="<?= base_url('index.php/admin/personas/editar/'.$persona['idpersona']) ?>" class="btn btn-warning">
                        <i class="bi bi-pencil me-2"></i>Editar
                    </a>
                </div>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-2"></i><?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                    <!-- Columna lateral con foto -->
                    <div class="col-md-4 mb-4">
                        <div class="info-card text-center">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="bi bi-image text-primary me-2"></i>Fotografía
                            </h5>
                            <?php if (!empty($persona['foto']) && file_exists(FCPATH . $persona['foto'])): ?>
                                <img src="<?= base_url($persona['foto']) ?>" 
                                     alt="Foto de <?= esc($persona['nombres']) ?>" 
                                     class="img-fluid rounded mb-3" 
                                     style="max-width: 250px; max-height: 350px; object-fit: cover; border: 3px solid #dee2e6;">
                            <?php else: ?>
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                     style="height: 300px;">
                                    <div class="text-center">
                                        <i class="bi bi-person-circle" style="font-size: 100px; color: #dee2e6;"></i>
                                        <p class="text-muted mt-2">Sin fotografía</p>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="mt-3">
                                <span class="badge bg-<?= $persona['activo'] ? 'success' : 'secondary' ?>">
                                    <?= $persona['activo'] ? 'ACTIVO' : 'INACTIVO' ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Columna principal -->
                    <div class="col-md-8">
                        <!-- Datos Personales -->
                        <div class="info-card">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="bi bi-person-vcard text-primary me-2"></i>Datos Personales
                            </h5>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="info-label">Apellidos y Nombres</div>
                                    <div class="info-value">
                                        <h4><?= esc($persona['apellidos']) ?>, <?= esc($persona['nombres']) ?></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="info-label">Tipo de Documento</div>
                                    <div class="info-value">
                                        <span class="badge bg-info"><?= esc($persona['tipo_documento'] ?? 'DNI') ?></span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-label">Número de Documento</div>
                                    <div class="info-value">
                                        <span class="badge bg-secondary fs-6"><?= esc($persona['dni']) ?></span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-label">Género</div>
                                    <div class="info-value">
                                        <?php
                                        $genero = $persona['genero'] ?? '';
                                        $icon = $genero === 'MASCULINO' ? 'gender-male' : 'gender-female';
                                        $color = $genero === 'MASCULINO' ? 'primary' : 'danger';
                                        ?>
                                        <i class="bi bi-<?= $icon ?> text-<?= $color ?>"></i>
                                        <?= esc($genero) ?>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="info-label">Fecha de Nacimiento</div>
                                    <div class="info-value">
                                        <?php if ($persona['fecha_nacimiento']): ?>
                                            <?= date('d/m/Y', strtotime($persona['fecha_nacimiento'])) ?>
                                            <br><small class="text-muted">
                                                <?php
                                                $edad = date_diff(date_create($persona['fecha_nacimiento']), date_create('today'))->y;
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
                                        <?= $persona['telefono'] ? '<i class="bi bi-telephone"></i> '.esc($persona['telefono']) : '<span class="text-muted">-</span>' ?>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-label">Email</div>
                                    <div class="info-value">
                                        <?= $persona['email'] ? '<i class="bi bi-envelope"></i> '.esc($persona['email']) : '<span class="text-muted">-</span>' ?>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="info-label">Dirección</div>
                                    <div class="info-value">
                                        <?= $persona['direccion'] ? '<i class="bi bi-geo-alt"></i> '.esc($persona['direccion']) : '<span class="text-muted">-</span>' ?>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-label">Fecha de Registro</div>
                                    <div class="info-value">
                                        <small><?= date('d/m/Y H:i', strtotime($persona['created_at'])) ?></small>
                                    </div>
                                </div>
                                <?php if ($persona['updated_at']): ?>
                                <div class="col-md-6">
                                    <div class="info-label">Última Actualización</div>
                                    <div class="info-value">
                                        <small><?= date('d/m/Y H:i', strtotime($persona['updated_at'])) ?></small>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Información de Usuario -->
                        <?php if ($persona['nomusuario']): ?>
                        <div class="info-card">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="bi bi-person-badge text-success me-2"></i>Información de Usuario
                            </h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-label">Usuario de Acceso</div>
                                    <div class="info-value">
                                        <code><?= esc($persona['nomusuario']) ?></code>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-label">Nivel de Acceso</div>
                                    <div class="info-value">
                                        <?php
                                        $badgeClass = [
                                            'ADMIN' => 'danger',
                                            'DOCENTE' => 'info',
                                            'ESTUDIANTE' => 'primary',
                                            'APODERADO' => 'success'
                                        ];
                                        $class = $badgeClass[$persona['nivelacceso']] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?= $class ?>"><?= esc($persona['nivelacceso']) ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Roles Asignados -->
                        <div class="info-card">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="bi bi-people text-warning me-2"></i>Roles en el Sistema
                            </h5>
                            <div class="d-flex gap-2 flex-wrap">
                                <?php if ($persona['idestudiante']): ?>
                                    <span class="badge bg-primary p-2">
                                        <i class="bi bi-person-badge"></i> Estudiante
                                        <?php if (!empty($persona['codigo_qr'])): ?>
                                            <br><small>QR: <?= esc($persona['codigo_qr']) ?></small>
                                        <?php endif; ?>
                                    </span>
                                <?php endif; ?>

                                <?php if ($persona['idapoderado']): ?>
                                    <span class="badge bg-success p-2">
                                        <i class="bi bi-person-check"></i> Apoderado
                                        <?php if (!empty($persona['relacion'])): ?>
                                            <br><small>Relación: <?= esc($persona['relacion']) ?></small>
                                        <?php endif; ?>
                                    </span>
                                <?php endif; ?>

                                <?php if ($persona['iddocente']): ?>
                                    <span class="badge bg-info p-2">
                                        <i class="bi bi-person-workspace"></i> Docente
                                        <?php if ($persona['especialidad']): ?>
                                            <br><small><?= esc($persona['especialidad']) ?></small>
                                        <?php endif; ?>
                                    </span>
                                <?php endif; ?>

                                <?php if (!$persona['idestudiante'] && !$persona['idapoderado'] && !$persona['iddocente']): ?>
                                    <div class="alert alert-info mb-0">
                                        <i class="bi bi-info-circle me-2"></i>
                                        Esta persona no tiene roles asignados aún.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Columna lateral -->
                    <div class="col-md-4">
                        <!-- Vinculaciones -->
                        <?php if ($persona['idestudiante'] && !empty($apoderados)): ?>
                        <div class="info-card">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="bi bi-people-fill text-info me-2"></i>Apoderados
                            </h5>
                            <div class="list-group">
                                <?php foreach ($apoderados as $apod): ?>
                                    <div class="list-group-item">
                                        <h6 class="mb-1">
                                            <?= esc($apod['apellidos']) ?>, <?= esc($apod['nombres']) ?>
                                            <?php if ($apod['es_principal']): ?>
                                                <span class="badge bg-warning text-dark">Principal</span>
                                            <?php endif; ?>
                                        </h6>
                                        <small>
                                            <i class="bi bi-person"></i> <?= esc($apod['relacion']) ?><br>
                                            <i class="bi bi-telephone"></i> <?= esc($apod['telefono']) ?>
                                        </small>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if ($persona['idapoderado'] && !empty($estudiantes)): ?>
                        <div class="info-card">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="bi bi-people-fill text-primary me-2"></i>Estudiantes a Cargo
                            </h5>
                            <div class="list-group">
                                <?php foreach ($estudiantes as $est): ?>
                                    <div class="list-group-item">
                                        <h6 class="mb-1"><?= esc($est['apellidos']) ?>, <?= esc($est['nombres']) ?></h6>
                                        <small>
                                            <i class="bi bi-book"></i> 
                                            <?= esc($est['nivel']) ?> <?= esc($est['grado']) ?>-<?= esc($est['seccion']) ?>
                                        </small>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Acciones -->
                        <div class="info-card">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="bi bi-lightning-fill text-warning me-2"></i>Acciones
                            </h5>
                            <div class="d-grid gap-2">
                                <a href="<?= base_url('index.php/admin/personas/editar/'.$persona['idpersona']) ?>" 
                                   class="btn btn-warning">
                                    <i class="bi bi-pencil me-2"></i>Editar Datos
                                </a>
                                <?php if ($persona['idestudiante']): ?>
                                    <a href="<?= base_url('index.php/admin/matriculas') ?>" class="btn btn-primary">
                                        <i class="bi bi-folder-check me-2"></i>Ver Matrícula
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </div>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
