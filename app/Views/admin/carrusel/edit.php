<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>

<style>
    .image-preview {
        max-width: 300px;
        max-height: 200px;
        border-radius: 8px;
        margin-top: 10px;
    }

    .current-image {
        max-width: 200px;
        border-radius: 8px;
        border: 2px solid #dee2e6;
        padding: 5px;
    }
</style>

<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle"><i class="bi bi-list"></i></button>
                <div>
                    <h4>Editar Slide</h4>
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
                <h2><i class="bi bi-pencil-square me-2"></i>Editar Slide</h2>
                <a href="<?= base_url('index.php/admin/carrusel') ?>" class="btn btn-secondary">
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
                    <form action="<?= base_url('index.php/admin/carrusel/update/' . $slide['id']) ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                    
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tipo_rol" class="form-label">Tipo de Rol <span class="text-danger">*</span></label>
                                <select name="tipo_rol" id="tipo_rol" class="form-select" required>
                                    <option value="">Selecciona un tipo</option>
                                    <option value="ESTUDIANTE" <?= $slide['tipo_rol'] == 'ESTUDIANTE' ? 'selected' : '' ?>>Estudiante</option>
                                    <option value="DOCENTE" <?= $slide['tipo_rol'] == 'DOCENTE' ? 'selected' : '' ?>>Docente</option>
                                    <option value="ADMIN" <?= $slide['tipo_rol'] == 'ADMIN' ? 'selected' : '' ?>>Administrador</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="orden" class="form-label">Orden <span class="text-danger">*</span></label>
                                <input type="number" name="orden" id="orden" class="form-control" 
                                       value="<?= $slide['orden'] ?>" min="1" required>
                                <small class="text-muted">Define el orden de aparición en el carrusel</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="titulo" class="form-label">Título <span class="text-danger">*</span></label>
                            <input type="text" name="titulo" id="titulo" class="form-control" 
                                   value="<?= esc($slide['titulo']) ?>" maxlength="100" required>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea name="descripcion" id="descripcion" class="form-control" 
                                      rows="3" maxlength="500"><?= esc($slide['descripcion']) ?></textarea>
                            <small class="text-muted">Máximo 500 caracteres</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Imagen Actual</label>
                            <div>
                                <img src="<?= base_url($slide['imagen']) ?>" alt="<?= $slide['titulo'] ?>" class="current-image">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="imagen" class="form-label">Nueva Imagen (opcional)</label>
                            <input type="file" name="imagen" id="imagen" class="form-control" 
                                   accept="image/*" onchange="previewImage(event)">
                            <small class="text-muted">Formatos permitidos: JPG, JPEG, PNG, GIF. Tamaño máximo: 2MB. Dejar vacío para mantener la imagen actual.</small>
                            <img id="preview" class="image-preview" alt="Vista previa" style="display: none;">
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="activo" id="activo" class="form-check-input" 
                                       value="1" <?= $slide['activo'] == 1 ? 'checked' : '' ?>>
                                <label class="form-check-label" for="activo">
                                    Slide activo
                                </label>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save me-2"></i>Actualizar Slide
                            </button>
                            <a href="<?= base_url('index.php/admin/carrusel') ?>" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const preview = document.getElementById('preview');
            const file = event.target.files[0];
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        }
    </script>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
