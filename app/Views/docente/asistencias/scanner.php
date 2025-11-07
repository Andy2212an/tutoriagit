<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escanear QR - Tutoria</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <?php include(APPPATH . 'Views/admin/includes/responsive_styles.php'); ?>
    
    <style>
        #reader {
            max-width: 600px;
            margin: 0 auto;
            border: 2px solid #991B1B;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .scan-result {
            display: none;
            padding: 20px;
            margin-top: 20px;
            border-radius: 10px;
        }
        
        .scan-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        
        .scan-error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
    </style>
</head>
<body>
    
    <?php include(APPPATH . 'Views/docente/includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle"><i class="bi bi-list"></i></button>
                <div>
                    <h4>Tomar Asistencia</h4>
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
                <h2><i class="bi bi-qr-code-scan me-2"></i>Escanear Código QR para Asistencia</h2>
                <a href="<?= base_url('index.php/docente/dashboard') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Volver
                </a>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8 mx-auto">
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>Instrucciones:</strong> Coloca el código QR del estudiante frente a la cámara para registrar su asistencia.
                            </div>

                            <div id="reader"></div>

                            <div id="result" class="scan-result">
                                <h5 id="resultTitle"></h5>
                                <p id="resultMessage"></p>
                            </div>

                            <div class="text-center mt-4">
                                <button id="startBtn" class="btn btn-primary" onclick="startScanner()">
                                    <i class="bi bi-camera me-2"></i>Iniciar Escáner
                                </button>
                                <button id="stopBtn" class="btn btn-danger d-none" onclick="stopScanner()">
                                    <i class="bi bi-stop-circle me-2"></i>Detener Escáner
                                </button>
                            </div>

                            <hr class="my-4">
                            
                            <div class="mt-4">
                                <h5 class="mb-3"><i class="bi bi-pencil-square me-2"></i>Registro Manual</h5>
                                <div class="alert alert-secondary">
                                    <i class="bi bi-info-circle me-2"></i>
                                    Si el escáner no funciona, puedes ingresar el código QR manualmente:
                                </div>
                                <form id="manualForm" onsubmit="registrarManual(event)">
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text"><i class="bi bi-qr-code"></i></span>
                                        <input type="text" id="manualCode" class="form-control" 
                                               placeholder="Ingresa el código QR (Ej: QR_EST_00001)"
                                               autocomplete="off">
                                        <button type="submit" class="btn btn-success">
                                            <i class="bi bi-check-circle me-2"></i>Registrar
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>
    
    <script>
        let html5QrcodeScanner = null;

        function startScanner() {
            document.getElementById('startBtn').classList.add('d-none');
            document.getElementById('stopBtn').classList.remove('d-none');
            document.getElementById('result').style.display = 'none';

            html5QrcodeScanner = new Html5QrcodeScanner(
                "reader", 
                { 
                    fps: 10, 
                    qrbox: {width: 250, height: 250},
                    aspectRatio: 1.0
                }
            );

            html5QrcodeScanner.render(onScanSuccess, onScanError);
        }

        function stopScanner() {
            if (html5QrcodeScanner) {
                html5QrcodeScanner.clear();
                html5QrcodeScanner = null;
            }
            document.getElementById('startBtn').classList.remove('d-none');
            document.getElementById('stopBtn').classList.add('d-none');
        }

        function onScanSuccess(decodedText, decodedResult) {
            console.log(`Código detectado: ${decodedText}`);
            registrarAsistencia(decodedText);
            stopScanner();
        }

        function onScanError(error) {
            // Errores de escaneo normales, no hacer nada
        }

        function registrarAsistencia(codigoQR) {
            // Mostrar loading
            const resultDiv = document.getElementById('result');
            resultDiv.className = 'scan-result';
            resultDiv.style.display = 'block';
            document.getElementById('resultTitle').innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Procesando...';
            document.getElementById('resultMessage').textContent = 'Registrando asistencia...';

            // Llamada AJAX al servidor
            fetch('<?= base_url("index.php/docente/asistencias/registrar") ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    codigo_qr: codigoQR
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    resultDiv.className = 'scan-result scan-success';
                    document.getElementById('resultTitle').innerHTML = '<i class="bi bi-check-circle me-2"></i>¡Asistencia Registrada!';
                    
                    let mensaje = `<strong>${data.estudiante.nombres}</strong><br>`;
                    mensaje += `DNI: ${data.estudiante.dni}<br>`;
                    mensaje += `Grupo: ${data.estudiante.grupo}<br>`;
                    mensaje += `Hora: ${data.estudiante.hora}<br>`;
                    mensaje += `Estado: <span class="badge ${data.estudiante.estado === 'PRESENTE' ? 'bg-success' : 'bg-warning'}">${data.estudiante.estado}</span>`;
                    
                    document.getElementById('resultMessage').innerHTML = mensaje;
                    
                    // Auto-reiniciar scanner solo si estaba activo
                    setTimeout(() => {
                        resultDiv.style.display = 'none';
                        const stopBtn = document.getElementById('stopBtn');
                        if (stopBtn && !stopBtn.classList.contains('d-none')) {
                            startScanner();
                        }
                    }, 4000);
                } else {
                    resultDiv.className = 'scan-result scan-error';
                    document.getElementById('resultTitle').innerHTML = '<i class="bi bi-x-circle me-2"></i>Error';
                    document.getElementById('resultMessage').textContent = data.message;
                    
                    // Ocultar resultado después de 4 segundos
                    setTimeout(() => {
                        resultDiv.style.display = 'none';
                    }, 4000);
                }
            })
            .catch(error => {
                console.error('Error completo:', error);
                resultDiv.className = 'scan-result scan-error';
                document.getElementById('resultTitle').innerHTML = '<i class="bi bi-x-circle me-2"></i>Error de Conexión';
                document.getElementById('resultMessage').innerHTML = `
                    No se pudo conectar con el servidor.<br>
                    <small>Error: ${error.message}</small><br>
                    <small>Verifica la consola del navegador para más detalles.</small>
                `;
                
                setTimeout(() => {
                    resultDiv.style.display = 'none';
                }, 6000);
            });
        }

        function registrarManual(event) {
            event.preventDefault();
            const codigo = document.getElementById('manualCode').value.trim();
            
            if (!codigo) {
                alert('Por favor, ingresa un código QR');
                return;
            }
            
            // Detener el scanner si está activo
            if (html5QrcodeScanner) {
                try {
                    html5QrcodeScanner.clear();
                    document.getElementById('startBtn').classList.remove('d-none');
                    document.getElementById('stopBtn').classList.add('d-none');
                } catch (e) {
                    // Scanner no estaba activo
                }
            }
            
            // Registrar asistencia
            registrarAsistencia(codigo);
            document.getElementById('manualCode').value = '';
        }

        // Menu toggle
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
