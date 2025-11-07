<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>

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
                <h2><i class="bi bi-pencil-square me-2"></i><?= $title ?></h2>
                <a href="<?= base_url('index.php/admin/matriculas/ver/'.$matricula['idmatricula']) ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Volver
                </a>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('index.php/admin/matriculas/actualizar/'.$matricula['idmatricula']) ?>" method="POST">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-person-badge me-2"></i>
                            Estudiante: <?= esc($matricula['nombre_completo']) ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Grupo / Aula <span class="text-danger">*</span></label>
                                <select class="form-select" name="idgrupo" required>
                                    <option value="">Seleccione un grupo...</option>
                                    <?php foreach ($grupos as $grupo): ?>
                                        <option value="<?= $grupo['idgrupo'] ?>" 
                                                <?= $grupo['idgrupo'] == $matricula['idgrupo'] ? 'selected' : '' ?>>
                                            <?= $grupo['alectivo'] ?> - <?= $grupo['nivel'] ?> <?= $grupo['grado'] ?>-<?= $grupo['seccion'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de Matrícula <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="fecha_matricula" 
                                       value="<?= esc($matricula['fecha_matricula']) ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Estado <span class="text-danger">*</span></label>
                                <select class="form-select" name="estado" required>
                                    <option value="ACTIVO" <?= $matricula['estado'] == 'ACTIVO' ? 'selected' : '' ?>>
                                        ACTIVO
                                    </option>
                                    <option value="RETIRADO" <?= $matricula['estado'] == 'RETIRADO' ? 'selected' : '' ?>>
                                        RETIRADO
                                    </option>
                                    <option value="TRASLADADO" <?= $matricula['estado'] == 'TRASLADADO' ? 'selected' : '' ?>>
                                        TRASLADADO
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Código QR (Solo lectura)</label>
                                <input type="text" class="form-control" value="<?= esc($matricula['codigo_qr']) ?>" readonly>
                                <small class="text-muted">El código QR se genera automáticamente</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Observaciones</label>
                                <textarea class="form-control" name="observaciones" rows="3"><?= esc($matricula['observaciones'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end gap-2">
                        <a href="<?= base_url('index.php/admin/matriculas/ver/'.$matricula['idmatricula']) ?>" 
                           class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Guardar Cambios
                        </button>
                    </div>
                </div>
            </form>

            <!-- Información adicional -->
            <div class="alert alert-info mt-3">
                <i class="bi bi-info-circle me-2"></i>
                <strong>Nota:</strong> Para editar los datos personales del estudiante o gestionar apoderados, 
                use las opciones en la vista de detalle.
            </div>
        </div>
    </div>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
