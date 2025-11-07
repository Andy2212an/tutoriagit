<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Tutoria</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <?php include(APPPATH . 'Views/admin/includes/responsive_styles.php'); ?>
</head>
<body>
    
    <?php include(APPPATH . 'Views/docente/includes/sidebar.php'); ?>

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
                        <span>Docente</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="dashboard-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-clipboard-check me-2"></i><?= $title ?></h2>
                <a href="<?= base_url('index.php/docente/asistencias/scanner') ?>" class="btn btn-success">
                    <i class="bi bi-qr-code-scan me-2"></i>Escanear QR
                </a>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <form method="GET" action="<?= base_url('index.php/docente/asistencias') ?>" id="filtroForm">
                        <div class="row">
                            <div class="col-md-4">
                                <label>Fecha:</label>
                                <input type="date" name="fecha" class="form-control" 
                                       value="<?= $fecha ?>" onchange="this.form.submit()">
                            </div>
                            <div class="col-md-4">
                                <label>Grupo:</label>
                                <select name="grupo" class="form-control" onchange="this.form.submit()">
                                    <option value="">Todos los grupos</option>
                                    <?php foreach ($grupos as $grupo): ?>
                                        <option value="<?= $grupo['idgrupo'] ?>" <?= ($idgrupo == $grupo['idgrupo']) ? 'selected' : '' ?>>
                                            <?= $grupo['nivel'] ?> - <?= $grupo['grado'] ?><?= $grupo['seccion'] ?> (<?= $grupo['alectivo'] ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-search me-2"></i>Filtrar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5>Asistencias del <?= date('d/m/Y', strtotime($fecha)) ?></h5>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>DNI</th>
                                    <th>Estudiante</th>
                                    <th>Grupo</th>
                                    <th>Hora Entrada</th>
                                    <th>Hora Salida</th>
                                    <th>Estado</th>
                                    <th>Método</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($asistencias)): ?>
                                    <?php foreach ($asistencias as $asist): ?>
                                        <tr>
                                            <td><?= $asist['dni'] ?></td>
                                            <td><?= $asist['apellidos'] ?>, <?= $asist['nombres'] ?></td>
                                            <td>
                                                <span class="badge bg-info">
                                                    <?= $asist['nivel'] ?> <?= $asist['grado'] ?><?= $asist['seccion'] ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($asist['hora_entrada']): ?>
                                                    <span class="text-success fw-bold">
                                                        <?= date('h:i A', strtotime($asist['hora_entrada'])) ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($asist['hora_salida']): ?>
                                                    <span class="text-primary fw-bold">
                                                        <?= date('h:i A', strtotime($asist['hora_salida'])) ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted">Pendiente</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($asist['estado'] == 'PRESENTE'): ?>
                                                    <span class="badge bg-success">✅ PRESENTE</span>
                                                <?php elseif ($asist['estado'] == 'TARDANZA'): ?>
                                                    <span class="badge bg-warning">⚠️ TARDANZA</span>
                                                <?php elseif ($asist['estado'] == 'JUSTIFICADO'): ?>
                                                    <span class="badge bg-info">📋 JUSTIFICADO</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">❌ AUSENTE</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $asist['metodo_registro'] ?? 'QR' ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            No hay asistencias registradas para esta fecha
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
</body>
</html>
