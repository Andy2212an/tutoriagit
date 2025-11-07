# Controladores (Controllers) - Lógica de Negocio

## 📖 ¿Qué son los Controladores?

Los **Controladores** son la capa de lógica de negocio del patrón MVC. Se encargan de:
- Recibir peticiones HTTP del usuario
- Procesar datos
- Interactuar con los modelos
- Pasar datos a las vistas
- Retornar respuestas al navegador

## 📁 Ubicación

`app/Controllers/`

## 🏗️ Estructura de Controladores

```
Controllers/
├── BaseController.php           # Controlador base
├── Home.php                     # Página de inicio
├── LoginController.php          # Autenticación
├── AdminController.php          # Dashboard admin
├── DocenteController.php        # Dashboard docente
├── EstudianteController.php     # Dashboard estudiante
├── UsuariosController.php       # Gestión usuarios
├── GrupoController.php          # Gestión grupos
├── CalendarizacionController.php # Gestión calendarización
├── CarruselController.php       # Gestión carrusel
│
├── Admin/                       # Controladores administrativos
│   ├── PersonasController.php
│   ├── EstudiantesController.php
│   ├── DocentesController.php
│   ├── GruposController.php
│   ├── CalendarizacionesController.php
│   ├── AsistenciasController.php
│   ├── MatriculasController.php
│   ├── ImportarController.php
│   ├── ReportesController.php
│   └── DiasNoLaborablesController.php
│
├── Docente/                     # Controladores de docente
│   └── ...
│
└── Estudiante/                  # Controladores de estudiante
    └── ...
```

## 📝 Estructura Básica de un Controlador

```php
<?php
namespace App\Controllers;

use App\Models\NombreModel;

class NombreController extends BaseController
{
    protected $nombreModel;
    
    public function __construct()
    {
        $this->nombreModel = new NombreModel();
        helper(['form', 'url']); // Cargar helpers necesarios
    }
    
    /**
     * Mostrar lista (GET /ruta)
     */
    public function index()
    {
        $data['registros'] = $this->nombreModel->findAll();
        return view('ruta/index', $data);
    }
    
    /**
     * Mostrar formulario crear (GET /ruta/crear)
     */
    public function crear()
    {
        return view('ruta/crear');
    }
    
    /**
     * Guardar nuevo registro (POST /ruta/guardar)
     */
    public function guardar()
    {
        $datos = $this->request->getPost();
        
        if (!$this->nombreModel->save($datos)) {
            return redirect()->back()->with('error', 'Error al guardar');
        }
        
        return redirect()->to('/ruta')->with('success', 'Guardado exitoso');
    }
    
    /**
     * Mostrar formulario editar (GET /ruta/editar/1)
     */
    public function editar($id)
    {
        $data['registro'] = $this->nombreModel->find($id);
        
        if (!$data['registro']) {
            return redirect()->to('/ruta')->with('error', 'No encontrado');
        }
        
        return view('ruta/editar', $data);
    }
    
    /**
     * Actualizar registro (POST /ruta/actualizar)
     */
    public function actualizar()
    {
        $id = $this->request->getPost('id');
        $datos = $this->request->getPost();
        
        if (!$this->nombreModel->update($id, $datos)) {
            return redirect()->back()->with('error', 'Error al actualizar');
        }
        
        return redirect()->to('/ruta')->with('success', 'Actualizado');
    }
    
    /**
     * Eliminar registro (GET /ruta/eliminar/1)
     */
    public function eliminar($id)
    {
        if (!$this->nombreModel->delete($id)) {
            return redirect()->back()->with('error', 'Error al eliminar');
        }
        
        return redirect()->to('/ruta')->with('success', 'Eliminado');
    }
}
```

## 📋 Controladores Principales del Sistema

### 1. **AdminController.php** - Dashboard del Administrador

