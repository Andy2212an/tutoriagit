<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>

<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle"><i class="bi bi-list"></i></button>
                <div>
                    <h4>Calendarizaciones</h4>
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
                <h2><i class="bi bi-calendar-range me-2"></i>Calendarizaciones</h2>
                <a href="<?= base_url('index.php/admin/calendarizaciones/create') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Nueva Calendarización
                </a>
            </div>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-2"></i><?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Periodo</th>
                                    <th>Horario</th>
                                    <th>Días de la Semana</th>
                                    <th>Tolerancia</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($calendarizaciones)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <i class="bi bi-calendar-x" style="font-size: 48px; color: #dee2e6;"></i>
                                            <p class="text-muted mt-2">No hay calendarizaciones registradas</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($calendarizaciones as $cal): ?>
                                        <tr>
                                            <td><?= $cal['idcalendarizacion'] ?></td>
                                            <td><strong><?= esc($cal['nombre'] ?? 'Sin nombre') ?></strong></td>
                                            <td>
                                                <?= date('d/m/Y', strtotime($cal['fechainicio'])) ?> <br>
                                                <small class="text-muted">al <?= date('d/m/Y', strtotime($cal['fechafin'])) ?></small>
                                            </td>
                                            <td>
                                                <?= date('H:i', strtotime($cal['horainicio'])) ?> - 
                                                <?= date('H:i', strtotime($cal['horafin'])) ?>
                                            </td>
                                            <td>
                                                <?php 
                                                if (isset($cal['dias_semana'])) {
                                                    $dias = explode(',', $cal['dias_semana']);
                                                    $diasCortos = [
                                                        'LUNES' => 'Lun',
                                                        'MARTES' => 'Mar',
                                                        'MIERCOLES' => 'Mié',
                                                        'JUEVES' => 'Jue',
                                                        'VIERNES' => 'Vie',
                                                        'SABADO' => 'Sáb',
                                                        'DOMINGO' => 'Dom'
                                                    ];
                                                    foreach($dias as $dia): ?>
                                                        <span class="badge bg-primary me-1"><?= $diasCortos[$dia] ?? $dia ?></span>
                                                    <?php endforeach;
                                                } else {
                                                    echo '<span class="text-muted">N/A</span>';
                                                }
                                                ?>
                                            </td>
                                            <td><?= $cal['tolerancia_minutos'] ?? 15 ?> min</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="<?= base_url('index.php/admin/calendarizaciones/edit/' . $cal['idcalendarizacion']) ?>" class="btn btn-sm btn-primary" title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="<?= base_url('index.php/admin/calendarizaciones/delete/' . $cal['idcalendarizacion']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar esta calendarización?')" title="Eliminar">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        menuToggle?.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
        });

        sidebarOverlay?.addEventListener('click', function() {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
        });
    </script>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
