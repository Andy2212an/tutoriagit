<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>

<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle"><i class="bi bi-list"></i></button>
                <div>
                    <h4>Gestionar Usuarios</h4>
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
                <h2><i class="bi bi-people-fill me-2"></i>Gestionar Usuarios</h2>
                <a href="<?= base_url('index.php/admin/usuarios/create') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Nuevo Usuario
                </a>
            </div>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?= session()->getFlashdata('error') ?>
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
                                    <th>Nombre Completo</th>
                                    <th>Usuario</th>
                                    <th>Nivel de Acceso</th>
                                    <th>Fecha Creación</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($usuarios)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <i class="bi bi-inbox" style="font-size: 48px; color: #dee2e6;"></i>
                                            <p class="text-muted mt-2">No hay usuarios registrados</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($usuarios as $usuario): ?>
                                        <tr>
                                            <td><?= $usuario['id'] ?></td>
                                            <td>
                                                <strong><?= esc($usuario['nombres']) ?> <?= esc($usuario['apellidos']) ?></strong>
                                            </td>
                                            <td><?= esc($usuario['nomusuario']) ?></td>
                                            <td>
                                                <span class="badge bg-<?= $usuario['nivelacceso'] == 'ADMIN' ? 'danger' : ($usuario['nivelacceso'] == 'DOCENTE' ? 'warning' : 'info') ?>">
                                                    <?= $usuario['nivelacceso'] ?>
                                                </span>
                                            </td>
                                            <td><?= date('d/m/Y', strtotime($usuario['create_at'])) ?></td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="<?= base_url('index.php/admin/usuarios/edit/' . $usuario['id']) ?>" 
                                                       class="btn btn-sm btn-primary" title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <?php if($usuario['id'] != session()->get('usuario_id')): ?>
                                                        <a href="<?= base_url('index.php/admin/usuarios/delete/' . $usuario['id']) ?>" 
                                                           class="btn btn-sm btn-danger" 
                                                           onclick="return confirm('¿Estás seguro de eliminar este usuario?')"
                                                           title="Eliminar">
                                                            <i class="bi bi-trash"></i>
                                                        </a>
                                                    <?php endif; ?>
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

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
