<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>

<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle"><i class="bi bi-list"></i></button>
                <div>
                    <h4>Registrar Estudiante</h4>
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
                <h2><i class="bi bi-person-plus me-2"></i>Registrar Nuevo Estudiante</h2>
                <a href="<?= base_url('index.php/admin/estudiantes') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Volver
                </a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form action="<?= base_url('index.php/admin/estudiantes/store') ?>" method="POST">
                        
                        <h5 class="mb-3"><i class="bi bi-person-circle me-2"></i>Datos del Usuario</h5>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Apellidos <span class="text-danger">*</span></label>
                                <input type="text" name="apellidos" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nombres <span class="text-danger">*</span></label>
                                <input type="text" name="nombres" class="form-control" required>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Usuario (Login) <span class="text-danger">*</span></label>
                                <input type="text" name="nomusuario" class="form-control" required>
                                <small class="text-muted">Usado para iniciar sesión</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Contraseña <span class="text-danger">*</span></label>
                                <input type="password" name="claveacceso" class="form-control" required>
                            </div>
                        </div>

                        <hr>

                        <h5 class="mb-3"><i class="bi bi-person-badge me-2"></i>Datos del Estudiante</h5>
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label class="form-label">DNI <span class="text-danger">*</span></label>
                                <input type="text" name="dni" class="form-control" maxlength="8" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Fecha de Nacimiento <span class="text-danger">*</span></label>
                                <input type="date" name="fecha_nacimiento" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Teléfono</label>
                                <input type="text" name="telefono" class="form-control">
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Dirección</label>
                                <input type="text" name="direccion" class="form-control">
                            </div>
                        </div>

                        <hr>

                        <h5 class="mb-3"><i class="bi bi-people me-2"></i>Datos del Apoderado</h5>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Nombre del Apoderado</label>
                                <input type="text" name="nombre_apoderado" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Teléfono del Apoderado</label>
                                <input type="text" name="telefono_apoderado" class="form-control">
                            </div>
                        </div>

                        <hr>

                        <h5 class="mb-3"><i class="bi bi-door-open me-2"></i>Matrícula (Opcional)</h5>
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <label class="form-label">Asignar a Grupo</label>
                                <select name="idgrupo" class="form-select">
                                    <option value="">-- Sin asignar --</option>
                                    <?php if (!empty($grupos)): ?>
                                        <?php foreach ($grupos as $grupo): ?>
                                            <option value="<?= $grupo['idgrupo'] ?>">
                                                <?= $grupo['nivel'] ?> - <?= $grupo['grado'] ?><?= $grupo['seccion'] ?> 
                                                (<?= $grupo['alectivo'] ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <small class="text-muted">Puedes asignar al estudiante a un grupo ahora o después</small>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Nota:</strong> El código QR se generará automáticamente al crear el estudiante.
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Registrar Estudiante
                            </button>
                            <a href="<?= base_url('index.php/admin/estudiantes') ?>" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
