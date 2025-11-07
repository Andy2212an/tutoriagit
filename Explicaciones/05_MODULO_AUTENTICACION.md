# Módulo de Autenticación

## 🔐 Visión General

El sistema de autenticación maneja el login, logout y control de sesiones de todos los usuarios del sistema (Administradores, Docentes y Estudiantes).

## 📁 Archivos Principales

### **Controlador**: `app/Controllers/LoginController.php`
### **Vista**: `app/Views/login.php`
### **Modelo**: `app/Models/UsuarioModel.php`

## 🔄 Flujo de Autenticación

```
┌─────────────────────┐
│ Usuario ingresa     │
│ usuario y contraseña│
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│ LoginController     │
│ ::authenticate()    │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│ Validar credenciales│
│ en UsuarioModel     │
└──────────┬──────────┘
           │
     ┌─────┴─────┐
     │           │
     ▼           ▼
┌─────────┐  ┌──────────┐
│ VÁLIDO  │  │ INVÁLIDO │
└────┬────┘  └─────┬────┘
     │             │
     ▼             ▼
┌─────────────┐ ┌──────────────┐
│ Crear sesión│ │ Mostrar error│
│ Redirigir   │ │ Volver login │
└─────────────┘ └──────────────┘
```

## 📝 Código del Controlador

### **LoginController.php**

```php
class LoginController extends BaseController
{
    public function index()
    {
        // Mostrar formulario de login
        return view('login');
    }

    public function authenticate()
    {
        $usuarioModel = new UsuarioModel();
        
        $nomusuario = $this->request->getPost('nomusuario');
        $claveacceso = $this->request->getPost('claveacceso');
        
        // Validar campos
        if (empty($nomusuario) || empty($claveacceso)) {
            return redirect()->back()->with('error', 'Complete todos los campos');
        }
        
        // Buscar usuario en la base de datos
        $usuario = $usuarioModel->where('nomusuario', $nomusuario)->first();
        
        if (!$usuario) {
            return redirect()->back()->with('error', 'Usuario no encontrado');
        }
        
        // Verificar contraseña
        if (!password_verify($claveacceso, $usuario['claveacceso'])) {
            return redirect()->back()->with('error', 'Contraseña incorrecta');
        }
        
        // Crear sesión
        $session = session();
        $session->set([
            'id'          => $usuario['id'],
            'nomusuario'  => $usuario['nomusuario'],
            'nombres'     => $usuario['nombres'],
            'apellidos'   => $usuario['apellidos'],
            'nivelacceso' => $usuario['nivelacceso'],
            'isLoggedIn'  => true
        ]);
        
        // Redirigir según el rol
        switch ($usuario['nivelacceso']) {
            case 'ADMIN':
                return redirect()->to('/admin');
            case 'DOCENTE':
                return redirect()->to('/docente');
            case 'ESTUDIANTE':
                return redirect()->to('/estudiante');
            default:
                return redirect()->to('/');
        }
    }
    
    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/login')->with('success', 'Sesión cerrada');
    }
}
```

## 🎨 Vista de Login

### **login.php**

```php
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Tutorías</title>
    <link rel="stylesheet" href="<?= base_url('vendors/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/login.css') ?>">
</head>
<body>
    <div class="login-container">
        <div class="card">
            <div class="card-header">
                <h3>Sistema de Tutorías</h3>
            </div>
            <div class="card-body">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>
                
                <form action="<?= base_url('login/authenticate') ?>" method="POST">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label>Usuario</label>
                        <input type="text" 
                               name="nomusuario" 
                               class="form-control" 
                               required 
                               autofocus>
                    </div>
                    
                    <div class="mb-3">
                        <label>Contraseña</label>
                        <input type="password" 
                               name="claveacceso" 
                               class="form-control" 
                               required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        Iniciar Sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
```

## 🔑 Modelo de Usuario

### **UsuarioModel.php**

```php
class UsuarioModel extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'apellidos',
        'nombres',
        'nomusuario',
        'claveacceso',
        'nivelacceso',
        'avatar'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'create_at';
    protected $updatedField = 'update_at';
    
    // Hash de contraseñas antes de insertar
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
    
    // Verificar credenciales
    public function verificarCredenciales($nomusuario, $claveacceso)
    {
        $usuario = $this->where('nomusuario', $nomusuario)->first();
        
        if ($usuario && password_verify($claveacceso, $usuario['claveacceso'])) {
            return $usuario;
        }
        
        return false;
    }
}
```

## 🛡️ Filtros de Seguridad

