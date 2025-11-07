<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>

<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

<div class="main-content">
    <!-- Header de la página -->
    <div class="header">
        <div class="header-left">
            <button class="menu-toggle" id="menuToggle">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <h4>Editar Usuario</h4>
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

    <!-- Contenido principal -->
    <div class="dashboard-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-pencil me-2"></i>Editar Usuario</h2>
            <a href="<?= base_url('index.php/admin/usuarios') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-2"></i>Volver
            </a>
        </div>

        <?php if(session()->has('errors')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>¡Error!</strong> Por favor corrige los siguientes errores:
                <ul class="mb-0 mt-2">
                    <?php foreach(session('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <form action="<?= base_url('index.php/admin/usuarios/update/' . $usuario['id']) ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombres" class="form-label">Nombres <span class="text-danger">*</span></label>
                            <input type="text" name="nombres" id="nombres" class="form-control" 
                                   value="<?= esc($usuario['nombres']) ?>" maxlength="100" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="apellidos" class="form-label">Apellidos <span class="text-danger">*</span></label>
                            <input type="text" name="apellidos" id="apellidos" class="form-control" 
                                   value="<?= esc($usuario['apellidos']) ?>" maxlength="100" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nomusuario" class="form-label">Nombre de Usuario <span class="text-danger">*</span></label>
                            <input type="text" name="nomusuario" id="nomusuario" class="form-control" 
                                   value="<?= esc($usuario['nomusuario']) ?>" maxlength="100" required>
                            <small class="text-muted">Debe ser único en el sistema</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="nivelacceso" class="form-label">Nivel de Acceso <span class="text-danger">*</span></label>
                            <select name="nivelacceso" id="nivelacceso" class="form-select" required>
                                <option value="ADMIN" <?= $usuario['nivelacceso'] == 'ADMIN' ? 'selected' : '' ?>>Administrador</option>
                                <option value="DOCENTE" <?= $usuario['nivelacceso'] == 'DOCENTE' ? 'selected' : '' ?>>Docente</option>
                                <option value="ESTUDIANTE" <?= $usuario['nivelacceso'] == 'ESTUDIANTE' ? 'selected' : '' ?>>Estudiante</option>
                            </select>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Cambiar contraseña:</strong> Deja los campos en blanco si no deseas cambiar la contraseña actual.
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="claveacceso" class="form-label">Nueva Contraseña (opcional)</label>
                            <input type="password" name="claveacceso" id="claveacceso" class="form-control" minlength="6">
                            <small class="text-muted">Mínimo 6 caracteres</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="confirmar_clave" class="form-label">Confirmar Nueva Contraseña</label>
                            <input type="password" name="confirmar_clave" id="confirmar_clave" class="form-control" minlength="6">
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Actualizar Usuario
                        </button>
                        <a href="<?= base_url('index.php/admin/usuarios') ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Validar que las contraseñas coincidan si se ingresan
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelector('form').addEventListener('submit', function(e) {
            const clave = document.getElementById('claveacceso').value;
            const confirmar = document.getElementById('confirmar_clave').value;
            
            if (clave || confirmar) {
                if (clave !== confirmar) {
                    e.preventDefault();
                    alert('Las contraseñas no coinciden. Por favor verifica.');
                    document.getElementById('confirmar_clave').focus();
                }
            }
        });
    });
</script>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
