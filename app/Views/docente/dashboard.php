<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Docente - Tutoria</title>
    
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
                    <h4>Panel de Docente</h4>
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
            <div class="row">
                <div class="col-12 mb-4">
                    <h2><i class="bi bi-house-door me-2"></i>Bienvenido, <?= session('usuario_nombre') ?></h2>
                </div>
            </div>

            <div class="row">
                <!-- Card: Tomar Asistencia -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card card-hover" style="border-left: 4px solid #10b981;">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="bi bi-qr-code-scan" style="font-size: 48px; color: #10b981;"></i>
                            </div>
                            <h5 class="card-title mb-3">Tomar Asistencia</h5>
                            <p class="text-muted mb-4">Escanea el código QR de los estudiantes para registrar su asistencia</p>
                            <a href="<?= base_url('index.php/docente/asistencias/scanner') ?>" class="btn btn-success btn-lg w-100">
                                <i class="bi bi-camera me-2"></i>Escanear QR
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card: Ver Asistencias -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card card-hover" style="border-left: 4px solid #991B1B;">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="bi bi-clipboard-check" style="font-size: 48px; color: #991B1B;"></i>
                            </div>
                            <h5 class="card-title mb-3">Ver Asistencias</h5>
                            <p class="text-muted mb-4">Consulta el registro de asistencias de tus estudiantes</p>
                            <a href="<?= base_url('index.php/docente/asistencias') ?>" class="btn btn-lg w-100" style="background: #991B1B; color: white;">
                                <i class="bi bi-list-check me-2"></i>Ver Registro
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card: Registro Manual -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card card-hover" style="border-left: 4px solid #f59e0b;">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="bi bi-pencil-square" style="font-size: 48px; color: #f59e0b;"></i>
                            </div>
                            <h5 class="card-title mb-3">Registro Manual</h5>
                            <p class="text-muted mb-4">Registra la asistencia manualmente si es necesario</p>
                            <a href="<?= base_url('index.php/docente/asistencias/scanner') ?>" class="btn btn-warning btn-lg w-100">
                                <i class="bi bi-keyboard me-2"></i>Registrar
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-3"><i class="bi bi-info-circle me-2"></i>Instrucciones</h5>
                            <ol class="mb-0">
                                <li class="mb-2"><strong>Escanear QR:</strong> Usa la cámara de tu dispositivo para escanear el código QR del carnet del estudiante.</li>
                                <li class="mb-2"><strong>Registro Automático:</strong> El sistema registrará automáticamente la hora de entrada y el estado (Presente o Tardanza).</li>
                                <li class="mb-2"><strong>Registro Manual:</strong> Si el escáner no funciona, puedes ingresar el código QR manualmente.</li>
                                <li><strong>Consultar:</strong> Revisa el registro de asistencias en cualquier momento.</li>
                            </ol>
                        </div>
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

    <style>
        .card-hover {
            transition: all 0.3s;
            cursor: pointer;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
    </style>
</body>
</html>