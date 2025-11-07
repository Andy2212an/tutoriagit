# Preguntas Básicas - Conceptos Fundamentales

## 📋 Arquitectura y Estructura

### **Pregunta 1: ¿Qué patrón arquitectónico usa el proyecto?**

**Contexto**: `app/Controllers/`, `app/Models/`, `app/Views/`

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: El proyecto usa el patrón **MVC (Model-View-Controller)** implementado por CodeIgniter 4.

- **Model** (`app/Models/`): Gestiona datos y base de datos
- **View** (`app/Views/`): Presenta la interfaz al usuario
- **Controller** (`app/Controllers/`): Coordina la lógica de negocio

**Ejemplo del proyecto**:
```php
// Controller: app/Controllers/Admin/EstudiantesController.php
public function index() {
    $data['estudiantes'] = $this->estudianteModel->findAll(); // Model
    return view('admin/estudiantes/index', $data); // View
}
```
</details>

---

### **Pregunta 2: ¿Dónde se definen las rutas del sistema?**

**Contexto**: URLs como `/admin/estudiantes`, `/login`, etc.

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: En `app/Config/Routes.php`

**Ejemplo real del proyecto**:
```php
// Ruta para login
$routes->get('/login', 'LoginController::index');
$routes->post('/login/authenticate', 'LoginController::authenticate');

// Rutas de administración
$routes->get('admin/estudiantes', 'Admin\EstudiantesController::index');
$routes->get('admin/calendarizaciones', 'CalendarizacionController::index');
```

Las rutas mapean URLs a métodos de controladores.
</details>

---

### **Pregunta 3: ¿Cuál es el archivo de entrada del sistema?**

**Contexto**: Primer archivo que se ejecuta al acceder a la aplicación

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: `public/index.php`

Este archivo:
- Está en la carpeta `public/` (la única accesible desde el navegador)
- Inicializa el framework CodeIgniter 4
- Carga el autoloader de Composer
- Procesa la petición HTTP
- Invoca al controlador correspondiente

**Flujo**:
```
Navegador → public/index.php → Routes.php → Controller → Model → View → Respuesta
```
</details>

---

## 🔐 Autenticación

### **Pregunta 4: ¿Cómo se almacenan las contraseñas en la base de datos?**

**Contexto**: Tabla `usuarios`, campo `claveacceso`

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: Las contraseñas se almacenan **hasheadas con bcrypt**, NO en texto plano.

**En el código** (`app/Models/UsuarioModel.php`):
```php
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
```

**Al verificar** (`LoginController.php`):
```php
if (password_verify($claveacceso, $usuario['claveacceso'])) {
    // Contraseña correcta
}
```

**En BD**:
```
Contraseña ingresada: "password"
Almacenada en BD: "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKo..."
```
</details>

---

### **Pregunta 5: ¿Qué se guarda en la sesión al hacer login?**

**Contexto**: `LoginController::authenticate()`

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: Se guardan los siguientes datos del usuario:

```php
$session->set([
    'id'          => $usuario['id'],           // ID del usuario
    'nomusuario'  => $usuario['nomusuario'],   // Nombre de usuario
    'nombres'     => $usuario['nombres'],      // Nombres
    'apellidos'   => $usuario['apellidos'],    // Apellidos
    'nivelacceso' => $usuario['nivelacceso'],  // Rol: ADMIN/DOCENTE/ESTUDIANTE
    'isLoggedIn'  => true                      // Flag de autenticación
]);
```

**Uso posterior**:
```php
// Verificar si está logueado
if (!session()->get('isLoggedIn')) {
    return redirect()->to('/login');
}

// Obtener rol del usuario
$rol = session()->get('nivelacceso');
```
</details>

---

## 🗄️ Base de Datos

### **Pregunta 6: ¿Cuál es la clave primaria de la tabla `estudiantes`?**

**Contexto**: `app/Database/tutoria.sql`

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: La clave primaria es `idestudiante`

```sql
CREATE TABLE estudiantes (
    idestudiante INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    idusuario INT(11) UNSIGNED NOT NULL,
    dni VARCHAR(20) NOT NULL UNIQUE,
    -- ...
);
```

**En el modelo** (`app/Models/`):
```php
protected $table = 'estudiantes';
protected $primaryKey = 'idestudiante';
```
</details>

---

### **Pregunta 7: ¿Qué relación hay entre `usuarios` y `estudiantes`?**

**Contexto**: Tablas relacionadas

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: Relación **uno a uno**

- Un `usuario` puede tener un `estudiante`
- Un `estudiante` pertenece a un `usuario`

**En SQL**:
```sql
CREATE TABLE estudiantes (
    idestudiante INT PRIMARY KEY,
    idusuario INT NOT NULL,
    -- ...
    FOREIGN KEY (idusuario) REFERENCES usuarios(id) ON DELETE CASCADE
);
```

**Esto significa**:
- `estudiantes.idusuario` → `usuarios.id`
- Si se elimina el usuario, se elimina el estudiante (CASCADE)

**Consulta JOIN**:
```php
$query = $this->db->table('estudiantes e')
                  ->select('e.*, u.nombres, u.apellidos')
                  ->join('usuarios u', 'u.id = e.idusuario')
                  ->get();
```
</details>

---

## 📂 Estructura de Archivos

### **Pregunta 8: ¿Dónde se encuentran las vistas del panel de administración?**

**Contexto**: Archivos HTML/PHP de interfaz

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: En `app/Views/admin/`

**Estructura**:
```
app/Views/admin/
├── dashboard.php                # Dashboard principal
├── estudiantes/
│   ├── index.php               # Lista de estudiantes
│   ├── crear.php               # Formulario crear
│   └── editar.php              # Formulario editar
├── asistencias/
│   ├── index.php
│   └── registrar.php
├── matriculas/
│   ├── index.php
│   └── masiva.php
└── components/
    ├── header.php              # Encabezado
    ├── footer.php              # Pie de página
    └── sidebar.php             # Menú lateral
```
</details>