### **AuthFilter** - `app/Filters/AuthFilter.php`

```php
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Verificar si el usuario está autenticado
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Debe iniciar sesión');
        }
    }
    
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No hacer nada después
    }
}
```

### **RoleFilter** - `app/Filters/RoleFilter.php`

```php
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $nivelacceso = session()->get('nivelacceso');
        
        // Verificar si el usuario tiene el rol adecuado
        if ($arguments && !in_array($nivelacceso, $arguments)) {
            return redirect()->to('/')->with('error', 'No tiene permisos');
        }
    }
    
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No hacer nada después
    }
}
```

## ⚙️ Configuración de Filtros

### **Filters.php** - `app/Config/Filters.php`

```php
public $filters = [
    'auth' => ['before' => ['admin/*', 'docente/*', 'estudiante/*']],
];

public $aliases = [
    'auth' => \App\Filters\AuthFilter::class,
    'role' => \App\Filters\RoleFilter::class,
];
```

## 🔐 Configuración de Rutas Protegidas

### **Routes.php** - `app/Config/Routes.php`

```php
// Rutas públicas
$routes->get('/', 'Home::index');
$routes->get('/login', 'LoginController::index');
$routes->post('/login/authenticate', 'LoginController::authenticate');
$routes->get('/logout', 'LoginController::logout');

// Rutas protegidas - ADMIN
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'AdminController::index');
    $routes->get('estudiantes', 'Admin\EstudiantesController::index');
    // ... más rutas admin
});

// Rutas protegidas - DOCENTE
$routes->group('docente', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'DocenteController::index');
    // ... más rutas docente
});

// Rutas protegidas - ESTUDIANTE
$routes->group('estudiante', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'EstudianteController::index');
    // ... más rutas estudiante
});
```

## 🔒 Seguridad

### **Protección CSRF**
Activada por defecto en CodeIgniter 4:
```php
// En formularios
<?= csrf_field() ?>

// Genera automáticamente:
<input type="hidden" name="csrf_token_name" value="hash_generado">
```

### **Hashing de Contraseñas**
```php
// Al crear usuario
$password = password_hash('mi_contraseña', PASSWORD_BCRYPT);

// Al verificar
if (password_verify($password_ingresada, $password_hash_bd)) {
    // Contraseña correcta
}
```

### **Validación de Sesiones**
```php
// Verificar si está logueado
if (!session()->get('isLoggedIn')) {
    return redirect()->to('/login');
}

// Verificar rol
if (session()->get('nivelacceso') !== 'ADMIN') {
    return redirect()->to('/')->with('error', 'Sin permisos');
}
```

## 📊 Variables de Sesión

Al iniciar sesión, se guardan:
```php
$_SESSION = [
    'id'          => 1,                    // ID del usuario
    'nomusuario'  => 'admin22',            // Nombre de usuario
    'nombres'     => 'Admin',              // Nombres
    'apellidos'   => 'Sistema',            // Apellidos
    'nivelacceso' => 'ADMIN',              // Rol (ADMIN, DOCENTE, ESTUDIANTE)
    'isLoggedIn'  => true                  // Flag de autenticación
];
```

## 🔄 Ciclo de Vida de Sesión

1. **Usuario ingresa credenciales** → POST a `/login/authenticate`
2. **Sistema valida** → Busca en BD y verifica contraseña
3. **Crear sesión** → Guarda datos en `$_SESSION`
4. **Redirigir** → Envía al dashboard según rol
5. **Usuario navega** → Filtros verifican sesión en cada petición
6. **Logout** → Destruye sesión y redirige a login

## ⏰ Timeout de Sesión

### Configuración en `app/Config/App.php`:
```php
public $sessionExpiration = 7200; // 2 horas en segundos
public $sessionSavePath = WRITEPATH . 'session';
public $sessionMatchIP = false;
public $sessionTimeToUpdate = 300; // 5 minutos
public $sessionRegenerateDestroy = false;
```

## 🧪 Testing del Login

### Usuario de prueba:
- **Usuario**: `admin22`
- **Contraseña**: `password`
- **Rol**: `ADMIN`

### Casos de prueba:
1. ✅ Login exitoso con credenciales correctas
2. ❌ Login fallido con usuario inexistente
3. ❌ Login fallido con contraseña incorrecta
4. ✅ Redirección correcta según rol
5. ✅ Protección de rutas sin autenticación
6. ✅ Logout y destrucción de sesión

---

**Siguiente**: [06_MODULO_ADMINISTRADOR.md](06_MODULO_ADMINISTRADOR.md) - Panel administrativo
