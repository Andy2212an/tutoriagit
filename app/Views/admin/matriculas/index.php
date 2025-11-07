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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-folder-check me-2"></i><?= $title ?></h2>
                <div>
                    <a href="<?= base_url('index.php/admin/importar') ?>" class="btn btn-success me-2">
                        <i class="bi bi-file-earmark-spreadsheet me-2"></i>Importar desde Excel
                    </a>
                    <a href="<?= base_url('index.php/admin/matriculas/crear') ?>" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Nueva Matrícula
                    </a>
                </div>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="mb-0">
                                <i class="bi bi-people-fill text-primary me-2"></i>
                                Estudiantes Matriculados (<?= count($matriculas) ?>)
                            </h5>
                        </div>
                        <div class="col-auto">
                            <input type="text" id="searchInput" class="form-control" placeholder="Buscar estudiante...">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Estudiante</th>
                                    <th>DNI</th>
                                    <th>Grupo</th>
                                    <th>Año Lectivo</th>
                                    <th>Fecha Matrícula</th>
                                    <th>Apoderados</th>
                                    <th>Código QR</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="matriculasTable">
                                <?php if (!empty($matriculas)): ?>
                                    <?php foreach ($matriculas as $mat): ?>
                                        <tr>
                                            <td>
                                                <strong><?= esc($mat['apellidos']) ?>, <?= esc($mat['nombres']) ?></strong>
                                            </td>
                                            <td><span class="badge bg-secondary"><?= esc($mat['dni']) ?></span></td>
                                            <td>
                                                <span class="badge bg-primary">
                                                    <?= esc($mat['nivel']) ?> <?= esc($mat['grado']) ?>-<?= esc($mat['seccion']) ?>
                                                </span>
                                            </td>
                                            <td><?= esc($mat['alectivo']) ?></td>
                                            <td>
                                                <small><?= date('d/m/Y', strtotime($mat['fecha_matricula'])) ?></small>
                                            </td>
                                            <td>
                                                <?php if ($mat['num_apoderados'] > 0): ?>
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-person-check"></i> <?= $mat['num_apoderados'] ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning text-dark">
                                                        <i class="bi bi-exclamation-triangle"></i> Sin apoderado
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($mat['codigo_qr'])): ?>
                                                    <span class="badge bg-info" title="<?= esc($mat['codigo_qr']) ?>">
                                                        <i class="bi bi-qr-code"></i> Generado
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Pendiente</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="<?= base_url('index.php/admin/matriculas/ver/'.$mat['idmatricula']) ?>" 
                                                       class="btn btn-info" title="Ver detalles">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="<?= base_url('index.php/admin/matriculas/carnet/'.$mat['idmatricula']) ?>" 
                                                       class="btn btn-success" title="Ver carnet" target="_blank">
                                                        <i class="bi bi-person-badge"></i>
                                                    </a>
                                                    <a href="<?= base_url('index.php/admin/matriculas/editar/'.$mat['idmatricula']) ?>" 
                                                       class="btn btn-warning" title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <button onclick="confirmarRetirar(<?= $mat['idmatricula'] ?>)" 
                                                            class="btn btn-danger" title="Retirar">
                                                        <i class="bi bi-x-circle"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="bi bi-inbox" style="font-size: 48px; color: #ccc;"></i>
                                            <p class="text-muted mt-2">No hay matrículas registradas</p>
                                            <a href="<?= base_url('index.php/admin/matriculas/crear') ?>" class="btn btn-primary">
                                                <i class="bi bi-plus-circle me-2"></i>Crear Primera Matrícula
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

    <script>
        // Búsqueda en tiempo real
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#matriculasTable tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        function confirmarRetirar(id) {
            if (confirm('¿Está seguro de retirar esta matrícula?\n\nEl estudiante será marcado como RETIRADO.')) {
                window.location.href = '<?= base_url('index.php/admin/matriculas/eliminar/') ?>' + id;
            }
        }
    </script>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
