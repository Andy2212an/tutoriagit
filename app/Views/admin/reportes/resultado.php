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
    
    <style>
        /* Estilos para Impresión - Solo datos y porcentajes */
        @media print {
            /* Ocultar elementos innecesarios */
            .sidebar,
            .header,
            .btn,
            button,
            .d-flex.justify-content-between,
            .mt-4 {
                display: none !important;
            }
            
            /* Ajustar contenido principal */
            .main-content {
                margin-left: 0 !important;
                width: 100% !important;
                padding: 20px !important;
            }
            
            .dashboard-content {
                padding: 0 !important;
            }
            
            /* Título del reporte */
            .dashboard-content h2 {
                display: block !important;
                text-align: center;
                margin-bottom: 20px;
                font-size: 24px;
            }
            
            /* Información del reporte */
            .card {
                border: 1px solid #ddd !important;
                box-shadow: none !important;
                page-break-inside: avoid;
                margin-bottom: 20px !important;
            }
            
            .card-header {
                background-color: #f8f9fa !important;
                color: #000 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            /* Estadísticas - mantener colores */
            .bg-primary {
                background-color: #0d6efd !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .bg-success {
                background-color: #198754 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .bg-warning {
                background-color: #ffc107 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .bg-danger {
                background-color: #dc3545 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .text-white {
                color: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            /* Tabla */
            .table {
                font-size: 11px;
                page-break-inside: auto;
            }
            
            .table thead {
                background-color: #343a40 !important;
                color: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .table tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
            
            .table td, .table th {
                padding: 8px 5px !important;
            }
            
            /* Badges - mantener colores */
            .badge {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            /* Eliminar márgenes de página */
            @page {
                margin: 1cm;
            }
            
            body {
                margin: 0;
                padding: 0;
            }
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
                <h2><i class="bi bi-file-earmark-bar-graph me-2"></i><?= $title ?></h2>
                <a href="<?= base_url('index.php/admin/reportes') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Volver
                </a>
            </div>

            <!-- Alerta sobre formato Excel -->
            <div class="alert alert-info alert-dismissible fade show d-print-none" role="alert">
                <h6 class="alert-heading"><i class="bi bi-info-circle me-2"></i>Exportación a Excel</h6>
                <p class="mb-1">El archivo se descargará en formato <strong>CSV (delimitado por punto y coma)</strong> compatible con Excel en español.</p>
                <p class="mb-0"><small>Si los datos aparecen en una sola columna al abrir, use: <strong>Datos → Texto en columnas → Delimitado → Punto y coma</strong></small></p>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>

            <!-- Información del Reporte -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Información del Reporte</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <strong>Período:</strong>
                            <?php 
                                $periodos = [
                                    'dia' => 'Día',
                                    'semana' => 'Semana',
                                    'mes' => 'Mes',
                                    'anio' => 'Año'
                                ];
                                echo $periodos[$periodo] ?? 'N/A';
                            ?>
                        </div>
                        <div class="col-md-3">
                            <strong>Fecha Inicio:</strong> <?= date('d/m/Y', strtotime($fecha_inicio)) ?>
                        </div>
                        <div class="col-md-3">
                            <strong>Fecha Fin:</strong> <?= date('d/m/Y', strtotime($fecha_fin)) ?>
                        </div>
                        <div class="col-md-3">
                            <strong>Filtros:</strong>
                            <?php 
                                $filtros = [];
                                if ($nivel) $filtros[] = $nivel;
                                if ($grado) $filtros[] = "Grado $grado";
                                if ($seccion) $filtros[] = "Sección $seccion";
                                echo !empty($filtros) ? implode(' - ', $filtros) : 'Todos';
                            ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Estadísticas Generales -->
            <?php if (!empty($asistencias)): ?>
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h3><?= count($asistencias) ?></h3>
                                <p class="mb-0">Total Estudiantes</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h3>
                                    <?php 
                                        $suma = array_sum(array_column($asistencias, 'porcentaje_asistencia'));
                                        echo $suma > 0 ? round($suma / count($asistencias), 2) : 0;
                                    ?>%
                                </h3>
                                <p class="mb-0">Asistencia Promedio</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <h3><?= array_sum(array_column($asistencias, 'tardanzas')) ?></h3>
                                <p class="mb-0">Total Tardanzas</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-danger text-white">
                            <div class="card-body">
                                <h3><?= array_sum(array_column($asistencias, 'salidas_anticipadas')) ?></h3>
                                <p class="mb-0">Salidas Anticipadas</p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Tabla de Resultados -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-table me-2"></i>Detalle de Asistencia</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>DNI</th>
                                    <th>Estudiante</th>
                                    <th>Nivel</th>
                                    <th>Grado</th>
                                    <th>Sección</th>
                                    <th>Días Asistidos</th>
                                    <th>Tardanzas</th>
                                    <th>Salidas Anticipadas</th>
                                    <th>Total Días</th>
                                    <th>% Asistencia</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($asistencias)): ?>
                                    <?php foreach ($asistencias as $asist): ?>
                                        <tr>
                                            <td><?= $asist['dni'] ?></td>
                                            <td><?= $asist['estudiante'] ?></td>
                                            <td><?= $asist['nivel'] ?></td>
                                            <td><?= $asist['grado'] ?></td>
                                            <td><?= $asist['seccion'] ?></td>
                                            <td><?= $asist['dias_asistidos'] ?></td>
                                            <td>
                                                <?php if ($asist['tardanzas'] > 0): ?>
                                                    <span class="badge bg-warning"><?= $asist['tardanzas'] ?></span>
                                                <?php else: ?>
                                                    0
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($asist['salidas_anticipadas'] > 0): ?>
                                                    <span class="badge bg-danger"><?= $asist['salidas_anticipadas'] ?></span>
                                                <?php else: ?>
                                                    0
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $asist['total_dias'] ?></td>
                                            <td>
                                                <?php 
                                                    $porcentaje = $asist['porcentaje_asistencia'];
                                                    $clase = 'success';
                                                    if ($porcentaje < 70) $clase = 'danger';
                                                    elseif ($porcentaje < 80) $clase = 'warning';
                                                ?>
                                                <span class="badge bg-<?= $clase ?>"><?= $porcentaje ?>%</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="10" class="text-center">
                                            <i class="bi bi-info-circle me-2"></i>
                                            No hay registros de asistencia para los filtros seleccionados
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Botones de Exportación -->
            <?php if (!empty($asistencias)): ?>
                <div class="mt-4">
                    <button class="btn btn-success" onclick="window.print()">
                        <i class="bi bi-printer me-2"></i>Imprimir Reporte
                    </button>
                    <button class="btn btn-primary" onclick="exportarExcel()">
                        <i class="bi bi-file-earmark-excel me-2"></i>Exportar a Excel
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function exportarExcel() {
            // Export to CSV with semicolon delimiter (compatible with Excel Spanish)
            let csv = 'DNI;Estudiante;Nivel;Grado;Sección;Días Asistidos;Tardanzas;Salidas Anticipadas;Total Días;% Asistencia\n';
            
            <?php if (!empty($asistencias)): ?>
                <?php foreach ($asistencias as $asist): ?>
                    csv += '<?= $asist['dni'] ?>;';
                    csv += '<?= str_replace(';', ',', $asist['estudiante']) ?>;';
                    csv += '<?= $asist['nivel'] ?>;';
                    csv += '<?= $asist['grado'] ?>;';
                    csv += '<?= $asist['seccion'] ?>;';
                    csv += '<?= $asist['dias_asistidos'] ?>;';
                    csv += '<?= $asist['tardanzas'] ?>;';
                    csv += '<?= $asist['salidas_anticipadas'] ?>;';
                    csv += '<?= $asist['total_dias'] ?>;';
                    csv += '<?= $asist['porcentaje_asistencia'] ?>%\n';
                <?php endforeach; ?>
            <?php endif; ?>
            
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', 'reporte_asistencia_<?= date('Y-m-d') ?>.csv');
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    </script>
</body>
</html>
