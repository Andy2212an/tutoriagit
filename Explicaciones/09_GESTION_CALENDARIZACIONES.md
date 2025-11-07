# Gestión de Calendarizaciones

## 📅 ¿Qué son las Calendarizaciones?

Las **Calendarizaciones** son períodos académicos que definen:
- Rango de fechas del año lectivo
- Horarios generales de clases
- Tolerancia para tardanzas
- Asociación con grupos de estudiantes

## 🎯 Propósito

- Organizar el año escolar en períodos
- Definir horarios académicos
- Controlar asistencias dentro de fechas válidas
- Asociar grupos a períodos específicos

## 📁 Archivos Principales

### Modelo
- `app/Models/CalendarizacionModel.php`

### Controlador
- `app/Controllers/CalendarizacionController.php`
- `app/Controllers/Admin/CalendarizacionesController.php`

### Vistas
- `app/Views/admin/calendarizaciones/index.php`
- `app/Views/admin/calendarizaciones/crear.php`
- `app/Views/admin/calendarizaciones/editar.php`

## 📊 Estructura de la Tabla

```sql
CREATE TABLE calendarizaciones (
    idcalendarizacion INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    fechainicio DATE NOT NULL,
    fechafin DATE NOT NULL,
    horainicio TIME NOT NULL,
    horafin TIME NOT NULL,
    tolerancia_minutos INT(3) DEFAULT 15,
    activo TINYINT(1) DEFAULT 1,
    created_at DATETIME NULL,
    updated_at DATETIME NULL
);
```

### **Campos:**
- `nombre`: Nombre descriptivo (ej: "Año Lectivo 2025")
- `fechainicio`: Fecha de inicio del período
- `fechafin`: Fecha de fin del período
- `horainicio`: Hora de inicio de clases
- `horafin`: Hora de fin de clases
- `tolerancia_minutos`: Minutos de tolerancia para tardanzas (por defecto 15)
- `activo`: Estado de la calendarización

## 🔄 Funcionalidades

### 1. **Crear Calendarización**

```php
public function crear()
{
    $data = [
        'nombre'             => 'Año Lectivo 2025',
        'fechainicio'        => '2025-03-01',
        'fechafin'           => '2025-12-15',
        'horainicio'         => '07:30:00',
        'horafin'            => '13:30:00',
        'tolerancia_minutos' => 15,
        'activo'             => 1
    ];
    
    $calendarizacionModel->insert($data);
}
```

**Validaciones:**
- ✅ Fecha de inicio debe ser anterior a fecha de fin
- ✅ Hora de inicio debe ser anterior a hora de fin
- ✅ Fechas en formato válido
- ✅ Nombre único

---

### 2. **Listar Calendarizaciones**

```php
public function index()
{
    $calendarizaciones = $this->calendarizacionModel
                              ->orderBy('fechainicio', 'DESC')
                              ->findAll();
    
    // Calcular estadísticas
    foreach ($calendarizaciones as &$cal) {
        $cal['dias_totales'] = $this->calcularDiasTotales(
            $cal['fechainicio'], 
            $cal['fechafin']
        );
        
        $cal['grupos_asociados'] = $this->contarGrupos($cal['idcalendarizacion']);
    }
    
    return view('admin/calendarizaciones/index', ['calendarizaciones' => $calendarizaciones]);
}
```

---

### 3. **Editar Calendarización**

```php
public function actualizar()
{
    $id = $this->request->getPost('idcalendarizacion');
    
    $data = [
        'nombre'             => $this->request->getPost('nombre'),
        'fechainicio'        => $this->request->getPost('fechainicio'),
        'fechafin'           => $this->request->getPost('fechafin'),
        'horainicio'         => $this->request->getPost('horainicio'),
        'horafin'            => $this->request->getPost('horafin'),
        'tolerancia_minutos' => $this->request->getPost('tolerancia_minutos')
    ];
    
    // Validar que no haya grupos con asistencias registradas
    if ($this->tieneAsistencias($id)) {
        return redirect()->back()->with('error', 
            'No se puede modificar, existen asistencias registradas');
    }
    
    $this->calendarizacionModel->update($id, $data);
    
    return redirect()->to('/admin/calendarizaciones')
                     ->with('success', 'Calendarización actualizada');
}
```

