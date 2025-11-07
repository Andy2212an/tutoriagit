<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>
<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

<style>
    .upload-area {
        border: 3px dashed #dee2e6;
        border-radius: 10px;
        padding: 40px;
        text-align: center;
        background: #f8f9fa;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .upload-area:hover {
        border-color: #0d6efd;
        background: #e7f3ff;
    }
    
    .upload-area.dragover {
        border-color: #198754;
        background: #d1f5e3;
    }
    
    .upload-icon {
        font-size: 64px;
        color: #6c757d;
        margin-bottom: 20px;
    }
    
    .btn-download {
        padding: 12px 25px;
        border-radius: 8px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    
    .instruction-card {
        background: #fff3cd;
        border-left: 4px solid #ffc107;
        padding: 20px;
        margin-bottom: 20px;
        border-radius: 5px;
    }
    
    .step-card {
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 15px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .step-number {
        background: #0d6efd;
        color: white;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-right: 15px;
    }
</style>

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
            <h2><i class="bi bi-file-earmark-spreadsheet me-2"></i><?= $title ?></h2>
            <a href="<?= base_url('index.php/admin/matriculas') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-2"></i>Volver
            </a>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('warning')): ?>
            <div class="alert alert-warning alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle me-2"></i><?= session()->getFlashdata('warning') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-x-circle me-2"></i><?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Instrucción Principal -->
        <div class="instruction-card">
            <h5><i class="bi bi-info-circle me-2"></i>Importación Masiva de Estudiantes</h5>
            <p class="mb-2">Este módulo permite registrar <strong>múltiples estudiantes de una sola vez</strong> desde un archivo Excel (CSV).</p>
            <p class="mb-0"><strong>Incluye:</strong> Datos personales, matrícula, hasta 2 apoderados y creación automática de usuarios.</p>
        </div>

        <!-- Alerta Importante sobre Excel -->
        <div class="alert alert-warning alert-dismissible fade show">
            <h6 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>¿Los datos se ven en una sola columna en Excel?</h6>
            <p class="mb-2">Si al abrir la plantilla CSV en Excel <strong>todos los datos aparecen en una sola columna (columna A)</strong> en lugar de estar separados en columnas, esto es normal.</p>
            <p class="mb-0">📥 <strong>Solución:</strong> Descargue el archivo <strong>"¿Cómo Abrir en Excel?"</strong> (botón amarillo abajo) que explica 4 métodos diferentes para abrir correctamente el archivo.</p>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>

        <!-- Pasos -->
        <div class="row mb-4">
            <div class="col-md-12">
                <h4 class="mb-3"><i class="bi bi-list-ol me-2"></i>Pasos para Importar</h4>
                
                <!-- Paso 1 -->
                <div class="step-card">
                    <div class="d-flex align-items-start">
                        <span class="step-number">1</span>
                        <div>
                            <h5 class="mb-2">Descargar Plantilla y Instrucciones</h5>
                            <p class="text-muted mb-3">Descargue la plantilla Excel y lea las instrucciones detalladas antes de continuar.</p>
                            <a href="<?= base_url('index.php/admin/importar/descargar-plantilla') ?>" class="btn btn-success btn-download">
                                <i class="bi bi-download"></i>
                                Descargar Plantilla CSV
                            </a>
                            <a href="<?= base_url('index.php/admin/importar/descargar-instrucciones') ?>" class="btn btn-info btn-download ms-2">
                                <i class="bi bi-file-text"></i>
                                Descargar Instrucciones
                            </a>
                            <a href="<?= base_url('index.php/admin/importar/como-abrir-excel') ?>" class="btn btn-warning btn-download ms-2">
                                <i class="bi bi-question-circle"></i>
                                ¿Cómo Abrir en Excel?
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Paso 2 -->
                <div class="step-card">
                    <div class="d-flex align-items-start">
                        <span class="step-number">2</span>
                        <div>
                            <h5 class="mb-2">Llenar Datos en Excel</h5>
                            <p class="text-muted mb-2">Abra la plantilla en Excel y complete los datos:</p>
                            <ul class="text-muted mb-2">
                                <li><strong>DNI:</strong> 8 dígitos (obligatorio)</li>
                                <li><strong>Nombres y Apellidos:</strong> Datos completos del estudiante</li>
                                <li><strong>Género:</strong> MASCULINO o FEMENINO</li>
                                <li><strong>Fecha de Nacimiento:</strong> Formato YYYY-MM-DD (ej: 2010-05-15)</li>
                                <li><strong>Nivel, Grado, Sección:</strong> El grupo debe existir previamente</li>
                                <li><strong>Año Lectivo:</strong> Ejemplo: 2025</li>
                                <li><strong>Apoderados:</strong> Hasta 2 apoderados (opcional)</li>
                            </ul>
                            <div class="alert alert-info py-2 mb-0">
                                <small><i class="bi bi-info-circle me-1"></i><strong>Generado automáticamente:</strong> Usuario (DNI@gmail.com), contraseña (123456) y fecha de matrícula (hoy)</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Paso 3 -->
                <div class="step-card">
                    <div class="d-flex align-items-start">
                        <span class="step-number">3</span>
                        <div>
                            <h5 class="mb-2">Abrir y Guardar como CSV</h5>
                            <p class="text-muted mb-2"><strong>IMPORTANTE:</strong> Al abrir el archivo en Excel, las columnas deben estar separadas (punto y coma como delimitador).</p>
                            <p class="text-muted mb-2">Si los datos aparecen en una sola columna, descargue el archivo <strong>"¿Cómo Abrir en Excel?"</strong> (botón amarillo arriba).</p>
                            <p class="text-muted mb-0">Guarde el archivo en formato <strong>CSV (delimitado por comas)</strong> con codificación UTF-8.</p>
                            <small class="text-danger">⚠️ NO usar formato XLS o XLSX, solo CSV</small>
                        </div>
                    </div>
                </div>

                <!-- Paso 4 -->
                <div class="step-card">
                    <div class="d-flex align-items-start">
                        <span class="step-number">4</span>
                        <div>
                            <h5 class="mb-2">Subir Archivo CSV</h5>
                            <p class="text-muted">Seleccione el archivo CSV y haga clic en Importar.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulario de Carga -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-cloud-upload me-2"></i>Subir Archivo CSV</h5>
            </div>
            <div class="card-body">
                <form action="<?= base_url('index.php/admin/importar/procesar') ?>" method="POST" enctype="multipart/form-data" id="formImportar">
                    
                    <div class="upload-area" id="uploadArea">
                        <div class="upload-icon">
                            <i class="bi bi-cloud-arrow-up"></i>
                        </div>
                        <h5>Arrastre el archivo CSV aquí</h5>
                        <p class="text-muted">o haga clic para seleccionar</p>
                        <input type="file" name="archivo_csv" id="archivo_csv" accept=".csv" required style="display: none;">
                        <button type="button" class="btn btn-primary mt-3" onclick="document.getElementById('archivo_csv').click()">
                            <i class="bi bi-folder2-open me-2"></i>Seleccionar Archivo
                        </button>
                        <div id="nombreArchivo" class="mt-3 text-success fw-bold"></div>
                    </div>

                    <div class="mt-4 d-flex justify-content-between">
                        <button type="submit" class="btn btn-success btn-lg" id="btnImportar" disabled>
                            <i class="bi bi-upload me-2"></i>Importar Estudiantes
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="location.reload()">
                            <i class="bi bi-arrow-clockwise me-2"></i>Limpiar
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Información Adicional -->
        <div class="alert alert-info mt-4">
            <h6><i class="bi bi-lightbulb me-2"></i>Información Importante:</h6>
            <ul class="mb-0">
                <li>Los <strong>grupos/aulas</strong> deben estar creados previamente en el sistema</li>
                <li>Se crearán automáticamente: <strong>usuarios</strong> (DNI@gmail.com / 123456), <strong>fecha de matrícula</strong> (hoy) y <strong>códigos QR</strong></li>
                <li>Los <strong>apoderados</strong> pueden reutilizarse si ya existen (por DNI)</li>
                <li><strong>NO necesita ingresar:</strong> Email del estudiante ni fecha de matrícula (se generan automáticamente)</li>
                <li><strong>Columnas vacías:</strong> Si hay celdas vacías al final de las filas, no hay problema (el sistema las ajusta automáticamente)</li>
                <li><strong>Importante:</strong> NO usar punto y coma (;) dentro de los datos, solo como separador de columnas</li>
                <li>Se recomienda <strong>probar primero con 2-3 estudiantes</strong> antes de importar grandes cantidades</li>
            </ul>
        </div>
    </div>
</div>

<script>
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('archivo_csv');
    const nombreArchivo = document.getElementById('nombreArchivo');
    const btnImportar = document.getElementById('btnImportar');

    // Drag and Drop
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        uploadArea.addEventListener(eventName, () => {
            uploadArea.classList.add('dragover');
        }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, () => {
            uploadArea.classList.remove('dragover');
        }, false);
    });

    uploadArea.addEventListener('drop', function(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        fileInput.files = files;
        handleFiles(files);
    });

    // Click para seleccionar
    uploadArea.addEventListener('click', function() {
        fileInput.click();
    });

    fileInput.addEventListener('change', function() {
        handleFiles(this.files);
    });

    function handleFiles(files) {
        if (files.length > 0) {
            const file = files[0];
            if (file.name.endsWith('.csv')) {
                nombreArchivo.innerHTML = '<i class="bi bi-file-earmark-check me-2"></i>Archivo seleccionado: ' + file.name;
                btnImportar.disabled = false;
            } else {
                nombreArchivo.innerHTML = '<i class="bi bi-exclamation-triangle me-2 text-danger"></i>Por favor seleccione un archivo CSV';
                btnImportar.disabled = true;
            }
        }
    }

    // Confirmar antes de importar
    document.getElementById('formImportar').addEventListener('submit', function(e) {
        if (!confirm('¿Está seguro de importar este archivo? Se crearán todos los estudiantes, usuarios y matrículas.')) {
            e.preventDefault();
        } else {
            btnImportar.disabled = true;
            btnImportar.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Importando...';
        }
    });
</script>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
