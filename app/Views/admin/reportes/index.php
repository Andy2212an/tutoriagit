<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>

<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle"><i class="bi bi-list"></i></button>
                <div>
                    <h4><?= $title ?></h4>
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
            <h2 class="mb-4"><i class="bi bi-graph-up-arrow me-2"></i><?= $title ?></h2>

            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filtros de Reporte</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="<?= base_url('index.php/admin/reportes/generar') ?>" id="reporteForm">
                        <div class="row">
                            <!-- Período -->
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold">Período:</label>
                                <select name="periodo" class="form-select" id="periodo" required>
                                    <option value="dia">Día</option>
                                    <option value="semana">Semana</option>
                                    <option value="mes" selected>Mes</option>
                                    <option value="anio">Año</option>
                                </select>
                            </div>

                            <!-- Fecha -->
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold">Fecha:</label>
                                <input type="date" name="fecha" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                <small class="text-muted">Se usará según el período seleccionado</small>
                            </div>

                            <!-- Nivel -->
                            <div class="col-md-2 mb-3">
                                <label class="form-label fw-bold">Nivel:</label>
                                <select name="nivel" class="form-select" id="nivel">
                                    <option value="">Todos</option>
                                    <option value="PRIMARIA">Primaria</option>
                                    <option value="SECUNDARIA">Secundaria</option>
                                </select>
                            </div>

                            <!-- Grado -->
                            <div class="col-md-2 mb-3">
                                <label class="form-label fw-bold">Grado:</label>
                                <select name="grado" class="form-select" id="grado">
                                    <option value="">Todos</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                </select>
                            </div>

                            <!-- Sección -->
                            <div class="col-md-2 mb-3">
                                <label class="form-label fw-bold">Sección:</label>
                                <select name="seccion" class="form-select" id="seccion">
                                    <option value="">Todas</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="bi bi-file-earmark-bar-graph me-2"></i>Generar Reporte
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Ejemplos de Reportes Rápidos -->
            <div class="row">
                <div class="col-md-12 mb-3">
                    <h5><i class="bi bi-lightning me-2"></i>Reportes Rápidos</h5>
                </div>
                
                <div class="col-md-3 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h6 class="card-title"><i class="bi bi-calendar-day me-2"></i>Hoy</h6>
                            <p class="card-text small text-muted">Asistencia del día de hoy</p>
                            <a href="<?= base_url('index.php/admin/reportes/generar?periodo=dia&fecha=' . date('Y-m-d')) ?>" class="btn btn-sm btn-primary w-100">Ver</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h6 class="card-title"><i class="bi bi-calendar-week me-2"></i>Esta Semana</h6>
                            <p class="card-text small text-muted">Asistencia de la semana actual</p>
                            <a href="<?= base_url('index.php/admin/reportes/generar?periodo=semana&fecha=' . date('Y-m-d')) ?>" class="btn btn-sm btn-info w-100">Ver</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h6 class="card-title"><i class="bi bi-calendar-month me-2"></i>Este Mes</h6>
                            <p class="card-text small text-muted">Asistencia del mes actual</p>
                            <a href="<?= base_url('index.php/admin/reportes/generar?periodo=mes&fecha=' . date('Y-m-d')) ?>" class="btn btn-sm btn-success w-100">Ver</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h6 class="card-title"><i class="bi bi-calendar-range me-2"></i>Secundaria 2A</h6>
                            <p class="card-text small text-muted">Mes actual - Secundaria 2A</p>
                            <a href="<?= base_url('index.php/admin/reportes/generar?periodo=mes&fecha=' . date('Y-m-d') . '&nivel=SECUNDARIA&grado=2&seccion=A') ?>" class="btn btn-sm btn-warning w-100">Ver</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
