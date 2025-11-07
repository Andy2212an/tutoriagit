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
                <h2><i class="bi bi-person-workspace me-2"></i><?= $title ?></h2>
                <a href="<?= base_url('index.php/admin/docentes/create') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Nuevo Docente
                </a>
            </div>

            <div class="custom-table">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>DNI</th>
                                <th>Nombre Completo</th>
                                <th>Especialidad</th>
                                <th>Teléfono</th>
                                <th>Email</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($docentes)): ?>
                                <?php foreach ($docentes as $doc): ?>
                                    <tr>
                                        <td><?= $doc['dni'] ?></td>
                                        <td><?= $doc['apellidos'] ?>, <?= $doc['nombres'] ?></td>
                                        <td><?= $doc['especialidad'] ?? 'N/A' ?></td>
                                        <td><?= $doc['telefono'] ?? 'N/A' ?></td>
                                        <td><?= $doc['email'] ?? 'N/A' ?></td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="<?= base_url('index.php/admin/docentes/edit/'.$doc['iddocente']) ?>" 
                                                   class="btn btn-sm btn-warning" 
                                                   title="Editar">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-sm btn-danger" 
                                                        onclick="confirmarEliminacion(<?= $doc['iddocente'] ?>, '<?= esc($doc['apellidos'].' '.$doc['nombres']) ?>')"
                                                        title="Eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <i class="bi bi-inbox" style="font-size: 48px; color: #dee2e6;"></i>
                                        <p class="text-muted mt-3">No hay docentes registrados</p>
                                        <a href="<?= base_url('index.php/admin/docentes/create') ?>" class="btn btn-primary">
                                            <i class="bi bi-plus-circle me-2"></i>Registrar Primer Docente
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

        // Función para confirmar eliminación
        function confirmarEliminacion(id, nombre) {
            if (confirm('¿Está seguro que desea desactivar al docente "' + nombre + '"?\n\nEsta acción desactivará también su usuario de acceso.')) {
                // Crear formulario y enviarlo
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '<?= base_url('index.php/admin/docentes/delete/') ?>' + id;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
