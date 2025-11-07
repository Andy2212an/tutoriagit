<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <style>
        .form-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #0d6efd;
        }
        .form-section h5 {
            color: #0d6efd;
            margin-bottom: 15px;
        }
        .apoderado-item {
            background: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 10px;
            border: 1px solid #dee2e6;
        }
        .select2-container {
            width: 100% !important;
        }
    </style>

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
                <h2><i class="bi bi-person-plus-fill me-2"></i><?= $title ?></h2>
                <a href="<?= base_url('index.php/admin/matriculas') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Volver
                </a>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('index.php/admin/matriculas/guardar') ?>" method="POST">

                <!-- SECCIÓN 1: DATOS DEL ESTUDIANTE -->
                <div class="form-section">
                    <h5><i class="bi bi-person-fill me-2"></i>1. Seleccionar Estudiante</h5>
                    
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>⚠️ Requisito previo:</strong> El estudiante DEBE estar registrado primero en <strong>Gestionar Personas</strong> con tipo ESTUDIANTE.
                        <br><br>
                        <strong>Flujo correcto:</strong>
                        <ol class="mb-0 mt-2">
                            <li>Ir a <strong>Gestionar Personas</strong> → Crear Persona con tipo <strong>ESTUDIANTE</strong></li>
                            <li>Regresar aquí para matricular al estudiante (se crea usuario <code>DNI@gmail.com</code> y código QR)</li>
                        </ol>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="form-label">Seleccionar Estudiante para Matricular <span class="text-danger">*</span></label>
                            <select class="form-select" id="idestudiante" name="idestudiante" required>
                                <option value="">Seleccione un estudiante...</option>
                                <?php if (!empty($estudiantes_disponibles)): ?>
                                    <?php foreach ($estudiantes_disponibles as $estudiante): ?>
                                        <option value="<?= $estudiante['idestudiante'] ?>" 
                                                data-idpersona="<?= $estudiante['idpersona'] ?>"
                                                data-dni="<?= $estudiante['dni'] ?>"
                                                data-nombre="<?= $estudiante['nombre_completo'] ?>">
                                            <?= $estudiante['dni'] ?> - <?= $estudiante['nombre_completo'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="" disabled>⚠️ No hay estudiantes disponibles. Registre primero en Gestionar Personas.</option>
                                <?php endif; ?>
                            </select>
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i> Solo aparecen personas con tipo ESTUDIANTE que no están matriculados.
                                <br><strong>Usuario y Código QR se generan automáticamente al matricular:</strong>
                                <br>• Usuario: <code>DNI@gmail.com</code> | Contraseña: <code>123456</code>
                                <br>• Código QR: <code>DNI del estudiante</code>
                            </small>
                        </div>
                    </div>
                </div>

                <!-- SECCIÓN 2: MATRÍCULA -->
                <div class="form-section">
                    <h5><i class="bi bi-folder-check me-2"></i>2. Información de Matrícula</h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Grupo / Aula <span class="text-danger">*</span></label>
                            <select class="form-select" name="idgrupo" required>
                                <option value="">Seleccione un grupo...</option>
                                <?php foreach ($grupos as $grupo): ?>
                                    <option value="<?= $grupo['idgrupo'] ?>">
                                        <?= $grupo['alectivo'] ?> - <?= $grupo['nivel'] ?> <?= $grupo['grado'] ?>-<?= $grupo['seccion'] ?>
                                        (Capacidad: <?= $grupo['capacidad'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de Matrícula</label>
                            <input type="date" class="form-control" name="fecha_matricula" value="<?= date('Y-m-d') ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Observaciones</label>
                            <textarea class="form-control" name="observaciones" rows="2" placeholder="Información adicional sobre la matrícula..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- SECCIÓN 3: APODERADOS -->
                <div class="form-section">
                    <h5><i class="bi bi-people-fill me-2"></i>3. Asignar Apoderado(s)</h5>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Importante:</strong> Solo se pueden seleccionar personas registradas como <strong>APODERADO</strong> en el módulo de Personas.
                        <br>Si no encuentra al apoderado en la lista, regístrelo primero en <strong>Gestionar Personas</strong> con tipo APODERADO.
                    </div>

                    <div id="apoderadosContainer">
                        <!-- Los apoderados se agregarán aquí dinámicamente -->
                    </div>

                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="agregarApoderado()">
                        <i class="bi bi-plus-circle me-2"></i>Agregar Apoderado
                    </button>
                </div>

                <!-- BOTONES DE ACCIÓN -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= base_url('index.php/admin/matriculas') ?>" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-2"></i>Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Guardar Matrícula
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        // Lista de personas apoderados disponibles
        const personasApoderados = <?= json_encode($personas_apoderados) ?>;
        let contadorApoderado = 0;

        $(document).ready(function() {
            // Inicializar Select2 para estudiantes
            $('#idestudiante').select2({
                placeholder: 'Busque por DNI o nombre del estudiante...',
                allowClear: true
            });

            // Agregar el primer apoderado automáticamente
            agregarApoderado();
        });

        function agregarApoderado() {
            contadorApoderado++;
            
            const html = `
                <div class="apoderado-item" id="apoderado-${contadorApoderado}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0">Apoderado #${contadorApoderado}</h6>
                        <button type="button" class="btn btn-danger btn-sm" onclick="eliminarApoderado(${contadorApoderado})">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Apoderado <span class="text-danger">*</span></label>
                            <select class="form-select select-apoderado" name="apoderados[]" required>
                                <option value="">Seleccione un apoderado...</option>
                                ${personasApoderados.map(p => `
                                    <option value="${p.idapoderado}">
                                        ${p.dni} - ${p.nombre_completo} (${p.relacion})
                                        ${p.telefono ? ' - Tel: ' + p.telefono : ''}
                                        ${p.apoderado_activo == '0' ? ' [Nuevo - se activará al vincular]' : ' ✓'}
                                    </option>
                                `).join('')}
                            </select>
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i> 
                                Solo aparecen personas registradas como <strong>APODERADO</strong>. 
                                Si no encuentra al apoderado, regístrelo primero en <a href="<?= base_url('index.php/admin/personas/crear') ?>" target="_blank">Gestionar Personas</a> con tipo APODERADO.
                            </small>
                        </div>
                    </div>
                </div>
            `;
            
            $('#apoderadosContainer').append(html);
        }

        function eliminarApoderado(id) {
            $(`#apoderado-${id}`).remove();
        }
    </script>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
