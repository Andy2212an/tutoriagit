<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>

<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle"><i class="bi bi-list"></i></button>
                <div>
                    <h4>Días No Laborables</h4>
                    <p>Gestión de feriados, vacaciones y días sin clases</p>
                </div>
            </div>
            <div class="header-right">
                <div class="user-profile">
                    <div class="user-avatar"><?= strtoupper(substr(session('usuario_nombre'), 0, 1)) ?></div>
                    <div class="user-info">
                        <h6><?= session('usuario_nombre') ?></h6>
                        <span>Administrador</span>
                    </div>
                    <a href="<?= base_url('index.php/logout') ?>" class="logout-btn"><i class="bi bi-box-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <div class="container-fluid" style="padding-top: 2rem;">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-calendar-x"></i> Días No Laborables</h2>
                <div class="btn-group">
                    <a href="<?= base_url('index.php/admin/dias-no-laborables/create') ?>" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Registrar Día
                    </a>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#rangoModal">
                        <i class="bi bi-calendar-range"></i> Registrar Rango
                    </button>
                </div>
            </div>

    <!-- Mensajes -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle"></i> <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?= base_url('index.php/admin/dias-no-laborables') ?>">
                <div class="row align-items-end">
                    <div class="col-md-3">
                        <label for="mes" class="form-label">Mes</label>
                        <select name="mes" id="mes" class="form-select">
                            <?php 
                            $meses = [
                                '01' => 'Enero', '02' => 'Febrero', '03' => 'Marzo',
                                '04' => 'Abril', '05' => 'Mayo', '06' => 'Junio',
                                '07' => 'Julio', '08' => 'Agosto', '09' => 'Septiembre',
                                '10' => 'Octubre', '11' => 'Noviembre', '12' => 'Diciembre'
                            ];
                            foreach($meses as $num => $nombre): 
                                $selected = ($mes == $num) ? 'selected' : '';
                            ?>
                                <option value="<?= $num ?>" <?= $selected ?>><?= $nombre ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="anio" class="form-label">Año</label>
                        <select name="anio" id="anio" class="form-select">
                            <?php for($i = 2024; $i <= 2030; $i++): 
                                $selected = ($anio == $i) ? 'selected' : '';
                            ?>
                                <option value="<?= $i ?>" <?= $selected ?>><?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Filtrar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Estadísticas -->
    <?php if (!empty($totalesPorTipo)): ?>
    <div class="row mb-4">
        <?php 
        $iconos = [
            'FERIADO' => ['icon' => 'calendar-event', 'color' => 'danger'],
            'VACACIONES' => ['icon' => 'sun', 'color' => 'warning'],
            'SUSPENSION' => ['icon' => 'exclamation-triangle', 'color' => 'info'],
            'OTRO' => ['icon' => 'calendar-x', 'color' => 'secondary']
        ];
        foreach($totalesPorTipo as $stat): 
            $config = $iconos[$stat['tipo']] ?? ['icon' => 'calendar-x', 'color' => 'secondary'];
        ?>
        <div class="col-md-3 col-6 mb-3">
            <div class="card border-<?= $config['color'] ?>">
                <div class="card-body text-center">
                    <i class="bi bi-<?= $config['icon'] ?> text-<?= $config['color'] ?>" style="font-size: 2rem;"></i>
                    <h3 class="mt-2 mb-0"><?= $stat['total'] ?></h3>
                    <p class="text-muted mb-0"><?= ucfirst(strtolower($stat['tipo'])) ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Tabla de días no laborables -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-calendar3"></i> 
                <?= $meses[$mes] ?? '' ?> <?= $anio ?>
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Día</th>
                            <th>Tipo</th>
                            <th>Descripción</th>
                            <th>Afecta a</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($diasNoLaborables)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="bi bi-calendar-check" style="font-size: 48px; color: #dee2e6;"></i>
                                    <p class="text-muted mt-2">No hay días no laborables registrados para este mes</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php 
                            $diasSemana = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
                            $badgeColors = [
                                'FERIADO' => 'danger',
                                'VACACIONES' => 'warning',
                                'SUSPENSION' => 'info',
                                'OTRO' => 'secondary'
                            ];
                            foreach($diasNoLaborables as $dia): 
                                $diaSemana = $diasSemana[date('w', strtotime($dia['fecha']))];
                                $badgeColor = $badgeColors[$dia['tipo']] ?? 'secondary';
                            ?>
                                <tr>
                                    <td><strong><?= date('d/m/Y', strtotime($dia['fecha'])) ?></strong></td>
                                    <td><?= $diaSemana ?></td>
                                    <td>
                                        <span class="badge bg-<?= $badgeColor ?>">
                                            <?= $dia['tipo'] ?>
                                        </span>
                                    </td>
                                    <td><?= esc($dia['descripcion']) ?></td>
                                    <td>
                                        <?php if($dia['afecta_a'] == 'TODOS'): ?>
                                            <span class="badge bg-dark">Todos</span>
                                        <?php else: ?>
                                            <span class="badge bg-primary"><?= $dia['afecta_a'] ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($dia['activo']): ?>
                                            <span class="badge bg-success">Activo</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group" role="group">
                                            <a href="<?= base_url('index.php/admin/dias-no-laborables/edit/' . $dia['id']) ?>" 
                                               class="btn btn-sm btn-primary" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/admin/dias-no-laborables/delete/' . $dia['id']) ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('¿Estás seguro de eliminar este día no laborable?')" 
                                               title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<!-- Modal para Registrar Rango -->
