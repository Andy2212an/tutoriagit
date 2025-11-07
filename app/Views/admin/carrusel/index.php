<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>

<style>
        .table-image {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }

        .badge-status {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    
    <?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle"><i class="bi bi-list"></i></button>
                <div>
                    <h4>Gestionar Carrusel</h4>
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
                <h2><i class="bi bi-images me-2"></i>Gestionar Carrusel</h2>
                <a href="<?= base_url('index.php/admin/carrusel/create') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Nuevo Slide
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
                                    <th>Imagen</th>
                                    <th>Tipo</th>
                                    <th>Título</th>
                                    <th>Descripción</th>
                                    <th>Orden</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($slides)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <i class="bi bi-inbox" style="font-size: 48px; color: #dee2e6;"></i>
                                            <p class="text-muted mt-2">No hay slides registrados</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($slides as $slide): ?>
                                        <tr>
                                            <td>
                                                <img src="<?= base_url($slide['imagen']) ?>" alt="<?= $slide['titulo'] ?>" class="table-image">
                                            </td>
                                            <td>
                                                <span class="badge bg-<?= $slide['tipo_rol'] == 'ADMIN' ? 'danger' : ($slide['tipo_rol'] == 'DOCENTE' ? 'warning' : 'info') ?>">
                                                    <?= $slide['tipo_rol'] ?>
                                                </span>
                                            </td>
                                            <td><strong><?= esc($slide['titulo']) ?></strong></td>
                                            <td><?= mb_strlen($slide['descripcion']) > 50 ? mb_substr(esc($slide['descripcion']), 0, 50) . '...' : esc($slide['descripcion']) ?></td>
                                            <td><span class="badge bg-secondary"><?= $slide['orden'] ?></span></td>
                                            <td>
                                                <?php if($slide['activo']): ?>
                                                    <span class="badge bg-success badge-status">Activo</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary badge-status">Inactivo</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="<?= base_url('index.php/admin/carrusel/toggle/' . $slide['id']) ?>" 
                                                       class="btn btn-sm btn-<?= $slide['activo'] ? 'warning' : 'success' ?>" 
                                                       title="<?= $slide['activo'] ? 'Desactivar' : 'Activar' ?>">
                                                        <i class="bi bi-<?= $slide['activo'] ? 'eye-slash' : 'eye' ?>"></i>
                                                    </a>
                                                    <a href="<?= base_url('index.php/admin/carrusel/edit/' . $slide['id']) ?>" 
                                                       class="btn btn-sm btn-primary" title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="<?= base_url('index.php/admin/carrusel/delete/' . $slide['id']) ?>" 
                                                       class="btn btn-sm btn-danger" 
                                                       onclick="return confirm('¿Estás seguro de eliminar este slide?')"
                                                       title="Eliminar">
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


<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
