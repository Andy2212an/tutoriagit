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
            padding: 25px 20px;
            text-align: center;
            position: relative;
        }

        .carnet-header-logo {
            width: 60px;
            height: 60px;
            margin-bottom: 10px;
            border-radius: 50%;
            background: white;
            padding: 5px;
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
            overflow: hidden;
        }

        .foto-estudiante img {
            width: 100%;
            height: 100%;
            object-fit: cover;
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

        .info-item-content {
            flex: 1;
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
            margin: 20px 0;
        }

        .qr-section h3 {
            font-size: 14px;
            color: #2d3748;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .qr-section h3 i {
            color: #991B1B;
            margin-right: 8px;
        }

        #qrcode {
            display: inline-block;
            margin: 0 auto;
        }

        .codigo-qr-text {
            margin-top: 10px;
            font-size: 14px;
            color: #718096;
            font-weight: 500;
        }

        .carnet-footer {
            background: #f8f9fa;
            padding: 15px 20px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
        }

        .carnet-footer p {
            font-size: 12px;
            color: #6c757d;
            margin: 0;
            line-height: 1.6;
        }

        .carnet-footer p:first-child {
            font-weight: 600;
            color: #495057;
        }

        .carnet-footer p:last-child {
            margin-top: 3px;
            font-size: 11px;
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            color: #991B1B;
            border: none;
            padding: 15px 25px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }

        .print-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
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

            .carnet-container {
                box-shadow: none;
                margin: 0 auto;
            }

            .print-button {
                display: none;
            }

            /* Forzar colores en impresión */
            .carnet-header {
                background: linear-gradient(135deg, #991B1B 0%, #DC2626 100%) !important;
                color: white !important;
            }

            .carnet-header::after {
                background: linear-gradient(135deg, #991B1B 0%, #DC2626 100%) !important;
            }

            .foto-estudiante {
                background: linear-gradient(135deg, #991B1B 0%, #DC2626 100%) !important;
                color: white !important;
                border: 5px solid white !important;
            }

            .estudiante-nombre .badge {
                background: linear-gradient(135deg, #991B1B 0%, #DC2626 100%) !important;
                color: white !important;
            }

            .qr-section {
                background: #f7fafc !important;
            }

            .qr-section h4 {
                color: #991B1B !important;
            }

            .carnet-footer {
                background: #f7fafc !important;
                border-top: 2px solid #e2e8f0 !important;
            }
        }
    </style>
</head>
<body>

    <button class="print-button" onclick="window.print()">
        <i class="bi bi-printer me-2"></i>Imprimir Carnet
    </button>

    <div class="carnet-container">
        <!-- ENCABEZADO -->
        <div class="carnet-header">
            <img src="<?= base_url('img/horacios02.jpg') ?>" alt="Escudo" class="carnet-header-logo">
            <h1>I.E. "HORACIO ZEBALLOS GÁMEZ"</h1>
            <p>Pueblo Nuevo - Chincha</p>
        </div>

        <!-- CUERPO DEL CARNET -->
        <div class="carnet-body">
            <!-- FOTO -->
            <div class="foto-estudiante">
                <?php if (!empty($estudiante['foto'])): ?>
                    <img src="<?= base_url($estudiante['foto']) ?>" alt="Foto" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                <?php else: ?>
                    <?= strtoupper(substr($estudiante['nombres'], 0, 1)) ?><?= strtoupper(substr($estudiante['apellidos'], 0, 1)) ?>
                <?php endif; ?>
            </div>

            <!-- NOMBRE -->
            <div class="estudiante-nombre">
                <h2><?= esc($estudiante['nombres']) ?> <?= esc($estudiante['apellidos']) ?></h2>
                <span class="badge">ESTUDIANTE</span>
            </div>

            <!-- CÓDIGO QR -->
            <div class="qr-section">
                <h3><i class="bi bi-qr-code"></i> Código QR</h3>
                <div id="qrcode"></div>
                <div class="codigo-qr-text"><?= esc($estudiante['dni']) ?></div>
            </div>
        </div>

        <!-- PIE DE CARNET -->
        <div class="carnet-footer">
            <p><strong>Válido para:</strong> Año Lectivo <?= esc($estudiante['alectivo']) ?></p>
            <p style="margin-top: 5px; font-size: 10px;">
                Este carnet es personal e intransferible
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <script>
        // Generar código QR
        new QRCode(document.getElementById("qrcode"), {
            text: "<?= esc($estudiante['codigo_qr'] ?? $estudiante['dni']) ?>",
            width: 200,
            height: 200,
            colorDark: "#000000",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
    </script>
</body>
</html>
