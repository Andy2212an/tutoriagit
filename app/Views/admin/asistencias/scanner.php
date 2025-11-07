<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>
    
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

<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle"><i class="bi bi-list"></i></button>
                <div>
                    <h4>Escanear Código QR</h4>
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
                <h2><i class="bi bi-qr-code-scan me-2"></i>Escanear Código QR para Asistencia</h2>
                <a href="<?= base_url('index.php/admin/asistencias') ?>" class="btn btn-secondary">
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

    <!-- Modal para registrar salida -->
    <div class="modal fade" id="modalSalida" tabindex="-1" aria-labelledby="modalSalidaLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalSalidaLabel">
                        <i class="bi bi-door-open me-2"></i>Registrar Salida
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <strong id="estudianteNombre"></strong><br>
                        <small>DNI: <span id="estudianteDNI"></span></small><br>
                        <small>Entrada: <span id="estudianteEntrada"></span></small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tipo de Salida:</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="tipoSalida" id="salidaNormal" value="NORMAL" checked>
                            <label class="form-check-label" for="salidaNormal">
                                <i class="bi bi-check-circle text-success"></i> Salida Normal (Hora regular)
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="tipoSalida" id="salidaAnticipada" value="ANTICIPADA">
                            <label class="form-check-label" for="salidaAnticipada">
                                <i class="bi bi-exclamation-triangle text-warning"></i> Salida Anticipada (Emergencia, enfermedad, etc.)
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-3" id="divObservaciones" style="display: none;">
                        <label for="observaciones" class="form-label fw-bold">
                            <i class="bi bi-pencil-square"></i> Motivo de Salida Anticipada: <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="observaciones" rows="3" 
                                  placeholder="Ejemplo: Dolor de estómago, cita médica, emergencia familiar..."></textarea>
                        <small class="text-muted">Este campo es obligatorio para salidas anticipadas</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </button>
                    <button type="button" class="btn btn-primary" onclick="confirmarSalida()">
                        <i class="bi bi-check-circle"></i> Registrar Salida
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>
    
    <script>
        let html5QrcodeScanner = null;
        let codigoQRActual = null;
        let modalSalida = null;
        
        document.addEventListener('DOMContentLoaded', function() {
            modalSalida = new bootstrap.Modal(document.getElementById('modalSalida'));
            
            // Mostrar/ocultar campo observaciones según tipo de salida
            document.getElementById('salidaNormal').addEventListener('change', function() {
                document.getElementById('divObservaciones').style.display = 'none';
                document.getElementById('observaciones').value = '';
            });
            
            document.getElementById('salidaAnticipada').addEventListener('change', function() {
                document.getElementById('divObservaciones').style.display = 'block';
            });
        });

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
            fetch('<?= base_url("index.php/admin/asistencias/registrar") ?>', {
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
                // Si requiere confirmación de salida
                if (data.requiere_salida_modal) {
                    codigoQRActual = codigoQR;
                    document.getElementById('estudianteNombre').textContent = data.estudiante.nombres;
                    document.getElementById('estudianteDNI').textContent = data.estudiante.dni;
                    document.getElementById('estudianteEntrada').textContent = data.estudiante.hora_entrada;
                    modalSalida.show();
                    resultDiv.style.display = 'none';
                    return;
                }
                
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
        
        function confirmarSalida() {
            const tipoSalida = document.querySelector('input[name="tipoSalida"]:checked').value;
            const observaciones = document.getElementById('observaciones').value.trim();
            
            // Validar que si es anticipada tenga observaciones
            if (tipoSalida === 'ANTICIPADA' && !observaciones) {
                alert('Por favor, ingresa el motivo de la salida anticipada');
                document.getElementById('observaciones').focus();
                return;
            }
            
            // Cerrar modal
            modalSalida.hide();
            
            // Registrar con tipo de salida y observaciones
            registrarSalidaConfirmada(codigoQRActual, tipoSalida, observaciones);
        }
        
        function registrarSalidaConfirmada(codigoQR, tipoSalida, observaciones) {
            const resultDiv = document.getElementById('result');
            resultDiv.className = 'scan-result';
            resultDiv.style.display = 'block';
            document.getElementById('resultTitle').innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Registrando salida...';
            document.getElementById('resultMessage').textContent = '';
            
            fetch('<?= base_url("index.php/admin/asistencias/registrar") ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    codigo_qr: codigoQR,
                    requiere_confirmacion: false,
                    tipo_salida: tipoSalida,
                    observaciones: observaciones
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    resultDiv.className = 'scan-result scan-success';
                    
                    let icono = tipoSalida === 'ANTICIPADA' ? '⚠️' : '✓';
                    document.getElementById('resultTitle').innerHTML = `<i class="bi bi-check-circle me-2"></i>${icono} ${data.message}`;
                    
                    let mensaje = `<strong>${data.estudiante.nombres}</strong><br>`;
                    mensaje += `DNI: ${data.estudiante.dni}<br>`;
                    mensaje += `Grupo: ${data.estudiante.grupo}<br>`;
                    mensaje += `Entrada: ${data.estudiante.hora_entrada}<br>`;
                    mensaje += `Salida: ${data.estudiante.hora_salida}<br>`;
                    
                    if (tipoSalida === 'ANTICIPADA') {
                        mensaje += `<span class="badge bg-warning">Salida Anticipada</span><br>`;
                        mensaje += `<small><strong>Motivo:</strong> ${observaciones}</small>`;
                    }
                    
                    document.getElementById('resultMessage').innerHTML = mensaje;
                    
                    // Limpiar formulario modal
                    document.getElementById('salidaNormal').checked = true;
                    document.getElementById('observaciones').value = '';
                    document.getElementById('divObservaciones').style.display = 'none';
                    
                    setTimeout(() => {
                        resultDiv.style.display = 'none';
                    }, 5000);
                } else {
                    resultDiv.className = 'scan-result scan-error';
                    document.getElementById('resultTitle').innerHTML = '<i class="bi bi-x-circle me-2"></i>Error';
                    document.getElementById('resultMessage').textContent = data.message;
                    
                    setTimeout(() => {
                        resultDiv.style.display = 'none';
                    }, 4000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                resultDiv.className = 'scan-result scan-error';
                document.getElementById('resultTitle').innerHTML = '<i class="bi bi-x-circle me-2"></i>Error';
                document.getElementById('resultMessage').textContent = 'Error al registrar la salida';
            });
        }
    </script>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