---

### 4. **Activar/Desactivar Calendarización**

```php
public function cambiarEstado($id)
{
    $calendarizacion = $this->calendarizacionModel->find($id);
    
    // Solo puede haber una activa
    if (!$calendarizacion['activo']) {
        // Desactivar todas las demás
        $this->calendarizacionModel->update(null, ['activo' => 0]);
    }
    
    // Activar/desactivar la actual
    $nuevoEstado = !$calendarizacion['activo'];
    $this->calendarizacionModel->update($id, ['activo' => $nuevoEstado]);
    
    return redirect()->back()->with('success', 'Estado actualizado');
}
```

---

### 5. **Asociar Grupos**

```php
public function asociarGrupos($idcalendarizacion)
{
    // Obtener grupos disponibles
    $gruposDisponibles = $this->grupoModel
                              ->where('idcalendarizacion', null)
                              ->orWhere('idcalendarizacion', $idcalendarizacion)
                              ->findAll();
    
    $data = [
        'calendarizacion' => $this->calendarizacionModel->find($idcalendarizacion),
        'grupos'          => $gruposDisponibles
    ];
    
    return view('admin/calendarizaciones/asociar_grupos', $data);
}

public function guardarAsociacion()
{
    $idcalendarizacion = $this->request->getPost('idcalendarizacion');
    $grupos = $this->request->getPost('grupos'); // Array de IDs
    
    // Desasociar todos los grupos actuales
    $this->grupoModel->where('idcalendarizacion', $idcalendarizacion)
                     ->update(['idcalendarizacion' => null]);
    
    // Asociar grupos seleccionados
    foreach ($grupos as $idgrupo) {
        $this->grupoModel->update($idgrupo, ['idcalendarizacion' => $idcalendarizacion]);
    }
    
    return redirect()->to('/admin/calendarizaciones')
                     ->with('success', 'Grupos asociados correctamente');
}
```

---

## 📈 Métodos Útiles del Modelo

### **Verificar si una fecha está en rango**

```php
public function estaEnRango($idcalendarizacion, $fecha)
{
    $cal = $this->find($idcalendarizacion);
    if (!$cal) return false;
    
    return ($fecha >= $cal['fechainicio'] && $fecha <= $cal['fechafin']);
}
```

### **Obtener calendarización activa**

```php
public function obtenerActiva()
{
    return $this->where('activo', 1)->first();
}
```

### **Calcular días totales**

```php
public function calcularDiasTotales($fechaInicio, $fechaFin)
{
    $inicio = new DateTime($fechaInicio);
    $fin = new DateTime($fechaFin);
    $diferencia = $inicio->diff($fin);
    
    return $diferencia->days + 1;
}
```

### **Calcular días laborables**

```php
public function calcularDiasLaborables($idcalendarizacion)
{
    $cal = $this->find($idcalendarizacion);
    
    // Obtener días no laborables
    $diasNoLaborableModel = new DiaNoLaborableModel();
    $diasNoLaborables = $diasNoLaborableModel->obtenerDelRango(
        $cal['fechainicio'],
        $cal['fechafin']
    );
    
    $totalDias = $this->calcularDiasTotales($cal['fechainicio'], $cal['fechafin']);
    
    // Restar domingos y días no laborables
    $domingos = $this->contarDomingos($cal['fechainicio'], $cal['fechafin']);
    
    return $totalDias - $domingos - count($diasNoLaborables);
}

private function contarDomingos($fechaInicio, $fechaFin)
{
    $inicio = new DateTime($fechaInicio);
    $fin = new DateTime($fechaFin);
    $contador = 0;
    
    while ($inicio <= $fin) {
        if ($inicio->format('N') == 7) { // 7 = Domingo
            $contador++;
        }
        $inicio->modify('+1 day');
    }
    
    return $contador;
}
```

