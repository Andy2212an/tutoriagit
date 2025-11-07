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
                <h2><i class="bi bi-person-plus me-2"></i><?= $title ?></h2>
                <a href="<?= base_url('index.php/admin/personas') ?>" class="btn btn-secondary">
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
                    <form id="formPersona" action="<?= base_url('index.php/admin/personas/guardar') ?>" method="POST" enctype="multipart/form-data">
                        
                        <h5 class="mb-3"><i class="bi bi-person-vcard me-2"></i>Información Personal</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Apellidos <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="apellidos" 
                                           value="<?= old('apellidos') ?>" required
                                           style="text-transform: uppercase;"
                                           placeholder="Ej: GARCÍA LÓPEZ">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nombres <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="nombres" 
                                           value="<?= old('nombres') ?>" required
                                           style="text-transform: uppercase;"
                                           placeholder="Ej: JUAN CARLOS">
                                </div>
                        </div>

                        <!-- Tipo y número de documento -->
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Tipo de Documento <span class="text-danger">*</span></label>
                                    <select class="form-select" name="tipo_documento" required>
                                        <option value="DNI" <?= old('tipo_documento') == 'DNI' ? 'selected' : '' ?>>DNI</option>
                                        <option value="PASAPORTE" <?= old('tipo_documento') == 'PASAPORTE' ? 'selected' : '' ?>>Pasaporte</option>
                                        <option value="CARNET_EXTRANJERIA" <?= old('tipo_documento') == 'CARNET_EXTRANJERIA' ? 'selected' : '' ?>>Carnet de Extranjería</option>
                                        <option value="OTRO" <?= old('tipo_documento') == 'OTRO' ? 'selected' : '' ?>>Otro</option>
                                    </select>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Número de Documento <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="dni" id="numero_documento"
                                           value="<?= old('dni') ?>" required 
                                           maxlength="20"
                                           placeholder="Ej: 12345678">
                                    <small class="text-muted">Debe ser único en el sistema</small>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Género <span class="text-danger">*</span></label>
                                    <select class="form-select" name="genero" required>
                                        <option value="">Seleccione...</option>
                                        <option value="MASCULINO" <?= old('genero') == 'MASCULINO' ? 'selected' : '' ?>>Masculino</option>
                                        <option value="FEMENINO" <?= old('genero') == 'FEMENINO' ? 'selected' : '' ?>>Femenino</option>
                                    </select>
                                </div>
                        </div>

                        <!-- Fecha de nacimiento y dirección -->
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Fecha de Nacimiento <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="fecha_nacimiento" 
                                           value="<?= old('fecha_nacimiento') ?>" required>
                                </div>

                                <div class="col-md-8 mb-3">
                                    <label class="form-label">Dirección</label>
                                    <input type="text" class="form-control" name="direccion" 
                                           value="<?= old('direccion') ?>"
                                           placeholder="Dirección completa">
                                </div>
                        </div>

                        <!-- Foto (opcional) -->
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Foto (opcional)</label>
                                    <input type="file" class="form-control" name="foto" accept="image/*">
                                    <small class="text-muted">Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 2MB</small>
                                </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3"><i class="bi bi-person-badge text-primary me-2"></i>Tipo de Persona</h5>
                        
                        <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">¿Qué rol tendrá esta persona? <span class="text-danger">*</span></label>
                                    <select class="form-select" name="tipo_persona" id="tipo_persona" required>
                                        <option value="">Seleccione un rol...</option>
                                        <option value="NINGUNO" <?= old('tipo_persona') == 'NINGUNO' ? 'selected' : '' ?>>
                                            Solo Persona (sin rol específico)
                                        </option>
                                        <option value="ESTUDIANTE" <?= old('tipo_persona') == 'ESTUDIANTE' ? 'selected' : '' ?>>
                                            Estudiante
                                        </option>
                                        <option value="APODERADO" <?= old('tipo_persona') == 'APODERADO' ? 'selected' : '' ?>>
                                            Apoderado
                                        </option>
                                    </select>
                                    <small class="text-muted">
                                        Este dato es solo informativo. Los usuarios se crean al matricular o registrar como docente.
                                    </small>
                                </div>

                                <div class="col-md-6 mb-3" id="relacion_container" style="display: none;">
                                    <label class="form-label">Relación con el Estudiante</label>
                                    <select class="form-select" name="relacion" id="relacion">
                                        <option value="PADRE">Padre</option>
                                        <option value="MADRE">Madre</option>
                                        <option value="TUTOR">Tutor/a</option>
                                        <option value="ABUELO">Abuelo/a</option>
                                        <option value="TIO">Tío/a</option>
                                        <option value="HERMANO">Hermano/a</option>
                                        <option value="OTRO">Otro</option>
                                    </select>
                                    <small class="text-muted">Solo para apoderados</small>
                                </div>
                        </div>

                        <!-- Contacto (solo para apoderados) -->
                            <div class="row" id="contacto_container" style="display: none;">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" id="label_telefono">Teléfono <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="telefono" id="telefono"
                                           value="<?= old('telefono') ?>"
                                           maxlength="15"
                                           placeholder="Ej: 987654321">
                                    <small class="text-muted text-info">Obligatorio para apoderados</small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label" id="label_email">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" name="email" id="email"
                                           value="<?= old('email') ?>"
                                           placeholder="ejemplo@correo.com">
                                    <small class="text-muted text-info">Obligatorio para apoderados</small>
                                </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Importante:</strong> Este módulo solo registra la información personal. 
                            Los usuarios de acceso se crean automáticamente a partir del <strong>DNI</strong> en:
                            <ul class="mb-0 mt-2">
                                <li><strong>Docentes:</strong> Al registrar un docente → Usuario: <code>DNI@gmail.com</code> | Contraseña: <code>123456</code></li>
                                <li><strong>Estudiantes:</strong> Al matricular un estudiante → Usuario: <code>DNI@gmail.com</code> | Contraseña: <code>123456</code></li>
                                <li><strong>Ejemplo:</strong> DNI <code>12345678</code> → Usuario: <code>12345678@gmail.com</code></li>
                            </ul>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Guardar Persona
                            </button>
                            <a href="<?= base_url('index.php/admin/personas') ?>" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>

        // Validación dinámica según tipo de persona
        document.getElementById('tipo_persona').addEventListener('change', function() {
            const relacionContainer = document.getElementById('relacion_container');
            const relacionSelect = document.getElementById('relacion');
            const contactoContainer = document.getElementById('contacto_container');
            const telefonoInput = document.getElementById('telefono');
            const emailInput = document.getElementById('email');
            
            if (this.value === 'APODERADO') {
                // Mostrar campos de relación y contacto
                relacionContainer.style.display = 'block';
                relacionSelect.required = true;
                
                contactoContainer.style.display = 'flex';
                telefonoInput.required = true;
                emailInput.required = true;
                
            } else {
                // Ocultar campos de relación y contacto
                relacionContainer.style.display = 'none';
                relacionSelect.required = false;
                
                contactoContainer.style.display = 'none';
                telefonoInput.required = false;
                emailInput.required = false;
                telefonoInput.value = '';
                emailInput.value = '';
            }
        });

        // Validar formulario antes de enviar
        document.querySelector('form').addEventListener('submit', function(e) {
            const tipoPersona = document.getElementById('tipo_persona').value;
            
            if (!tipoPersona) {
                e.preventDefault();
                alert('Por favor seleccione el tipo de persona');
                return false;
            }
            
            if (tipoPersona === 'APODERADO') {
                const relacion = document.getElementById('relacion').value;
                const telefono = document.getElementById('telefono').value;
                const email = document.getElementById('email').value;
                
                if (!relacion) {
                    e.preventDefault();
                    alert('Por favor seleccione la relación del apoderado');
                    return false;
                }
                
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
            }
        });
    </script>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