```php
<?php
namespace App\Controllers;

class AdminController extends BaseController
{
    public function index()
    {
        // Verificar sesión y rol
        if (!session()->get('isLoggedIn') || session()->get('nivelacceso') !== 'ADMIN') {
            return redirect()->to('/login');
        }
        
        // Obtener estadísticas
        $db = \Config\Database::connect();
        
        $data['total_estudiantes'] = $db->table('estudiantes')
                                        ->where('activo', 1)
                                        ->countAllResults();
        
        $data['total_docentes'] = $db->table('docentes')
                                     ->where('activo', 1)
                                     ->countAllResults();
        
        $data['total_grupos'] = $db->table('grupos')
                                   ->where('activo', 1)
                                   ->countAllResults();
        
        $data['asistencias_hoy'] = $db->table('asistencias')
                                      ->where('fecha', date('Y-m-d'))
                                      ->countAllResults();
        
        return view('admin/dashboard', $data);
    }
}
```

---

### 2. **Admin/EstudiantesController.php** - Gestión de Estudiantes

```php
<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UsuarioModel;

class EstudiantesController extends BaseController
{
    protected $usuarioModel;
    protected $db;
    
    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
        $this->db = \Config\Database::connect();
    }
    
    /**
     * Listar estudiantes
     */
    public function index()
    {
        $query = $this->db->table('estudiantes e')
                          ->select('e.*, u.nombres, u.apellidos, u.nomusuario')
                          ->join('usuarios u', 'u.id = e.idusuario')
                          ->where('e.activo', 1)
                          ->get();
        
        $data['estudiantes'] = $query->getResultArray();
        
        return view('admin/estudiantes/index', $data);
    }
    
    /**
     * Crear estudiante
     */
    public function crear()
    {
        return view('admin/estudiantes/crear');
    }
    
    /**
     * Guardar estudiante
     */
    public function guardar()
    {
        // Iniciar transacción
        $this->db->transStart();
        
        // 1. Crear usuario
        $usuarioData = [
            'apellidos'   => $this->request->getPost('apellidos'),
            'nombres'     => $this->request->getPost('nombres'),
            'nomusuario'  => $this->request->getPost('dni'), // DNI como usuario
            'claveacceso' => $this->request->getPost('dni'), // DNI como clave inicial
            'nivelacceso' => 'ESTUDIANTE'
        ];
        
        $this->usuarioModel->insert($usuarioData);
        $idusuario = $this->usuarioModel->getInsertID();
        
        // 2. Crear estudiante
        $estudianteData = [
            'idusuario'         => $idusuario,
            'dni'               => $this->request->getPost('dni'),
            'fecha_nacimiento'  => $this->request->getPost('fecha_nacimiento'),
            'direccion'         => $this->request->getPost('direccion'),
            'telefono'          => $this->request->getPost('telefono'),
            'email'             => $this->request->getPost('email'),
            'nombre_apoderado'  => $this->request->getPost('nombre_apoderado'),
            'telefono_apoderado'=> $this->request->getPost('telefono_apoderado'),
            'codigo_qr'         => $this->request->getPost('dni'), // DNI como QR
            'activo'            => 1
        ];
        
        $this->db->table('estudiantes')->insert($estudianteData);
        
        // Completar transacción
        $this->db->transComplete();
        
        if ($this->db->transStatus() === false) {
            return redirect()->back()->with('error', 'Error al guardar estudiante');
        }
        
        return redirect()->to('/admin/estudiantes')->with('success', 'Estudiante creado');
    }
    
    /**
     * Editar estudiante
     */
    public function editar($id)
    {
        $query = $this->db->table('estudiantes e')
                          ->select('e.*, u.nombres, u.apellidos')
                          ->join('usuarios u', 'u.id = e.idusuario')
                          ->where('e.idestudiante', $id)
                          ->get();
        
        $data['estudiante'] = $query->getRowArray();
        
        if (!$data['estudiante']) {
            return redirect()->to('/admin/estudiantes')->with('error', 'Estudiante no encontrado');
        }
        
        return view('admin/estudiantes/editar', $data);
    }
    
    /**
     * Actualizar estudiante
     */
    public function actualizar()
    {
        $idestudiante = $this->request->getPost('idestudiante');
        
        // Obtener idusuario
        $estudiante = $this->db->table('estudiantes')
                               ->where('idestudiante', $idestudiante)
                               ->get()
                               ->getRowArray();
        
        // Actualizar usuario
        $usuarioData = [
            'apellidos' => $this->request->getPost('apellidos'),
            'nombres'   => $this->request->getPost('nombres')
        ];
        
        $this->usuarioModel->update($estudiante['idusuario'], $usuarioData);
        
        // Actualizar estudiante
        $estudianteData = [
            'direccion'          => $this->request->getPost('direccion'),
            'telefono'           => $this->request->getPost('telefono'),
            'email'              => $this->request->getPost('email'),
            'nombre_apoderado'   => $this->request->getPost('nombre_apoderado'),
            'telefono_apoderado' => $this->request->getPost('telefono_apoderado')
        ];
        
        $this->db->table('estudiantes')
                 ->where('idestudiante', $idestudiante)
                 ->update($estudianteData);
        
        return redirect()->to('/admin/estudiantes')->with('success', 'Estudiante actualizado');
    }
    
    /**
     * Eliminar (desactivar) estudiante
     */
    public function eliminar($id)
    {
        $this->db->table('estudiantes')
                 ->where('idestudiante', $id)
                 ->update(['activo' => 0]);
        
        return redirect()->to('/admin/estudiantes')->with('success', 'Estudiante desactivado');
    }
    
    /**
     * Ver grupos del estudiante
     */
    public function grupos($id)
    {
        $query = $this->db->table('matriculas m')
                          ->select('g.*, m.fecha_matricula, m.estado')
                          ->join('grupos g', 'g.idgrupo = m.idgrupo')
                          ->where('m.idestudiante', $id)
                          ->get();
        
        $data['grupos'] = $query->getResultArray();
        $data['idestudiante'] = $id;
        
        return view('admin/estudiantes/grupos', $data);
    }
}
```

