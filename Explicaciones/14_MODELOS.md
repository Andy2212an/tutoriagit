# Modelos (Models) - Capa de Datos

## 📖 ¿Qué son los Modelos?

Los **Modelos** son la capa de datos del patrón MVC. Se encargan de:
- Interactuar con la base de datos
- Validar datos antes de guardar
- Definir relaciones entre tablas
- Encapsular lógica de negocio relacionada con datos

## 📁 Ubicación

`app/Models/`

## 🗂️ Modelos del Sistema

### 1. **UsuarioModel.php**

```php
<?php
namespace App\Models;
use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table            = 'usuarios';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    
    protected $allowedFields = [
        'apellidos',
        'nombres',
        'nomusuario',
        'claveacceso',
        'nivelacceso',
        'avatar'
    ];
    
    protected $useTimestamps = true;
    protected $createdField  = 'create_at';
    protected $updatedField  = 'update_at';
    
    // Validación de datos
    protected $validationRules = [
        'apellidos'   => 'required|min_length[2]|max_length[100]',
        'nombres'     => 'required|min_length[2]|max_length[100]',
        'nomusuario'  => 'required|min_length[4]|max_length[100]|is_unique[usuarios.nomusuario]',
        'claveacceso' => 'required|min_length[6]',
        'nivelacceso' => 'required|in_list[ADMIN,DOCENTE,ESTUDIANTE]'
    ];
    
    protected $validationMessages = [
        'nomusuario' => [
            'is_unique' => 'Este nombre de usuario ya está en uso'
        ]
    ];
    
    // Callback: Hash de contraseña antes de insertar
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];
    
    protected function hashPassword(array $data)
    {
        if (isset($data['data']['claveacceso'])) {
            $data['data']['claveacceso'] = password_hash(
                $data['data']['claveacceso'],
                PASSWORD_BCRYPT
            );
        }
        return $data;
    }
    
    /**
     * Verificar credenciales de login
     */
    public function verificarCredenciales($nomusuario, $claveacceso)
    {
        $usuario = $this->where('nomusuario', $nomusuario)->first();
        
        if ($usuario && password_verify($claveacceso, $usuario['claveacceso'])) {
            return $usuario;
        }
        
        return false;
    }
    
    /**
     * Obtener usuarios por nivel de acceso
     */
    public function obtenerPorNivel($nivelacceso)
    {
        return $this->where('nivelacceso', $nivelacceso)->findAll();
    }
}
```

**Características principales:**
- Hash automático de contraseñas con callback `beforeInsert` y `beforeUpdate`
- Validación de datos con reglas integradas
- Timestamps automáticos
- Método personalizado para verificar credenciales
- Método para filtrar por nivel de acceso

---

### 2. **GrupoModel.php**

```php
<?php
namespace App\Models;
use CodeIgniter\Model;

class GrupoModel extends Model
{
    protected $table            = 'grupos';
    protected $primaryKey       = 'idgrupo';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    protected $allowedFields = [
        'alectivo',
        'nivel',
        'grado',
        'seccion',
        'capacidad',
        'idcalendarizacion',
        'idusuario_tutor',
        'activo'
    ];
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    protected $validationRules = [
        'alectivo' => 'required',
        'nivel'    => 'required|in_list[PRIMARIA,SECUNDARIA]',
        'grado'    => 'required',
        'capacidad'=> 'integer|greater_than[0]'
    ];
    
    /**
     * Obtener grupos activos
     */
    public function obtenerActivos()
    {
        return $this->where('activo', 1)->findAll();
    }
    
    /**
     * Obtener grupos con información del tutor
     */
    public function obtenerConTutor()
    {
        return $this->select('grupos.*, usuarios.nombres, usuarios.apellidos')
                    ->join('usuarios', 'usuarios.id = grupos.idusuario_tutor', 'left')
                    ->where('grupos.activo', 1)
                    ->findAll();
    }
    
    /**
     * Obtener grupos por nivel
     */
    public function obtenerPorNivel($nivel)
    {
        return $this->where('nivel', $nivel)
                    ->where('activo', 1)
                    ->orderBy('grado', 'ASC')
                    ->orderBy('seccion', 'ASC')
                    ->findAll();
    }
    
    /**
     * Obtener estudiantes de un grupo
     */
    public function obtenerEstudiantes($idgrupo)
    {
        $db = \Config\Database::connect();
        return $db->table('matriculas m')
                  ->select('e.idestudiante, e.dni, u.nombres, u.apellidos, e.codigo_qr')
                  ->join('estudiantes e', 'e.idestudiante = m.idestudiante')
                  ->join('usuarios u', 'u.id = e.idusuario')
                  ->where('m.idgrupo', $idgrupo)
                  ->where('m.estado', 'ACTIVO')
                  ->get()
                  ->getResultArray();
    }
    
    /**
     * Contar estudiantes matriculados en un grupo
     */
    public function contarEstudiantes($idgrupo)
    {
        $db = \Config\Database::connect();
        return $db->table('matriculas')
                  ->where('idgrupo', $idgrupo)
                  ->where('estado', 'ACTIVO')
                  ->countAllResults();
    }
    
    /**
     * Verificar si hay cupo disponible
     */
    public function tieneCupo($idgrupo)
    {
        $grupo = $this->find($idgrupo);
        if (!$grupo) return false;
        
        $matriculados = $this->contarEstudiantes($idgrupo);
        return $matriculados < $grupo['capacidad'];
    }
}
```

