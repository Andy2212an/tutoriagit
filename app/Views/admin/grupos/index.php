<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>

<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle"><i class="bi bi-list"></i></button>
                <div>
                    <h4>Gestionar Grupos</h4>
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
                <h2><i class="bi bi-collection me-2"></i>Gestionar Grupos</h2>
                <a href="<?= base_url('index.php/admin/grupos/create') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Nuevo Grupo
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
                                    <th>Año Lectivo</th>
                                    <th>Nivel</th>
                                    <th>Grado</th>
                                    <th>Sección</th>
                                    <th>Periodo</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($grupos)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <i class="bi bi-collection-fill" style="font-size: 48px; color: #dee2e6;"></i>
                                            <p class="text-muted mt-2">No hay grupos registrados</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($grupos as $grupo): ?>
                                        <tr>
                                            <td><?= $grupo['idgrupo'] ?></td>
                                            <td><strong><?= esc($grupo['alectivo']) ?></strong></td>
                                            <td><span class="badge bg-info"><?= esc($grupo['nivel']) ?></span></td>
                                            <td><?= esc($grupo['grado']) ?></td>
                                            <td><span class="badge bg-secondary"><?= esc($grupo['seccion']) ?></span></td>
                                            <td>
                                                <?php if(!empty($grupo['fechainicio'])): ?>
                                                    <small class="text-muted">
                                                        <?= date('d/m/Y', strtotime($grupo['fechainicio'])) ?> - 
                                                        <?= date('d/m/Y', strtotime($grupo['fechafin'])) ?>
                                                    </small>
                                                <?php else: ?>
                                                    <span class="text-muted">Sin periodo</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="<?= base_url('index.php/admin/grupos/edit/' . $grupo['idgrupo']) ?>" class="btn btn-sm btn-primary" title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="<?= base_url('index.php/admin/grupos/delete/' . $grupo['idgrupo']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar este grupo?')" title="Eliminar">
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
