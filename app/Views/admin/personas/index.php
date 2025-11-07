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
                <h2><i class="bi bi-person-vcard me-2"></i><?= $title ?></h2>
                <a href="<?= base_url('index.php/admin/personas/crear') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Nueva Persona
                </a>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="custom-table">
                <div class="mb-3">
                    <input type="text" id="searchInput" class="form-control" placeholder="🔍 Buscar por DNI, nombre o apellido...">
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>DNI</th>
                                <th>Apellidos y Nombres</th>
                                <th>Fecha Nacimiento</th>
                                <th>Teléfono</th>
                                <th>Email</th>
                                <th>Tipo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="personasTable">
                            <?php if (!empty($personas)): ?>
                                <?php foreach ($personas as $persona): ?>
                                    <tr>
                                        <td><strong><?= esc($persona['dni']) ?></strong></td>
                                        <td><?= esc($persona['apellidos']) ?>, <?= esc($persona['nombres']) ?></td>
                                        <td>
                                            <?php if ($persona['fecha_nacimiento']): ?>
                                                <small><?= date('d/m/Y', strtotime($persona['fecha_nacimiento'])) ?></small>
                                            <?php else: ?>
                                                <small class="text-muted">No registrado</small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($persona['telefono']): ?>
                                                <i class="bi bi-telephone"></i> <?= esc($persona['telefono']) ?>
                                            <?php else: ?>
                                                <small class="text-muted">-</small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($persona['email']): ?>
                                                <small><?= esc($persona['email']) ?></small>
                                            <?php else: ?>
                                                <small class="text-muted">-</small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($persona['tipo_persona'] == 'Estudiante'): ?>
                                                <span class="badge bg-primary">
                                                    <i class="bi bi-person-badge"></i> Estudiante
                                                </span>
                                            <?php elseif ($persona['tipo_persona'] == 'Apoderado'): ?>
                                                <span class="badge bg-success">
                                                    <i class="bi bi-person-check"></i> Apoderado
                                                </span>
                                            <?php elseif ($persona['tipo_persona'] == 'Docente'): ?>
                                                <span class="badge bg-info">
                                                    <i class="bi bi-person-workspace"></i> Docente
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">
                                                    <i class="bi bi-person"></i> Sin rol
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?= base_url('index.php/admin/personas/ver/'.$persona['idpersona']) ?>" 
                                                   class="btn btn-info" title="Ver detalles">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="<?= base_url('index.php/admin/personas/editar/'.$persona['idpersona']) ?>" 
                                                   class="btn btn-warning" title="Editar">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <button onclick="confirmarEliminar(<?= $persona['idpersona'] ?>)" 
                                                        class="btn btn-danger" title="Eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="bi bi-inbox" style="font-size: 48px; color: #dee2e6;"></i>
                                        <p class="text-muted mt-3">No hay personas registradas</p>
                                        <a href="<?= base_url('index.php/admin/personas/crear') ?>" class="btn btn-primary">
                                            <i class="bi bi-plus-circle me-2"></i>Registrar Primera Persona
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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Menu toggle for mobile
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

        if (window.innerWidth <= 768) {
            const sidebarLinks = document.querySelectorAll('.sidebar-menu a');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    sidebar.classList.remove('active');
                    sidebarOverlay.classList.remove('active');
                });
            });
        }

        // Búsqueda en tiempo real
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#personasTable tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        function confirmarEliminar(id) {
            if (confirm('¿Estás seguro de eliminar esta persona?\n\nNOTA: No se puede eliminar si está vinculada como estudiante, docente o apoderado.')) {
                window.location.href = '<?= base_url('index.php/admin/personas/eliminar/') ?>' + id;
            }
        }
    </script>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
