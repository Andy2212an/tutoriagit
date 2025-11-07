# Control de Asistencias

## 📋 Visión General

El **Control de Asistencias** es uno de los módulos más importantes del sistema. Permite:
- Registrar entrada y salida de estudiantes
- Marcar estados (Presente, Tardanza, Ausente, Justificado)
- Registrar salidas anticipadas
- Llevar control mediante código QR o manual
- Generar reportes detallados

## 🎯 Objetivos

- Automatizar el registro de asistencias
- Reducir errores de registro manual
- Llevar historial completo por estudiante
- Generar reportes para análisis
- Notificar salidas anticipadas

## 📊 Estructura de la Tabla

```sql
CREATE TABLE asistencias (
    idasistencia INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    idestudiante INT(11) UNSIGNED NOT NULL,
    idgrupo INT(11) UNSIGNED NOT NULL,
    fecha DATE NOT NULL,
    hora_entrada TIME NULL,
    hora_salida TIME NULL,
    tipo_salida ENUM('NORMAL', 'ANTICIPADA') DEFAULT 'NORMAL',
    tipo_registro ENUM('ENTRADA', 'SALIDA') DEFAULT 'ENTRADA',
    estado ENUM('PRESENTE', 'TARDANZA', 'AUSENTE', 'JUSTIFICADO') DEFAULT 'PRESENTE',
    metodo_registro ENUM('QR', 'MANUAL') DEFAULT 'QR',
    observaciones TEXT NULL,
    registrado_por INT(11) UNSIGNED NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL,
    
    UNIQUE KEY uk_asistencia_diaria_tipo (idestudiante, idgrupo, fecha, tipo_registro)
);
```

### **Campos Clave:**

- **tipo_registro**: Separa ENTRADA de SALIDA (dos registros por día)
- **estado**: Estado de la asistencia
  - `PRESENTE`: Asistió a tiempo
  - `TARDANZA`: Llegó tarde (según tolerancia)
  - `AUSENTE`: No asistió
  - `JUSTIFICADO`: Falta justificada
- **tipo_salida**: Tipo de salida
  - `NORMAL`: Salida en horario
  - `ANTICIPADA`: Salida antes de tiempo
- **metodo_registro**: Forma de registro
  - `QR`: Escaneado de código QR
  - `MANUAL`: Registro manual por docente/admin
- **observaciones**: Motivos de tardanza, salida anticipada, etc.
- **registrado_por**: Usuario que registró (docente/admin)

---

## 🔄 Flujos de Registro

### **Flujo 1: Registro de Entrada**

```
1. Estudiante llega a la institución
   ↓
2. Escanea su código QR o se registra manualmente
   ↓
3. Sistema verifica:
   - ¿Fecha es laborable?
   - ¿Ya tiene entrada registrada hoy?
   - ¿Hora dentro de horario de calendarización?
   ↓
4. Sistema determina estado:
   - Antes de hora_entrada + tolerancia → PRESENTE
   - Después de tolerancia → TARDANZA
   ↓
5. Se crea registro de ENTRADA
   ↓
6. Se notifica confirmación
```

### **Flujo 2: Registro de Salida**

```
1. Estudiante sale de la institución
   ↓
2. Escanea QR o se registra manualmente
   ↓
3. Sistema verifica:
   - ¿Tiene entrada registrada hoy?
   - ¿Ya tiene salida registrada?
   ↓
4. Sistema determina tipo_salida:
   - Hora >= hora_fin → NORMAL
   - Hora < hora_fin → ANTICIPADA
   ↓
5. Si es anticipada:
   - Solicita observaciones (motivo)
   - Requiere aprobación docente/admin
   ↓
6. Se crea registro de SALIDA
```

---

## 📝 Código del Controlador

### **AsistenciasController.php**