**Características principales:**
- Métodos para obtener grupos con relaciones (tutor)
- Método para obtener estudiantes de un grupo
- Verificación de cupo disponible
- Filtrado por nivel educativo
- Uso de Query Builder para joins complejos

---

### 3. **CalendarizacionModel.php**

```php
<?php
namespace App\Models;
use CodeIgniter\Model;

class CalendarizacionModel extends Model
{
    protected $table            = 'calendarizaciones';
    protected $primaryKey       = 'idcalendarizacion';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    protected $allowedFields = [
        'nombre',
        'fechainicio',
        'fechafin',
        'horainicio',
        'horafin',
        'tolerancia_minutos',
        'activo'
    ];
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    protected $validationRules = [
        'nombre'      => 'required|max_length[100]',
        'fechainicio' => 'required|valid_date',
        'fechafin'    => 'required|valid_date',
        'horainicio'  => 'required',
        'horafin'     => 'required'
    ];
    
    /**
     * Obtener calendarización activa
     */
    public function obtenerActiva()
    {
        return $this->where('activo', 1)->first();
    }
    
    /**
     * Verificar si una fecha está dentro de la calendarización
     */
    public function estaEnRango($idcalendarizacion, $fecha)
    {
        $cal = $this->find($idcalendarizacion);
        if (!$cal) return false;
        
        return ($fecha >= $cal['fechainicio'] && $fecha <= $cal['fechafin']);
    }
    
    /**
     * Obtener grupos de una calendarización
     */
    public function obtenerGrupos($idcalendarizacion)
    {
        $db = \Config\Database::connect();
        return $db->table('grupos')
                  ->where('idcalendarizacion', $idcalendarizacion)
                  ->where('activo', 1)
                  ->get()
                  ->getResultArray();
    }
    
    /**
     * Calcular días transcurridos
     */
    public function diasTranscurridos($idcalendarizacion)
    {
        $cal = $this->find($idcalendarizacion);
        if (!$cal) return 0;
        
        $inicio = new \DateTime($cal['fechainicio']);
        $hoy = new \DateTime();
        
        if ($hoy < $inicio) return 0;
        
        $diferencia = $inicio->diff($hoy);
        return $diferencia->days;
    }
    
    /**
     * Calcular días restantes
     */
    public function diasRestantes($idcalendarizacion)
    {
        $cal = $this->find($idcalendarizacion);
        if (!$cal) return 0;
        
        $fin = new \DateTime($cal['fechafin']);
        $hoy = new \DateTime();
        
        if ($hoy > $fin) return 0;
        
        $diferencia = $hoy->diff($fin);
        return $diferencia->days;
    }
}
```

**Características principales:**
- Validación de fechas
- Métodos para verificar rangos de fechas
- Cálculo de días transcurridos y restantes
- Obtención de grupos asociados
- Manejo de calendarización activa

---

### 4. **CarruselModel.php**

```php
<?php
namespace App\Models;
use CodeIgniter\Model;

class CarruselModel extends Model
{
    protected $table            = 'carrusel';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    protected $allowedFields = [
        'tipo_rol',
        'titulo',
        'descripcion',
        'imagen',
        'activo',
        'orden'
    ];
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    protected $validationRules = [
        'tipo_rol'    => 'required|in_list[ESTUDIANTE,DOCENTE,ADMIN]',
        'titulo'      => 'required|max_length[100]',
        'imagen'      => 'required'
    ];
    
    /**
     * Obtener imágenes activas por rol
     */
    public function obtenerPorRol($tipo_rol)
    {
        return $this->where('tipo_rol', $tipo_rol)
                    ->where('activo', 1)
                    ->orderBy('orden', 'ASC')
                    ->findAll();
    }
    
    /**
     * Obtener todas activas ordenadas
     */
    public function obtenerActivas()
    {
        return $this->where('activo', 1)
                    ->orderBy('orden', 'ASC')
                    ->findAll();
    }
    
    /**
     * Cambiar estado activo
     */
    public function cambiarEstado($id, $activo)
    {
        return $this->update($id, ['activo' => $activo]);
    }
    
    /**
     * Reordenar elementos
     */
    public function reordenar($ordenamiento)
    {
        $db = \Config\Database::connect();
        $db->transStart();
        
        foreach ($ordenamiento as $id => $orden) {
            $this->update($id, ['orden' => $orden]);
        }
        
        $db->transComplete();
        return $db->transStatus();
    }
}
```

