<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>

<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle"><i class="bi bi-list"></i></button>
                <div>
                    <h4>Editar Día No Laborable</h4>
                    <p>Modificar feriado o día de vacaciones</p>
                </div>
            </div>
            <div class="header-right">
                <div class="user-profile">
                    <div class="user-avatar"><?= strtoupper(substr(session('usuario_nombre'), 0, 1)) ?></div>
                    <div class="user-info">
                        <h6><?= session('usuario_nombre') ?></h6>
                        <span>Administrador</span>
                    </div>
                    <a href="<?= base_url('index.php/logout') ?>" class="logout-btn"><i class="bi bi-box-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <div class="container-fluid" style="padding-top: 2rem;">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-pencil-square"></i> Editar Día No Laborable</h2>
                <a href="<?= base_url('index.php/admin/dias-no-laborables') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
            </div>

    <!-- Mensajes de error -->
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle"></i> <strong>Error:</strong>
            <ul class="mb-0">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-calendar-x"></i> Datos del Día No Laborable</h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('index.php/admin/dias-no-laborables/update/' . $dia['id']) ?>" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fecha" class="form-label">Fecha <span class="text-danger">*</span></label>
                                <input type="date" 
                                       name="fecha" 
                                       id="fecha" 
                                       class="form-control" 
                                       value="<?= esc($dia['fecha']) ?>" 
                                       required>
                                <small class="text-muted">Fecha del día no laborable</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
                                <select name="tipo" id="tipo" class="form-select" required>
                                    <option value="">-- Seleccione --</option>
                                    <option value="FERIADO" <?= $dia['tipo'] == 'FERIADO' ? 'selected' : '' ?>>🎉 Feriado</option>
                                    <option value="VACACIONES" <?= $dia['tipo'] == 'VACACIONES' ? 'selected' : '' ?>>☀️ Vacaciones</option>
                                    <option value="SUSPENSION" <?= $dia['tipo'] == 'SUSPENSION' ? 'selected' : '' ?>>⚠️ Suspensión de Clases</option>
                                    <option value="OTRO" <?= $dia['tipo'] == 'OTRO' ? 'selected' : '' ?>>📌 Otro</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="descripcion" class="form-label">Descripción <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="descripcion" 
                                       id="descripcion" 
                                       class="form-control" 
                                       value="<?= esc($dia['descripcion']) ?>" 
                                       placeholder="Ej: Día del Trabajo, Vacaciones de Verano" 
                                       maxlength="255"
                                       required>
                                <small class="text-muted">Motivo o descripción del día no laborable (máx. 255 caracteres)</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="afecta_a" class="form-label">Afecta a <span class="text-danger">*</span></label>
                                <select name="afecta_a" id="afecta_a" class="form-select" required>
                                    <option value="">-- Seleccione --</option>
                                    <option value="TODOS" <?= $dia['afecta_a'] == 'TODOS' ? 'selected' : '' ?>>👥 Todos</option>
                                    <option value="PRIMARIA" <?= $dia['afecta_a'] == 'PRIMARIA' ? 'selected' : '' ?>>🎒 Solo Primaria</option>
                                    <option value="SECUNDARIA" <?= $dia['afecta_a'] == 'SECUNDARIA' ? 'selected' : '' ?>>📚 Solo Secundaria</option>
                                </select>
                                <small class="text-muted">Nivel educativo al que afecta este día</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="activo" class="form-label">Estado</label>
                                <select name="activo" id="activo" class="form-select">
                                    <option value="1" <?= $dia['activo'] == 1 ? 'selected' : '' ?>>✅ Activo</option>
                                    <option value="0" <?= $dia['activo'] == 0 ? 'selected' : '' ?>>❌ Inactivo</option>
                                </select>
                                <small class="text-muted">Estado del registro</small>
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="<?= base_url('index.php/admin/dias-no-laborables') ?>" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Información</h6>
                </div>
                <div class="card-body">
                    <p class="small"><strong>Fecha de registro:</strong><br><?= date('d/m/Y H:i', strtotime($dia['created_at'])) ?></p>
                    
                    <?php if($dia['updated_at']): ?>
                    <p class="small"><strong>Última modificación:</strong><br><?= date('d/m/Y H:i', strtotime($dia['updated_at'])) ?></p>
                    <?php endif; ?>

                    <hr>

                    <div class="alert alert-warning small">
                        <i class="bi bi-exclamation-triangle"></i>
                        <strong>Importante:</strong> Si desactivas este día, se permitirá el registro de asistencias nuevamente.
                    </div>
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