---

## 🎨 Vista Principal (index.php)

```php
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>Calendarizaciones</h3>
            <a href="<?= base_url('admin/calendarizaciones/crear') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nueva Calendarización
            </a>
        </div>
        
        <div class="card-body">
            <table class="table table-striped" id="table-calendarizaciones">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Fecha Inicio</th>
                        <th>Fecha Fin</th>
                        <th>Horario</th>
                        <th>Tolerancia</th>
                        <th>Grupos</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($calendarizaciones as $cal): ?>
                    <tr>
                        <td><?= esc($cal['nombre']) ?></td>
                        <td><?= date('d/m/Y', strtotime($cal['fechainicio'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($cal['fechafin'])) ?></td>
                        <td>
                            <?= date('H:i', strtotime($cal['horainicio'])) ?> - 
                            <?= date('H:i', strtotime($cal['horafin'])) ?>
                        </td>
                        <td><?= $cal['tolerancia_minutos'] ?> min</td>
                        <td>
                            <span class="badge bg-info">
                                <?= $cal['grupos_asociados'] ?> grupos
                            </span>
                        </td>
                        <td>
                            <?php if ($cal['activo']): ?>
                                <span class="badge bg-success">Activa</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Inactiva</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= base_url('admin/calendarizaciones/editar/'.$cal['idcalendarizacion']) ?>" 
                               class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            
                            <a href="<?= base_url('admin/calendarizaciones/asociar/'.$cal['idcalendarizacion']) ?>" 
                               class="btn btn-sm btn-info">
                                <i class="fas fa-users"></i> Grupos
                            </a>
                            
                            <a href="<?= base_url('admin/calendarizaciones/cambiar-estado/'.$cal['idcalendarizacion']) ?>" 
                               class="btn btn-sm btn-<?= $cal['activo'] ? 'secondary' : 'success' ?>"
                               onclick="return confirm('¿Cambiar estado?')">
                                <i class="fas fa-toggle-<?= $cal['activo'] ? 'on' : 'off' ?>"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#table-calendarizaciones').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
        }
    });
});
</script>
```

---

## 🔄 Flujo de Uso

```
1. Administrador crea calendarización
   ↓
2. Define fechas y horarios del período
   ↓
3. Establece tolerancia para tardanzas
   ↓
4. Asocia grupos a la calendarización
   ↓
5. Activa la calendarización
   ↓
6. Sistema valida asistencias según calendarización
```

---

## 📊 Reglas de Negocio

1. **Solo puede haber una calendarización activa** a la vez
2. **Fecha inicio < Fecha fin**
3. **Hora inicio < Hora fin**
4. **No se puede eliminar** si tiene grupos asociados con asistencias
5. **Tolerancia por defecto**: 15 minutos
6. **Grupos pueden cambiar** de calendarización si no tienen asistencias

---

## 🎯 Casos de Uso

### **Caso 1: Crear Año Lectivo**
```
- Nombre: "Año Lectivo 2025"
- Inicio: 01/03/2025
- Fin: 15/12/2025
- Horario: 07:30 - 13:30
- Tolerancia: 15 minutos
```

### **Caso 2: Período de Vacaciones**
```
- Marcar como inactiva
- Registrar en tabla dias_no_laborables
- Asistencias no se registran en esas fechas
```

### **Caso 3: Cambio de Horario**
```
- Editar horainicio/horafin
- Afecta cálculo de tardanzas
- Aplicable a partir de próxima asistencia
```

---

## 🔐 Permisos

- **Crear/Editar/Eliminar**: Solo ADMIN
- **Ver**: ADMIN, DOCENTE
- **Asociar Grupos**: Solo ADMIN

---

## 📈 Reportes Relacionados

- Total de días del período
- Días laborables (descontando feriados)
- Días transcurridos vs restantes
- Porcentaje de avance del año
- Grupos asociados
- Asistencias registradas en el período

---

**Siguiente**: [10_CONTROL_ASISTENCIAS.md](10_CONTROL_ASISTENCIAS.md) - Sistema de asistencias
