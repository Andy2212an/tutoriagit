<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>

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
                <h2><i class="bi bi-pencil-square me-2"></i><?= $title ?></h2>
                <a href="<?= base_url('index.php/admin/personas/ver/'.$persona['idpersona']) ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Volver
                </a>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-circle-fill me-2"></i><?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session('errors')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-circle-fill me-2"></i><strong>Errores de validación:</strong>
                    <ul class="mb-0 mt-2">
                        <?php foreach (session('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <form action="<?= base_url('index.php/admin/personas/actualizar/'.$persona['idpersona']) ?>" method="POST" enctype="multipart/form-data">
                        
                        <h5 class="mb-3"><i class="bi bi-person-vcard me-2"></i>Información Personal</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Apellidos <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="apellidos" 
                                           value="<?= esc($persona['apellidos']) ?>" required
                                           style="text-transform: uppercase;"
                                           placeholder="Ej: GARCÍA LÓPEZ">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nombres <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="nombres" 
                                           value="<?= esc($persona['nombres']) ?>" required
                                           style="text-transform: uppercase;"
                                           placeholder="Ej: JUAN CARLOS">
                                </div>
                        </div>

                        <!-- Tipo y número de documento -->
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Tipo de Documento <span class="text-danger">*</span></label>
                                    <select class="form-select" name="tipo_documento" required>
                                        <option value="DNI" <?= $persona['tipo_documento'] == 'DNI' ? 'selected' : '' ?>>DNI</option>
                                        <option value="PASAPORTE" <?= $persona['tipo_documento'] == 'PASAPORTE' ? 'selected' : '' ?>>Pasaporte</option>
                                        <option value="CARNET_EXTRANJERIA" <?= $persona['tipo_documento'] == 'CARNET_EXTRANJERIA' ? 'selected' : '' ?>>Carnet de Extranjería</option>
                                        <option value="OTRO" <?= $persona['tipo_documento'] == 'OTRO' ? 'selected' : '' ?>>Otro</option>
                                    </select>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Número de Documento <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="dni"
                                           value="<?= esc($persona['dni']) ?>" required 
                                           maxlength="20"
                                           placeholder="Ej: 12345678">
                                    <small class="text-muted">Debe ser único en el sistema</small>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Género <span class="text-danger">*</span></label>
                                    <select class="form-select" name="genero" required>
                                        <option value="">Seleccione...</option>
                                        <option value="MASCULINO" <?= $persona['genero'] == 'MASCULINO' ? 'selected' : '' ?>>Masculino</option>
                                        <option value="FEMENINO" <?= $persona['genero'] == 'FEMENINO' ? 'selected' : '' ?>>Femenino</option>
                                    </select>
                                </div>
                        </div>

                        <!-- Fecha de nacimiento y dirección -->
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Fecha de Nacimiento <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="fecha_nacimiento" 
                                           value="<?= esc($persona['fecha_nacimiento']) ?>" required>
                                </div>

                                <div class="col-md-8 mb-3">
                                    <label class="form-label">Dirección</label>
                                    <input type="text" class="form-control" name="direccion" 
                                           value="<?= esc($persona['direccion']) ?>"
                                           placeholder="Dirección completa">
                                </div>
                        </div>

                        <!-- Contacto -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" id="label_telefono">
                                        Teléfono
                                        <?php if ($persona['tipo_persona'] === 'APODERADO'): ?>
                                            <span class="text-danger">*</span>
                                        <?php endif; ?>
                                    </label>
                                    <input type="text" class="form-control" name="telefono" id="telefono"
                                           value="<?= esc($persona['telefono']) ?>"
                                           maxlength="15"
                                           placeholder="Ej: 987654321"
                                           <?= $persona['tipo_persona'] === 'APODERADO' ? 'required' : '' ?>>
                                    <?php if ($persona['tipo_persona'] === 'APODERADO'): ?>
                                        <small class="text-muted">Obligatorio para apoderados</small>
                                    <?php elseif ($persona['tipo_persona'] === 'ESTUDIANTE'): ?>
                                        <small class="text-muted">Opcional para estudiantes</small>
                                    <?php endif; ?>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label" id="label_email">
                                        Email
                                        <?php if ($persona['tipo_persona'] === 'APODERADO'): ?>
                                            <span class="text-danger">*</span>
                                        <?php endif; ?>
                                    </label>
                                    <input type="email" class="form-control" name="email" id="email"
                                           value="<?= esc($persona['email']) ?>"
                                           placeholder="ejemplo@correo.com"
                                           <?= $persona['tipo_persona'] === 'APODERADO' ? 'required' : '' ?>>
                                    <?php if ($persona['tipo_persona'] === 'APODERADO'): ?>
                                        <small class="text-muted">Obligatorio para apoderados</small>
                                    <?php elseif ($persona['tipo_persona'] === 'ESTUDIANTE'): ?>
                                        <small class="text-muted">Opcional para estudiantes</small>
                                    <?php endif; ?>
                                </div>
                        </div>

                        <!-- Foto (opcional) -->
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Foto (opcional)</label>
                                    <?php if (!empty($persona['foto'])): ?>
                                        <div class="mb-2">
                                            <img src="<?= base_url($persona['foto']) ?>" alt="Foto actual" 
                                                 class="img-thumbnail" style="max-width: 150px; max-height: 150px;">
                                            <br><small class="text-muted">Foto actual: <?= basename($persona['foto']) ?></small>
                                        </div>
                                    <?php endif; ?>
                                    <input type="file" class="form-control" name="foto" accept="image/*">
                                    <small class="text-muted">Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 2MB. Dejar vacío para mantener la foto actual.</small>
                                </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3"><i class="bi bi-person-badge text-primary me-2"></i>Tipo de Persona</h5>
                        
                        <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Rol de la Persona</label>
                                    <input type="hidden" name="tipo_persona" id="tipo_persona" value="<?= esc($persona['tipo_persona'] ?? 'NINGUNO') ?>">
                                    <input type="text" class="form-control" 
                                           value="<?= esc($persona['tipo_persona'] ?? 'NINGUNO') ?>" 
                                           disabled>
                                    <small class="text-muted">El tipo de persona no se puede modificar desde aquí.</small>
                                </div>

                                <?php if ($persona['tipo_persona'] === 'APODERADO'): ?>
                                <div class="col-md-6 mb-3" id="relacion_container">
                                    <label class="form-label">Relación con el Estudiante</label>
                                    <select class="form-select" name="relacion" id="relacion">
                                        <option value="PADRE" <?= ($persona['apoderado_relacion'] ?? '') == 'PADRE' ? 'selected' : '' ?>>Padre</option>
                                        <option value="MADRE" <?= ($persona['apoderado_relacion'] ?? '') == 'MADRE' ? 'selected' : '' ?>>Madre</option>
                                        <option value="TUTOR" <?= ($persona['apoderado_relacion'] ?? '') == 'TUTOR' ? 'selected' : '' ?>>Tutor/a</option>
                                        <option value="ABUELO" <?= ($persona['apoderado_relacion'] ?? '') == 'ABUELO' ? 'selected' : '' ?>>Abuelo/a</option>
                                        <option value="TIO" <?= ($persona['apoderado_relacion'] ?? '') == 'TIO' ? 'selected' : '' ?>>Tío/a</option>
                                        <option value="HERMANO" <?= ($persona['apoderado_relacion'] ?? '') == 'HERMANO' ? 'selected' : '' ?>>Hermano/a</option>
                                        <option value="OTRO" <?= ($persona['apoderado_relacion'] ?? '') == 'OTRO' ? 'selected' : '' ?>>Otro</option>
                                    </select>
                                    <small class="text-muted">Solo para apoderados</small>
                                </div>
                                <?php endif; ?>
                        </div>

                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Importante:</strong> Los cambios realizados aquí afectarán a todos los 
                            registros vinculados (estudiante, apoderado, docente, usuario).
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Guardar Cambios
                            </button>
                            <a href="<?= base_url('index.php/admin/personas/ver/'.$persona['idpersona']) ?>" 
                               class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Validar formulario antes de enviar si es apoderado
        document.querySelector('form').addEventListener('submit', function(e) {
            const tipoPersona = document.getElementById('tipo_persona').value;
            
            if (tipoPersona === 'APODERADO') {
                const telefono = document.getElementById('telefono').value;
                const email = document.getElementById('email').value;
                const relacion = document.getElementById('relacion')?.value;
                
                if (!telefono) {
                    e.preventDefault();
                    alert('El teléfono es obligatorio para apoderados');
                    return false;
                }
                
                if (!email) {
                    e.preventDefault();
                    alert('El email es obligatorio para apoderados');
                    return false;
                }
                
                if (relacion !== undefined && !relacion) {
                    e.preventDefault();
                    alert('Por favor seleccione la relación del apoderado');
                    return false;
                }
            }
        });
    </script>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
