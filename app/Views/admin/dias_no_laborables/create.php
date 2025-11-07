<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>

<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle"><i class="bi bi-list"></i></button>
                <div>
                    <h4>Registrar Día No Laborable</h4>
                    <p>Feriados, vacaciones y días sin clases</p>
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
                <h2><i class="bi bi-plus-circle"></i> Registrar Día No Laborable</h2>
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
                    <form action="<?= base_url('index.php/admin/dias-no-laborables/store') ?>" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fecha" class="form-label">Fecha <span class="text-danger">*</span></label>
                                <input type="date" 
                                       name="fecha" 
                                       id="fecha" 
                                       class="form-control" 
                                       value="<?= old('fecha') ?>" 
                                       required>
                                <small class="text-muted">Fecha del día no laborable</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
                                <select name="tipo" id="tipo" class="form-select" required>
                                    <option value="">-- Seleccione --</option>
                                    <option value="FERIADO" <?= old('tipo') == 'FERIADO' ? 'selected' : '' ?>>🎉 Feriado</option>
                                    <option value="VACACIONES" <?= old('tipo') == 'VACACIONES' ? 'selected' : '' ?>>☀️ Vacaciones</option>
                                    <option value="SUSPENSION" <?= old('tipo') == 'SUSPENSION' ? 'selected' : '' ?>>⚠️ Suspensión de Clases</option>
                                    <option value="OTRO" <?= old('tipo') == 'OTRO' ? 'selected' : '' ?>>📌 Otro</option>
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
                                       value="<?= old('descripcion') ?>" 
                                       placeholder="Ej: Día del Trabajo, Vacaciones de Verano, Aniversario de la Institución" 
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
                                    <option value="TODOS" <?= old('afecta_a') == 'TODOS' ? 'selected' : '' ?>>👥 Todos (Primaria y Secundaria)</option>
                                    <option value="PRIMARIA" <?= old('afecta_a') == 'PRIMARIA' ? 'selected' : '' ?>>🎒 Solo Primaria</option>
                                    <option value="SECUNDARIA" <?= old('afecta_a') == 'SECUNDARIA' ? 'selected' : '' ?>>📚 Solo Secundaria</option>
                                </select>
                                <small class="text-muted">Nivel educativo al que afecta este día</small>
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="<?= base_url('index.php/admin/dias-no-laborables') ?>" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Registrar Día No Laborable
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
                    <h6>¿Qué son los días no laborables?</h6>
                    <p class="small">Son días en los que <strong>NO se registrarán asistencias</strong> porque no hay clases.</p>
                    
                    <h6 class="mt-3">Tipos:</h6>
                    <ul class="small">
                        <li><strong>Feriado:</strong> Días festivos nacionales o institucionales</li>
                        <li><strong>Vacaciones:</strong> Periodos de descanso escolar</li>
                        <li><strong>Suspensión:</strong> Clases suspendidas por motivos específicos</li>
                        <li><strong>Otro:</strong> Cualquier otro motivo</li>
                    </ul>

                    <div class="alert alert-warning small">
                        <i class="bi bi-exclamation-triangle"></i>
                        <strong>Importante:</strong> Los estudiantes NO podrán escanear su QR para registrar asistencia en estos días.
                    </div>
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