```php
<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class AsistenciasController extends BaseController
{
    protected $db;
    protected $calendarizacionModel;
    protected $diaNoLaborableModel;
    
    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->calendarizacionModel = new \App\Models\CalendarizacionModel();
        $this->diaNoLaborableModel = new \App\Models\DiaNoLaborableModel();
    }
    
    /**
     * Mostrar control de asistencias
     */
    public function index()
    {
        $data['grupos'] = $this->db->table('grupos')
                                   ->where('activo', 1)
                                   ->orderBy('nivel, grado, seccion')
                                   ->get()
                                   ->getResultArray();
        
        return view('admin/asistencias/index', $data);
    }
    
    /**
     * Registrar asistencias de un grupo
     */
    public function registrar($idgrupo)
    {
        $fecha = $this->request->getGet('fecha') ?? date('Y-m-d');
        
        // Validar que la fecha sea laborable
        if (!$this->diaNoLaborableModel->esLaborable($fecha)) {
            return redirect()->back()->with('error', 'La fecha seleccionada no es laborable');
        }
        
        // Obtener calendarización activa
        $calendarizacion = $this->calendarizacionModel->obtenerActiva();
        
        // Verificar que la fecha esté en el rango
        if (!$this->calendarizacionModel->estaEnRango($calendarizacion['idcalendarizacion'], $fecha)) {
            return redirect()->back()->with('error', 'La fecha está fuera del período académico');
        }
        
        // Obtener estudiantes del grupo con sus asistencias
        $query = $this->db->table('matriculas m')
                          ->select('e.idestudiante, e.dni, u.nombres, u.apellidos, e.codigo_qr,
                                   a.idasistencia, a.estado, a.hora_entrada, a.observaciones')
                          ->join('estudiantes e', 'e.idestudiante = m.idestudiante')
                          ->join('usuarios u', 'u.id = e.idusuario')
                          ->join('asistencias a', "a.idestudiante = e.idestudiante 
                                                   AND a.idgrupo = m.idgrupo 
                                                   AND a.fecha = '$fecha' 
                                                   AND a.tipo_registro = 'ENTRADA'", 'left')
                          ->where('m.idgrupo', $idgrupo)
                          ->where('m.estado', 'ACTIVO')
                          ->where('e.activo', 1)
                          ->orderBy('u.apellidos, u.nombres')
                          ->get();
        
        $data['estudiantes'] = $query->getResultArray();
        $data['idgrupo'] = $idgrupo;
        $data['fecha'] = $fecha;
        $data['calendarizacion'] = $calendarizacion;
        
        return view('admin/asistencias/registrar', $data);
    }
    
    /**
     * Guardar asistencias
     */
    public function guardar()
    {
        $idgrupo = $this->request->getPost('idgrupo');
        $fecha = $this->request->getPost('fecha');
        $estudiantes = $this->request->getPost('estudiantes'); // Array
        $estados = $this->request->getPost('estados'); // Array
        $observaciones = $this->request->getPost('observaciones'); // Array
        
        // Obtener calendarización
        $calendarizacion = $this->calendarizacionModel->obtenerActiva();
        $horaActual = date('H:i:s');
        
        $this->db->transStart();
        
        foreach ($estudiantes as $idestudiante) {
            $estado = $estados[$idestudiante] ?? 'AUSENTE';
            $obs = $observaciones[$idestudiante] ?? null;
            
            // Calcular hora de entrada
            if ($estado !== 'AUSENTE') {
                $horaEntrada = $horaActual;
            } else {
                $horaEntrada = null;
            }
            
            // Verificar si es tardanza
            if ($estado === 'PRESENTE' && $horaEntrada) {
                $horaTolerada = $this->calcularHoraTolerada(
                    $calendarizacion['horainicio'],
                    $calendarizacion['tolerancia_minutos']
                );
                
                if ($horaEntrada > $horaTolerada) {
                    $estado = 'TARDANZA';
                }
            }
            
            // Verificar si ya existe registro
            $existe = $this->db->table('asistencias')
                               ->where('idestudiante', $idestudiante)
                               ->where('idgrupo', $idgrupo)
                               ->where('fecha', $fecha)
                               ->where('tipo_registro', 'ENTRADA')
                               ->get()
                               ->getRowArray();
            
            $asistenciaData = [
                'idestudiante'    => $idestudiante,
                'idgrupo'         => $idgrupo,
                'fecha'           => $fecha,
                'hora_entrada'    => $horaEntrada,
                'tipo_registro'   => 'ENTRADA',
                'estado'          => $estado,
                'metodo_registro' => 'MANUAL',
                'observaciones'   => $obs,
                'registrado_por'  => session()->get('id')
            ];
            
            if ($existe) {
                // Actualizar
                $this->db->table('asistencias')
                         ->where('idasistencia', $existe['idasistencia'])
                         ->update($asistenciaData);
            } else {
                // Insertar
                $this->db->table('asistencias')->insert($asistenciaData);
            }
        }
        
        $this->db->transComplete();
        
        if ($this->db->transStatus() === false) {
            return redirect()->back()->with('error', 'Error al guardar asistencias');
        }
        
        return redirect()->to('/admin/asistencias')->with('success', 'Asistencias guardadas correctamente');
    }
    
    /**
     * Registrar salida
     */
    public function registrarSalida($idgrupo)
    {
        $fecha = $this->request->getGet('fecha') ?? date('Y-m-d');
        
        // Obtener estudiantes que tienen entrada pero no salida
        $query = $this->db->table('asistencias a')
                          ->select('a.idasistencia, e.idestudiante, e.dni, u.nombres, u.apellidos,
                                   a.hora_entrada, a.estado')
                          ->join('estudiantes e', 'e.idestudiante = a.idestudiante')
                          ->join('usuarios u', 'u.id = e.idusuario')
                          ->where('a.idgrupo', $idgrupo)
                          ->where('a.fecha', $fecha)
                          ->where('a.tipo_registro', 'ENTRADA')
                          ->where('a.estado !=', 'AUSENTE')
                          ->whereNotIn('a.idestudiante', function($builder) use ($idgrupo, $fecha) {
                              $builder->select('idestudiante')
                                      ->from('asistencias')
                                      ->where('idgrupo', $idgrupo)
                                      ->where('fecha', $fecha)
                                      ->where('tipo_registro', 'SALIDA');
                          })
                          ->get();
        
        $data['estudiantes'] = $query->getResultArray();
        $data['idgrupo'] = $idgrupo;
        $data['fecha'] = $fecha;
        
        return view('admin/asistencias/registrar_salida', $data);
    }
    
    /**
     * Guardar salidas
     */
    public function guardarSalida()
    {
        $idgrupo = $this->request->getPost('idgrupo');
        $fecha = $this->request->getPost('fecha');
        $estudiantes = $this->request->getPost('estudiantes');
        $observaciones = $this->request->getPost('observaciones');
        
        $calendarizacion = $this->calendarizacionModel->obtenerActiva();
        $horaSalida = date('H:i:s');
        
        // Determinar tipo de salida
        $tipoSalida = ($horaSalida >= $calendarizacion['horafin']) ? 'NORMAL' : 'ANTICIPADA';
        
        $this->db->transStart();
        
        foreach ($estudiantes as $idestudiante) {
            $obs = $observaciones[$idestudiante] ?? null;
            
            // Si es salida anticipada, la observación es obligatoria
            if ($tipoSalida === 'ANTICIPADA' && empty($obs)) {
                continue; // Saltar si no tiene justificación
            }
            
            $salidaData = [
                'idestudiante'    => $idestudiante,
                'idgrupo'         => $idgrupo,
                'fecha'           => $fecha,
                'hora_salida'     => $horaSalida,
                'tipo_salida'     => $tipoSalida,
                'tipo_registro'   => 'SALIDA',
                'estado'          => 'PRESENTE',
                'metodo_registro' => 'MANUAL',
                'observaciones'   => $obs,
                'registrado_por'  => session()->get('id')
            ];
            
            $this->db->table('asistencias')->insert($salidaData);
        }
        
        $this->db->transComplete();
        
        if ($this->db->transStatus() === false) {
            return redirect()->back()->with('error', 'Error al registrar salidas');
        }
        
        return redirect()->to('/admin/asistencias')->with('success', 'Salidas registradas');
    }
    
    /**
     * Calcular hora tolerada para tardanzas
     */
    private function calcularHoraTolerada($horaInicio, $toleranciaMinutos)
    {
        $hora = new \DateTime($horaInicio);
        $hora->modify("+{$toleranciaMinutos} minutes");
        return $hora->format('H:i:s');
    }
    
    /**
     * Reporte de asistencias
     */
    public function reporte()
    {
        $idgrupo = $this->request->getGet('idgrupo');
        $fechaInicio = $this->request->getGet('fecha_inicio') ?? date('Y-m-01');
        $fechaFin = $this->request->getGet('fecha_fin') ?? date('Y-m-d');
        
        if ($idgrupo) {
            // Usar vista pre-creada
            $query = $this->db->table('vista_reporte_completo')
                              ->where('idgrupo', $idgrupo)
                              ->where('fecha >=', $fechaInicio)
                              ->where('fecha <=', $fechaFin)
                              ->orderBy('fecha, apellidos')
                              ->get();
            
            $data['asistencias'] = $query->getResultArray();
            
            // Calcular estadísticas
            $data['estadisticas'] = $this->calcularEstadisticas($idgrupo, $fechaInicio, $fechaFin);
        }
        
        $data['grupos'] = $this->db->table('grupos')
                                   ->where('activo', 1)
                                   ->get()
                                   ->getResultArray();
        
        $data['idgrupo'] = $idgrupo;
        $data['fecha_inicio'] = $fechaInicio;
        $data['fecha_fin'] = $fechaFin;
        
        return view('admin/asistencias/reporte', $data);
    }
    
    /**
     * Calcular estadísticas de asistencia
     */
    private function calcularEstadisticas($idgrupo, $fechaInicio, $fechaFin)
    {
        $estadisticas = [];
        
        // Total de asistencias
        $estadisticas['presentes'] = $this->db->table('asistencias')
                                              ->where('idgrupo', $idgrupo)
                                              ->where('fecha >=', $fechaInicio)
                                              ->where('fecha <=', $fechaFin)
                                              ->where('tipo_registro', 'ENTRADA')
                                              ->where('estado', 'PRESENTE')
                                              ->countAllResults();
        
        $estadisticas['tardanzas'] = $this->db->table('asistencias')
                                              ->where('idgrupo', $idgrupo)
                                              ->where('fecha >=', $fechaInicio)
                                              ->where('fecha <=', $fechaFin)
                                              ->where('tipo_registro', 'ENTRADA')
                                              ->where('estado', 'TARDANZA')
                                              ->countAllResults();
        
        $estadisticas['ausentes'] = $this->db->table('asistencias')
                                             ->where('idgrupo', $idgrupo)
                                             ->where('fecha >=', $fechaInicio)
                                             ->where('fecha <=', $fechaFin)
                                             ->where('tipo_registro', 'ENTRADA')
                                             ->where('estado', 'AUSENTE')
                                             ->countAllResults();
        
        $estadisticas['justificados'] = $this->db->table('asistencias')
                                                 ->where('idgrupo', $idgrupo)
                                                 ->where('fecha >=', $fechaInicio)
                                                 ->where('fecha <=', $fechaFin)
                                                 ->where('tipo_registro', 'ENTRADA')
                                                 ->where('estado', 'JUSTIFICADO')
                                                 ->countAllResults();
        
        $estadisticas['salidas_anticipadas'] = $this->db->table('asistencias')
                                                        ->where('idgrupo', $idgrupo)
                                                        ->where('fecha >=', $fechaInicio)
                                                        ->where('fecha <=', $fechaFin)
                                                        ->where('tipo_registro', 'SALIDA')
                                                        ->where('tipo_salida', 'ANTICIPADA')
                                                        ->countAllResults();
        
        $total = $estadisticas['presentes'] + $estadisticas['tardanzas'] + 
                 $estadisticas['ausentes'] + $estadisticas['justificados'];
        
        $estadisticas['total'] = $total;
        $estadisticas['porcentaje_asistencia'] = $total > 0 
            ? round(($estadisticas['presentes'] + $estadisticas['tardanzas']) / $total * 100, 2)
            : 0;
        
        return $estadisticas;
    }
}
```

