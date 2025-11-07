<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>

<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <h4><?= $title ?></h4>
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

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-person-badge me-2"></i><?= $title ?></h2>
                <a href="<?= base_url('index.php/admin/estudiantes/create') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Nuevo Estudiante
                </a>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="custom-table">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>DNI</th>
                                    <th>Nombre Completo</th>
                                    <th>Código QR</th>
                                    <th>Grupo</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($estudiantes)): ?>
                                    <?php foreach ($estudiantes as $est): ?>
                                        <tr>
                                            <td><?= $est['dni'] ?></td>
                                            <td><?= $est['apellidos'] ?>, <?= $est['nombres'] ?></td>
                                            <td><code><?= $est['codigo_qr'] ?></code></td>
                                            <td>
                                                <span class="badge bg-primary">
                                                    <?= $est['nivel'] ?> <?= $est['grado'] ?><?= $est['seccion'] ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-success"><?= $est['estado_matricula'] ?></span>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="<?= base_url('index.php/admin/estudiantes/view/' . $est['idestudiante']) ?>" 
                                                       class="btn btn-sm btn-info" title="Ver Detalles">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="<?= base_url('index.php/admin/estudiantes/carnet/' . $est['idestudiante']) ?>" 
                                                       class="btn btn-sm btn-success" title="Generar Carnet" target="_blank">
                                                        <i class="bi bi-credit-card"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <i class="bi bi-people" style="font-size: 48px; color: #dee2e6;"></i>
                                            <p class="text-muted mt-3">No hay estudiantes registrados</p>
                                            <a href="<?= base_url('index.php/admin/estudiantes/create') ?>" class="btn btn-primary">
                                                <i class="bi bi-plus-circle me-2"></i>Registrar Primer Estudiante
                                            </a>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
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