**Características principales:**
- CRUD completo de estudiantes
- Uso de transacciones para operaciones múltiples
- Joins para obtener información relacionada
- Desactivación lógica (soft delete)
- Gestión de grupos asociados

---

### 3. **Admin/AsistenciasController.php** - Control de Asistencias

```php
<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class AsistenciasController extends BaseController
{
    protected $db;
    
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }
    
    /**
     * Mostrar control de asistencias
     */
    public function index()
    {
        // Obtener grupos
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
        
        // Obtener estudiantes del grupo
        $query = $this->db->table('matriculas m')
                          ->select('e.idestudiante, e.dni, u.nombres, u.apellidos, e.codigo_qr, 
                                   a.idasistencia, a.estado, a.hora_entrada')
                          ->join('estudiantes e', 'e.idestudiante = m.idestudiante')
                          ->join('usuarios u', 'u.id = e.idusuario')
                          ->join('asistencias a', "a.idestudiante = e.idestudiante 
                                                   AND a.idgrupo = m.idgrupo 
                                                   AND a.fecha = '$fecha' 
                                                   AND a.tipo_registro = 'ENTRADA'", 'left')
                          ->where('m.idgrupo', $idgrupo)
                          ->where('m.estado', 'ACTIVO')
                          ->orderBy('u.apellidos, u.nombres')
                          ->get();
        
        $data['estudiantes'] = $query->getResultArray();
        $data['idgrupo'] = $idgrupo;
        $data['fecha'] = $fecha;
        
        return view('admin/asistencias/registrar', $data);
    }
    
    /**
     * Guardar asistencias
     */
    public function guardar()
    {
        $idgrupo = $this->request->getPost('idgrupo');
        $fecha = $this->request->getPost('fecha');
        $estudiantes = $this->request->getPost('estudiantes'); // Array de estudiantes
        $estados = $this->request->getPost('estados'); // Array de estados
        $observaciones = $this->request->getPost('observaciones'); // Array de observaciones
        
        $this->db->transStart();
        
        foreach ($estudiantes as $idestudiante) {
            $estado = $estados[$idestudiante] ?? 'AUSENTE';
            $obs = $observaciones[$idestudiante] ?? null;
            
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
                'hora_entrada'    => date('H:i:s'),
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
        
        return redirect()->to('/admin/asistencias')->with('success', 'Asistencias guardadas');
    }
    
    /**
     * Reporte de asistencias por grupo
     */
    public function reporte($idgrupo)
    {
        $fechaInicio = $this->request->getGet('fecha_inicio') ?? date('Y-m-01');
        $fechaFin = $this->request->getGet('fecha_fin') ?? date('Y-m-d');
        
        // Obtener asistencias del rango
        $query = $this->db->table('asistencias a')
                          ->select('e.idestudiante, e.dni, u.nombres, u.apellidos,
                                   a.fecha, a.estado, a.hora_entrada, a.observaciones')
                          ->join('estudiantes e', 'e.idestudiante = a.idestudiante')
                          ->join('usuarios u', 'u.id = e.idusuario')
                          ->where('a.idgrupo', $idgrupo)
                          ->where('a.fecha >=', $fechaInicio)
                          ->where('a.fecha <=', $fechaFin)
                          ->where('a.tipo_registro', 'ENTRADA')
                          ->orderBy('a.fecha, u.apellidos')
                          ->get();
        
        $data['asistencias'] = $query->getResultArray();
        $data['idgrupo'] = $idgrupo;
        $data['fecha_inicio'] = $fechaInicio;
        $data['fecha_fin'] = $fechaFin;
        
        return view('admin/asistencias/reporte', $data);
    }
}
```