<div class="modal fade" id="rangoModal" tabindex="-1" aria-labelledby="rangoModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="rangoModalLabel">
                    <i class="bi bi-calendar-range"></i> Registrar Rango de Fechas
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formRango">
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        <strong>Registra múltiples días a la vez.</strong><br>
                        Ejemplo: Vacaciones de verano del 01/01 al 31/01 (31 días)
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="fecha_inicio" class="form-label">Fecha Inicio <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="fecha_fin" class="form-label">Fecha Fin <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="tipo_rango" class="form-label">Tipo <span class="text-danger">*</span></label>
                        <select name="tipo" id="tipo_rango" class="form-select" required>
                            <option value="">-- Seleccione --</option>
                            <option value="FERIADO">🎉 Feriado</option>
                            <option value="VACACIONES" selected>☀️ Vacaciones</option>
                            <option value="SUSPENSION">⚠️ Suspensión de Clases</option>
                            <option value="OTRO">📌 Otro</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="descripcion_rango" class="form-label">Descripción <span class="text-danger">*</span></label>
                        <input type="text" name="descripcion" id="descripcion_rango" class="form-control" 
                               placeholder="Ej: Vacaciones de Verano 2025" maxlength="255" required>
                    </div>

                    <div class="mb-3">
                        <label for="afecta_a_rango" class="form-label">Afecta a <span class="text-danger">*</span></label>
                        <select name="afecta_a" id="afecta_a_rango" class="form-select" required>
                            <option value="">-- Seleccione --</option>
                            <option value="TODOS" selected>👥 Todos (Primaria y Secundaria)</option>
                            <option value="PRIMARIA">🎒 Solo Primaria</option>
                            <option value="SECUNDARIA">📚 Solo Secundaria</option>
                        </select>
                    </div>

                    <div id="alertRango"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-success" id="btnGuardarRango">
                        <i class="bi bi-save"></i> Registrar Rango
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Script para registrar rango de fechas
document.getElementById('formRango').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const btnGuardar = document.getElementById('btnGuardarRango');
    const alertDiv = document.getElementById('alertRango');
    const formData = new FormData(this);
    
    // Deshabilitar botón
    btnGuardar.disabled = true;
    btnGuardar.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Registrando...';
    
    // Enviar datos
    fetch('<?= base_url('index.php/admin/dias-no-laborables/store-multiple') ?>', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alertDiv.innerHTML = `
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle"></i>
                    <strong>¡Éxito!</strong> ${data.message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            
            // Recargar después de 2 segundos
            setTimeout(() => {
                location.reload();
            }, 2000);
        } else {
            alertDiv.innerHTML = `
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>Error:</strong> ${data.message || 'No se pudo registrar el rango'}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            btnGuardar.disabled = false;
            btnGuardar.innerHTML = '<i class="bi bi-save"></i> Registrar Rango';
        }
    })
    .catch(error => {
        alertDiv.innerHTML = `
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle"></i>
                <strong>Error:</strong> No se pudo conectar con el servidor
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        btnGuardar.disabled = false;
        btnGuardar.innerHTML = '<i class="bi bi-save"></i> Registrar Rango';
    });
});
</script>

        </div>
    </div>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
