<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>

<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle"><i class="bi bi-list"></i></button>
                <div>
                    <h4>Nuevo Grupo</h4>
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
                <h2><i class="bi bi-plus-circle me-2"></i>Nuevo Grupo</h2>
                <a href="<?= base_url('index.php/admin/grupos') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left me-2"></i>Volver</a>
            </div>

        <?php if(session()->has('errors')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><strong>¡Error!</strong> Por favor corrige:
                <ul class="mb-0 mt-2"><?php foreach(session('errors') as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <form action="<?= base_url('index.php/admin/grupos/store') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="alectivo" class="form-label">Año Lectivo <span class="text-danger">*</span></label>
                            <input type="text" name="alectivo" id="alectivo" class="form-control" value="<?= old('alectivo') ?>" placeholder="Ej: 2024-2025" maxlength="20" required>
                            <small class="text-muted">Formato: YYYY-YYYY</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nivel" class="form-label">Nivel <span class="text-danger">*</span></label>
                            <select name="nivel" id="nivel" class="form-select" required>
                                <option value="">Selecciona un nivel</option>
                                <option value="Inicial" <?= old('nivel') == 'Inicial' ? 'selected' : '' ?>>Inicial</option>
                                <option value="Primaria" <?= old('nivel') == 'Primaria' ? 'selected' : '' ?>>Primaria</option>
                                <option value="Secundaria" <?= old('nivel') == 'Secundaria' ? 'selected' : '' ?>>Secundaria</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="grado" class="form-label">Grado <span class="text-danger">*</span></label>
                            <input type="text" name="grado" id="grado" class="form-control" value="<?= old('grado') ?>" placeholder="Ej: 1ro, 2do, 3ro" maxlength="20" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="seccion" class="form-label">Sección <span class="text-danger">*</span></label>
                            <input type="text" name="seccion" id="seccion" class="form-control" value="<?= old('seccion') ?>" placeholder="Ej: A, B, C" maxlength="10" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="idcalendarizacion" class="form-label">Calendarización (Opcional)</label>
                        <select name="idcalendarizacion" id="idcalendarizacion" class="form-select">
                            <option value="">Sin calendarización</option>
                            <?php foreach($calendarizaciones as $cal): ?>
                                <option value="<?= $cal['idcalendarizacion'] ?>" <?= old('idcalendarizacion') == $cal['idcalendarizacion'] ? 'selected' : '' ?>>
                                    <?= date('d/m/Y', strtotime($cal['fechainicio'])) ?> - <?= date('d/m/Y', strtotime($cal['fechafin'])) ?>
                                    (<?= date('H:i', strtotime($cal['horainicio'])) ?> - <?= date('H:i', strtotime($cal['horafin'])) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Asigna un periodo académico al grupo</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar Grupo</button>
                        <a href="<?= base_url('index.php/admin/grupos') ?>" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
        </div>
    </div>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
