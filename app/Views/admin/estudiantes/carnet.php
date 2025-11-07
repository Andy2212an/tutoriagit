<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carnet de Estudiante - <?= $estudiante['nombres'] ?> <?= $estudiante['apellidos'] ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #991B1B 0%, #DC2626 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .carnet-container {
            background: white;
            width: 350px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            position: relative;
        }

        .carnet-header {
            background: linear-gradient(135deg, #991B1B 0%, #DC2626 100%);
            color: white;
            padding: 20px;
            text-align: center;
            position: relative;
        }

        .carnet-header::after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: 0;
            right: 0;
            height: 40px;
            background: linear-gradient(135deg, #991B1B 0%, #DC2626 100%);
            clip-path: ellipse(60% 100% at 50% 0%);
        }

        .carnet-header-logo {
            width: 50px;
            height: 50px;
            margin: 0 auto 10px;
            display: block;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
            border-radius: 50%;
            object-fit: cover;
        }

        .carnet-header h1 {
            font-size: 18px;
            font-weight: 900;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .carnet-header p {
            margin: 5px 0 0 0;
            font-size: 12px;
            opacity: 0.9;
        }

        .carnet-body {
            padding: 40px 25px 25px;
        }

        .foto-estudiante {
            width: 120px;
            height: 120px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: linear-gradient(135deg, #991B1B 0%, #DC2626 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: white;
            font-weight: bold;
            border: 5px solid white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .estudiante-nombre {
            text-align: center;
            margin-bottom: 20px;
        }

        .estudiante-nombre h2 {
            font-size: 22px;
            font-weight: 700;
            color: #2d3748;
            margin: 0 0 5px 0;
        }

        .estudiante-nombre .badge {
            font-size: 12px;
            padding: 5px 15px;
            background: linear-gradient(135deg, #991B1B 0%, #DC2626 100%);
        }

        .info-item {
            display: flex;
            align-items: center;
            padding: 12px;
            background: #f7fafc;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .info-item i {
            font-size: 20px;
            color: #991B1B;
            margin-right: 15px;
            width: 25px;
            text-align: center;
        }

        .info-item .label {
            font-size: 11px;
            color: #718096;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .info-item .value {
            font-size: 15px;
            color: #2d3748;
            font-weight: 500;
        }

        .qr-section {
            text-align: center;
            padding: 20px;
            background: #f7fafc;
            border-radius: 15px;
            margin-top: 20px;
        }

        .qr-section h3 {
            font-size: 14px;
            color: #4a5568;
            margin-bottom: 15px;
            font-weight: 600;
        }

        #qrcode {
            display: inline-block;
            padding: 15px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .codigo-qr-text {
            margin-top: 10px;
            font-size: 13px;
            color: #718096;
            font-weight: 500;
            font-family: 'Courier New', monospace;
        }

        .actions {
            padding: 20px;
            display: flex;
            gap: 10px;
        }

        .btn-custom {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-descargar {
            background: linear-gradient(135deg, #991B1B 0%, #DC2626 100%);
            color: white;
        }

        .btn-descargar:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-volver {
            background: #e2e8f0;
            color: #4a5568;
        }

        .btn-volver:hover {
            background: #cbd5e0;
        }

        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

            body {
                background: white;
                padding: 0;
            }

            .actions {
                display: none;
            }

            .carnet-container {
                box-shadow: none;
                margin: 0 auto;
            }

            /* Forzar colores en impresión */
            .carnet-header {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
                color: white !important;
            }

            .foto-estudiante {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
                color: white !important;
            }

            .badge {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
                color: white !important;
            }

            .qr-section {
                background: #f7fafc !important;
            }

            .info-item {
                background: #f7fafc !important;
            }
        }

        @media (max-width: 400px) {
            .carnet-container {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="carnet-container" id="carnet">
        <div class="carnet-header">
            <img src="<?= base_url('img/horacios02.jpg') ?>" alt="Escudo" class="carnet-header-logo">
            <h1>I.E. "HORACIO ZEBALLOS GÁMEZ"</h1>
            <p>Pueblo Nuevo - Chincha</p>
        </div>

        <div class="carnet-body">
            <div class="foto-estudiante">
                <?= strtoupper(substr($estudiante['nombres'], 0, 1)) ?><?= strtoupper(substr($estudiante['apellidos'], 0, 1)) ?>
            </div>

            <div class="estudiante-nombre">
                <h2><?= esc($estudiante['nombres']) ?> <?= esc($estudiante['apellidos']) ?></h2>
                <span class="badge">ESTUDIANTE</span>
            </div>

            <div class="qr-section">
                <h3><i class="bi bi-qr-code"></i> Código QR</h3>
                <div id="qrcode"></div>
                <div class="codigo-qr-text"><?= esc($estudiante['codigo_qr']) ?></div>
            </div>
        </div>
    </div>

    <div class="actions">
        <button class="btn-custom btn-descargar" onclick="descargarCarnet()">
            <i class="bi bi-download me-2"></i>Descargar
        </button>
        <button class="btn-custom btn-volver" onclick="window.location.href='<?= base_url('index.php/admin/estudiantes') ?>'">
            <i class="bi bi-arrow-left me-2"></i>Volver
        </button>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    
    <script>
        let qrGenerado = false;

        // Generar código QR
        const qr = new QRCode(document.getElementById("qrcode"), {
            text: "<?= $estudiante['codigo_qr'] ?>",
            width: 150,
            height: 150,
            colorDark: "#2d3748",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });

        // Convertir canvas QR a imagen para que html2canvas lo capture correctamente
        setTimeout(() => {
            const qrContainer = document.getElementById("qrcode");
            const canvas = qrContainer.querySelector('canvas');
            if (canvas) {
                const img = document.createElement('img');
                img.src = canvas.toDataURL();
                img.style.width = '150px';
                img.style.height = '150px';
                qrContainer.innerHTML = '';
                qrContainer.appendChild(img);
            }
            qrGenerado = true;
        }, 500);

        // Función para descargar el carnet
        function descargarCarnet() {
            if (!qrGenerado) {
                alert('Espere un momento mientras se genera el código QR...');
                setTimeout(descargarCarnet, 500);
                return;
            }

            const carnet = document.getElementById('carnet');
            
            // Mostrar mensaje de carga
            const btnDescargar = document.querySelector('.btn-descargar');
            const textoOriginal = btnDescargar.innerHTML;
            btnDescargar.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Generando...';
            btnDescargar.disabled = true;
            
            html2canvas(carnet, {
                scale: 3,
                backgroundColor: '#ffffff',
                logging: false,
                useCORS: true,
                allowTaint: true
            }).then(canvas => {
                const link = document.createElement('a');
                link.download = 'carnet_<?= strtolower($estudiante['nombres']) ?>_<?= strtolower($estudiante['apellidos']) ?>.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
                
                // Restaurar botón
                btnDescargar.innerHTML = textoOriginal;
                btnDescargar.disabled = false;
            }).catch(error => {
                console.error('Error al generar carnet:', error);
                alert('Hubo un error al generar el carnet. Por favor, intenta nuevamente.');
                btnDescargar.innerHTML = textoOriginal;
                btnDescargar.disabled = false;
            });
        }

        // También permitir imprimir con Ctrl+P
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
        });
    </script>
</body>
</html>
