<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>

<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle"><i class="bi bi-list"></i></button>
                <div>
                    <h4>Editar Docente</h4>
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
                <h2><i class="bi bi-pencil-square me-2"></i>Editar Docente</h2>
                <a href="<?= base_url('index.php/admin/docentes') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Volver
                </a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form action="<?= base_url('index.php/admin/docentes/update/' . $docente['iddocente']) ?>" method="POST">
                        
                        <div class="alert alert-warning">
                            <i class="bi bi-lock-fill me-2"></i>
                            <strong>Información de Acceso:</strong> Usuario: <code><?= $docente['nomusuario'] ?></code> 
                            <br><small>El usuario y contraseña no se pueden modificar desde este formulario.</small>
                        </div>

                        <h5 class="mb-3"><i class="bi bi-person-workspace me-2"></i>Datos del Docente</h5>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Apellidos <span class="text-danger">*</span></label>
                                <input type="text" name="apellidos" class="form-control" 
                                       value="<?= $docente['apellidos'] ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nombres <span class="text-danger">*</span></label>
                                <input type="text" name="nombres" class="form-control" 
                                       value="<?= $docente['nombres'] ?>" required>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label class="form-label">DNI <span class="text-danger">*</span></label>
                                <input type="text" name="dni" class="form-control" 
                                       value="<?= $docente['dni'] ?>" maxlength="8" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Fecha de Nacimiento</label>
                                <input type="date" name="fecha_nacimiento" class="form-control" 
                                       value="<?= $docente['fecha_nacimiento'] ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Fecha de Ingreso</label>
                                <input type="date" name="fecha_ingreso" class="form-control" 
                                       value="<?= $docente['fecha_ingreso'] ?>">
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Especialidad</label>
                                <input type="text" name="especialidad" class="form-control" 
                                       value="<?= $docente['especialidad'] ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Teléfono</label>
                                <input type="text" name="telefono" class="form-control" 
                                       value="<?= $docente['telefono'] ?>">
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?= $docente['email'] ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Dirección</label>
                                <input type="text" name="direccion" class="form-control" 
                                       value="<?= $docente['direccion'] ?>">
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save me-2"></i>Guardar Cambios
                            </button>
                            <a href="<?= base_url('index.php/admin/docentes') ?>" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