**Características principales:**
- Filtrado por rol de usuario
- Ordenamiento personalizado
- Activación/desactivación de elementos
- Transacciones para reordenamiento
- Validación de tipo de rol

---

### 5. **DiaNoLaborableModel.php**

```php
<?php
namespace App\Models;
use CodeIgniter\Model;

class DiaNoLaborableModel extends Model
{
    protected $table            = 'dias_no_laborables';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    protected $allowedFields = [
        'fecha',
        'motivo',
        'tipo',
        'activo'
    ];
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    protected $validationRules = [
        'fecha'  => 'required|valid_date',
        'motivo' => 'required|max_length[255]',
        'tipo'   => 'required|in_list[FERIADO,VACACIONES,FESTIVO]'
    ];
    
    /**
     * Verificar si una fecha es laborable
     */
    public function esLaborable($fecha)
    {
        $resultado = $this->where('fecha', $fecha)
                          ->where('activo', 1)
                          ->first();
        
        return !$resultado; // Si no existe, es laborable
    }
    
    /**
     * Obtener días no laborables de un mes
     */
    public function obtenerDelMes($año, $mes)
    {
        return $this->like('fecha', $año . '-' . str_pad($mes, 2, '0', STR_PAD_LEFT))
                    ->where('activo', 1)
                    ->findAll();
    }
    
    /**
     * Obtener días no laborables de un rango
     */
    public function obtenerDelRango($fechaInicio, $fechaFin)
    {
        return $this->where('fecha >=', $fechaInicio)
                    ->where('fecha <=', $fechaFin)
                    ->where('activo', 1)
                    ->orderBy('fecha', 'ASC')
                    ->findAll();
    }
    
    /**
     * Contar días laborables entre dos fechas
     */
    public function contarDiasLaborables($fechaInicio, $fechaFin)
    {
        $inicio = new \DateTime($fechaInicio);
        $fin = new \DateTime($fechaFin);
        $diasNoLaborables = $this->obtenerDelRango($fechaInicio, $fechaFin);
        
        $totalDias = $inicio->diff($fin)->days + 1;
        $diasNoLaborablesCount = count($diasNoLaborables);
        
        return $totalDias - $diasNoLaborablesCount;
    }
}
```

**Características principales:**
- Validación de fechas no laborables
- Consulta por mes o rango de fechas
- Cálculo de días laborables
- Tipos de días no laborables (feriados, vacaciones, festivos)

---

## 🛠️ Métodos Comunes de CodeIgniter 4

### **Consultas Básicas**

```php
// Obtener todos los registros
$model->findAll();

// Obtener por ID
$model->find($id);

// Obtener primer resultado
$model->first();

// Insertar
$model->insert($data);

// Actualizar
$model->update($id, $data);

// Eliminar
$model->delete($id);

// Contar registros
$model->countAll();
```

### **Query Builder**

```php
// WHERE
$model->where('campo', 'valor')->findAll();

// WHERE IN
$model->whereIn('campo', [1, 2, 3])->findAll();

// LIKE
$model->like('campo', 'valor')->findAll();

// ORDER BY
$model->orderBy('campo', 'ASC')->findAll();

// LIMIT
$model->limit(10)->findAll();

// JOIN
$model->join('tabla2', 'tabla1.id = tabla2.id_tabla1')->findAll();

// GROUP BY
$model->groupBy('campo')->findAll();
```

### **Validación**

```php
// Validar antes de insertar
if (!$model->validate($data)) {
    $errors = $model->errors();
}
```

### **Transacciones**

```php
$db = \Config\Database::connect();
$db->transStart();

$model1->insert($data1);
$model2->insert($data2);

$db->transComplete();

if ($db->transStatus() === false) {
    // Error en transacción
}
```

---

## 📊 Buenas Prácticas

1. **Usar validación en los modelos**
2. **Definir `$allowedFields` para evitar mass assignment**
3. **Usar callbacks para lógica automática** (beforeInsert, afterUpdate, etc.)
4. **Crear métodos personalizados** para lógica específica
5. **Usar transacciones** para operaciones múltiples
6. **Sanitizar datos** antes de guardar
7. **Usar Query Builder** en lugar de SQL crudo
8. **Documentar métodos personalizados**

---

**Siguiente**: [15_CONTROLADORES.md](15_CONTROLADORES.md) - Capa de lógica de negocio