**Características principales:**
- Registro masivo de asistencias por grupo
- Actualización si ya existe registro (upsert)
- Generación de reportes por rangos de fechas
- Uso de transacciones
- Joins complejos para obtener datos relacionados

---

## 🔄 Métodos HTTP Comunes

### **GET** - Obtener/Mostrar
```php
public function index()     // Listar
public function crear()     // Mostrar formulario crear
public function editar($id) // Mostrar formulario editar
public function ver($id)    // Ver detalle
```

### **POST** - Crear/Guardar
```php
public function guardar()    // Guardar nuevo
public function actualizar() // Actualizar existente
```

### **DELETE** o GET - Eliminar
```php
public function eliminar($id) // Eliminar registro
```

---

## 📊 Respuestas del Controlador

### **Retornar Vista**
```php
return view('ruta/vista', $data);
```

### **Redireccionar**
```php
return redirect()->to('/ruta');
return redirect()->back();
```

### **Redireccionar con Mensaje**
```php
return redirect()->to('/ruta')->with('success', 'Mensaje exitoso');
return redirect()->back()->with('error', 'Mensaje de error');
```

### **JSON (API)**
```php
return $this->response->setJSON($data);
```

---

## 🛠️ Funciones Útiles

### **Obtener Datos del Request**
```php
$this->request->getPost('campo');        // POST
$this->request->getGet('campo');         // GET
$this->request->getVar('campo');         // GET o POST
$this->request->getJSON();               // JSON
$this->request->getFile('archivo');      // Archivo subido
```

### **Validación**
```php
$validation = \Config\Services::validation();
$validation->setRules([
    'campo' => 'required|min_length[3]'
]);

if (!$validation->withRequest($this->request)->run()) {
    $errors = $validation->getErrors();
}
```

### **Sesión**
```php
session()->get('clave');
session()->set('clave', 'valor');
session()->remove('clave');
session()->destroy();
```

---

## 📋 Buenas Prácticas

1. ✅ **Un método, una responsabilidad**
2. ✅ **Validar todos los datos de entrada**
3. ✅ **Usar transacciones** para operaciones múltiples
4. ✅ **Manejar errores** con try-catch
5. ✅ **Mensajes flash** para feedback al usuario
6. ✅ **Verificar permisos** antes de ejecutar acciones
7. ✅ **No mezclar lógica de vista** en controladores
8. ✅ **Documentar métodos** complejos

---

**Siguiente**: [16_VISTAS.md](16_VISTAS.md) - Capa de presentación