---

### **Pregunta 9: ¿Qué carpeta necesita permisos de escritura?**

**Contexto**: Almacenamiento de logs, caché, sesiones

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: La carpeta `writable/` y sus subcarpetas

```
writable/
├── cache/       # Caché del sistema (escritura)
├── logs/        # Logs de errores (escritura)
├── session/     # Sesiones PHP (escritura)
└── uploads/     # Archivos temporales (escritura)
```

**Permisos necesarios**:
```bash
# Linux/Mac
chmod -R 777 writable/

# Windows
icacls writable /grant Everyone:F /T
```

**También**:
```
public/assets/uploads/  # Para carrusel y archivos subidos
```
</details>

---

## ⚙️ Configuración

### **Pregunta 10: ¿Dónde se configuran las credenciales de la base de datos?**

**Contexto**: Conexión a MySQL

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: En el archivo `.env` (raíz del proyecto)

```env
database.default.hostname = localhost
database.default.database = tutoria
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.port = 3306
```

**Importante**:
- ✅ El archivo `.env` NO se versiona en Git (está en `.gitignore`)
- ✅ Contiene información sensible
- ✅ Debe configurarse en cada instalación

**Alternativa**: `app/Config/Database.php` (no recomendado para credenciales)
</details>

---

### **Pregunta 11: ¿Cuál es la URL base del proyecto por defecto?**

**Contexto**: Configuración de rutas y assets

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: Se define en `.env`:

```env
app.baseURL = 'http://localhost/Tutoria/'
```

**Uso en el código**:
```php
// En vistas
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
// Genera: http://localhost/Tutoria/assets/css/style.css

// En controladores
return redirect()->to(base_url('admin/estudiantes'));
```

**Con virtual host** (Laragon):
```env
app.baseURL = 'http://tutoria.test/'
```
</details>

---

## 🎨 Frontend

### **Pregunta 12: ¿Qué framework CSS utiliza el proyecto?**

**Contexto**: Estilos de la interfaz

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: **Bootstrap 5**

**Ubicación**: `public/vendors/bootstrap/`

**Uso en vistas**:
```html
<!-- En header -->
<link rel="stylesheet" href="<?= base_url('vendors/bootstrap/css/bootstrap.min.css') ?>">

<!-- Clases en HTML -->
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <button class="btn btn-primary">Guardar</button>
        </div>
    </div>
</div>
```

**Componentes usados**:
- Cards, Alerts, Modals
- Forms, Buttons
- Grid system (row/col)
- Navbar, Sidebar
</details>

---

### **Pregunta 13: ¿Qué librería se usa para tablas interactivas?**

**Contexto**: Tablas con búsqueda, paginación, ordenamiento

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: **DataTables**

**Ubicación**: `public/vendors/datatables/`

**Uso en vistas**:
```html
<table class="table table-striped" id="table-estudiantes">
    <thead>
        <tr>
            <th>DNI</th>
            <th>Nombres</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <!-- Datos -->
    </tbody>
</table>

<script>
$('#table-estudiantes').DataTable({
    language: {
        url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
    }
});
</script>
```

**Características**:
- ✅ Búsqueda en tiempo real
- ✅ Paginación automática
- ✅ Ordenamiento por columnas
- ✅ Exportación a Excel/PDF
</details>

---

## 🔄 Flujos Básicos

### **Pregunta 14: ¿Cuál es el flujo básico de una petición HTTP en el sistema?**

**Contexto**: Desde que el usuario hace clic hasta que ve la respuesta

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: 

```
1. Usuario hace clic → GET /admin/estudiantes
   ↓
2. public/index.php recibe la petición
   ↓
3. app/Config/Routes.php identifica la ruta
   ↓
4. Llama a Admin\EstudiantesController::index()
   ↓
5. Controlador verifica sesión/permisos
   ↓
6. Controlador consulta datos al modelo
   ↓
7. Modelo ejecuta consulta SQL
   ↓
8. Modelo retorna datos al controlador
   ↓
9. Controlador pasa datos a la vista
   ↓
10. Vista renderiza HTML
   ↓
11. HTML se envía al navegador
   ↓
12. Usuario ve la página
```

**Código resumido**:
```php
// Controlador
public function index() {
    $data['estudiantes'] = $this->estudianteModel->findAll(); // Modelo
    return view('admin/estudiantes/index', $data); // Vista
}
```
</details>

---

### **Pregunta 15: ¿Cómo se protegen las rutas de administración?**

**Contexto**: Solo usuarios ADMIN deben acceder

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: Mediante **Filtros de Autenticación**

**En Routes.php**:
```php
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'AdminController::index');
    $routes->get('estudiantes', 'Admin\EstudiantesController::index');
    // ... más rutas protegidas
});
```

**En el Filtro** (`app/Filters/AuthFilter.php`):
```php
public function before(RequestInterface $request, $arguments = null)
{
    // Verificar si está logueado
    if (!session()->get('isLoggedIn')) {
        return redirect()->to('/login')
                         ->with('error', 'Debe iniciar sesión');
    }
    
    // Verificar rol
    if (session()->get('nivelacceso') !== 'ADMIN') {
        return redirect()->to('/')
                         ->with('error', 'No tiene permisos');
    }
}
```

**Resultado**: Si no está autenticado o no es ADMIN → Redirige al login
</details>

---

**Total de Preguntas**: 15  
**Nivel**: ⭐ Básico  
**Siguiente**: [02_PREGUNTAS_BASE_DATOS.md](02_PREGUNTAS_BASE_DATOS.md)