---

## 📊 Vistas (Views)

### **Vista: Registrar Asistencias**

```php
<div class="card">
    <div class="card-header">
        <h3>Registrar Asistencias - Grupo <?= $grupo['nombre'] ?></h3>
        <p>Fecha: <?= date('d/m/Y', strtotime($fecha)) ?></p>
    </div>
    
    <div class="card-body">
        <form action="<?= base_url('admin/asistencias/guardar') ?>" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="idgrupo" value="<?= $idgrupo ?>">
            <input type="hidden" name="fecha" value="<?= $fecha ?>">
            
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>DNI</th>
                        <th>Estudiante</th>
                        <th>Estado</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($estudiantes as $est): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= $est['dni'] ?></td>
                        <td><?= $est['apellidos'] . ', ' . $est['nombres'] ?></td>
                        <td>
                            <input type="hidden" name="estudiantes[]" value="<?= $est['idestudiante'] ?>">
                            
                            <select name="estados[<?= $est['idestudiante'] ?>]" class="form-select">
                                <option value="PRESENTE" <?= ($est['estado'] == 'PRESENTE') ? 'selected' : '' ?>>
                                    Presente
                                </option>
                                <option value="TARDANZA" <?= ($est['estado'] == 'TARDANZA') ? 'selected' : '' ?>>
                                    Tardanza
                                </option>
                                <option value="AUSENTE" <?= ($est['estado'] == 'AUSENTE' || !$est['estado']) ? 'selected' : '' ?>>
                                    Ausente
                                </option>
                                <option value="JUSTIFICADO" <?= ($est['estado'] == 'JUSTIFICADO') ? 'selected' : '' ?>>
                                    Justificado
                                </option>
                            </select>
                        </td>
                        <td>
                            <input type="text" 
                                   name="observaciones[<?= $est['idestudiante'] ?>]" 
                                   class="form-control" 
                                   value="<?= $est['observaciones'] ?? '' ?>"
                                   placeholder="Opcional">
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Guardar Asistencias
            </button>
        </form>
    </div>
</div>
```

---

## 🎯 Reglas de Negocio

1. **Entrada y salida son registros separados** (dos filas por estudiante por día)
2. **Tardanza automática**: Si llega después de hora_inicio + tolerancia
3. **Salida anticipada**: Requiere observaciones obligatorias
4. **No duplicar**: Único registro por tipo (ENTRADA/SALIDA) por día
5. **Fecha laborable**: Solo se registran asistencias en días laborables
6. **Dentro de calendarización**: Fecha debe estar en rango activo

---

## 📈 Reportes Disponibles

- Control diario por grupo
- Historial de asistencia por estudiante
- Estadísticas mensuales
- Salidas anticipadas
- Tardanzas frecuentes
- Porcentaje de asistencia

---

**Siguiente**: [11_GESTION_MATRICULAS.md](11_GESTION_MATRICULAS.md) - Sistema de matrículas
