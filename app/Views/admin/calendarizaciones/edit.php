<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>

<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle"><i class="bi bi-list"></i></button>
                <div>
                    <h4>Editar Calendarización</h4>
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
                <h2><i class="bi bi-pencil me-2"></i>Editar Calendarización</h2>
                <a href="<?= base_url('index.php/admin/calendarizaciones') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left me-2"></i>Volver</a>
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
                <form action="<?= base_url('index.php/admin/calendarizaciones/update/' . $calendarizacion['idcalendarizacion']) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" id="nombre" class="form-control" value="<?= esc($calendarizacion['nombre'] ?? '') ?>" placeholder="Ej: Horario Regular 2025" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="fechainicio" class="form-label">Fecha Inicio <span class="text-danger">*</span></label>
                            <input type="date" name="fechainicio" id="fechainicio" class="form-control" value="<?= esc($calendarizacion['fechainicio']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="fechafin" class="form-label">Fecha Fin <span class="text-danger">*</span></label>
                            <input type="date" name="fechafin" id="fechafin" class="form-control" value="<?= esc($calendarizacion['fechafin']) ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="horainicio" class="form-label">Hora Inicio <span class="text-danger">*</span></label>
                            <input type="time" name="horainicio" id="horainicio" class="form-control" value="<?= esc($calendarizacion['horainicio']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="horafin" class="form-label">Hora Fin <span class="text-danger">*</span></label>
                            <input type="time" name="horafin" id="horafin" class="form-control" value="<?= esc($calendarizacion['horafin']) ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Días de la Semana <span class="text-danger">*</span></label>
                            <div class="d-flex flex-wrap gap-3">
                                <?php 
                                $dias = ['LUNES', 'MARTES', 'MIERCOLES', 'JUEVES', 'VIERNES', 'SABADO', 'DOMINGO'];
                                $diasSeleccionados = isset($calendarizacion['dias_semana']) ? explode(',', $calendarizacion['dias_semana']) : [];
                                foreach($dias as $dia): 
                                    $checked = in_array($dia, $diasSeleccionados) ? 'checked' : '';
                                ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="dias_semana[]" value="<?= $dia ?>" id="dia_<?= strtolower($dia) ?>" <?= $checked ?>>
                                    <label class="form-check-label" for="dia_<?= strtolower($dia) ?>">
                                        <?= ucfirst(strtolower($dia)) ?>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <small class="text-muted">Seleccione uno o varios días de la semana</small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tolerancia_minutos" class="form-label">Tolerancia (minutos)</label>
                            <input type="number" name="tolerancia_minutos" id="tolerancia_minutos" class="form-control" value="<?= esc($calendarizacion['tolerancia_minutos'] ?? 15) ?>" min="0" max="60">
                            <small class="text-muted">Minutos de tolerancia para entrada</small>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Actualizar</button>
                        <a href="<?= base_url('index.php/admin/calendarizaciones') ?>" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
        </div>
    </div>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
