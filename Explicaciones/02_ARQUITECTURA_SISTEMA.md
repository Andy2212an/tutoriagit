# Arquitectura del Sistema

## 🏛️ Patrón Arquitectónico: MVC (Model-View-Controller)

El sistema utiliza el patrón **MVC** proporcionado por CodeIgniter 4:

```
┌─────────────┐
│   Usuario   │
└──────┬──────┘
       │
       ▼
┌─────────────────────────────────────┐
│         NAVEGADOR WEB               │
└──────────────┬──────────────────────┘
               │ HTTP Request
               ▼
┌─────────────────────────────────────┐
│      ROUTES (Enrutamiento)          │
│   app/Config/Routes.php             │
└──────────────┬──────────────────────┘
               │
               ▼
┌─────────────────────────────────────┐
│      CONTROLLERS                    │
│   (Lógica de Negocio)               │
│   - AdminController                 │
│   - DocenteController               │
│   - EstudianteController            │
└──────┬──────────────────┬───────────┘
       │                  │
       ▼                  ▼
┌─────────────┐    ┌──────────────┐
│   MODELS    │    │    VIEWS     │
│ (Datos)     │    │  (Interfaz)  │
│             │    │              │
│ - Usuario   │    │ - admin/     │
│ - Grupo     │    │ - docente/   │
│ - Asistencia│    │ - estudiante/│
└──────┬──────┘    └──────────────┘
       │
       ▼
┌─────────────────┐
│   BASE DATOS    │
│     MySQL       │
└─────────────────┘
```

## 📦 Componentes del Sistema

### 1. **Modelo (Model)**
Gestiona los datos y la lógica de acceso a la base de datos.

**Ubicación**: `app/Models/`

**Modelos principales**:
- `UsuarioModel.php` - Gestión de usuarios y autenticación
- `GrupoModel.php` - Gestión de grupos de estudiantes
- `CalendarizacionModel.php` - Gestión de calendarizaciones
- `CarruselModel.php` - Gestión del carrusel de imágenes
- `DiaNoLaborableModel.php` - Gestión de días no laborables

**Funciones**:
- Consultas a base de datos (SELECT, INSERT, UPDATE, DELETE)
- Validación de datos
- Relaciones entre tablas
- Reglas de negocio relacionadas con datos

### 2. **Vista (View)**
Presenta la información al usuario (interfaz HTML).

**Ubicación**: `app/Views/`

**Estructura**:
```
Views/
├── admin/              # Vistas del administrador
│   ├── dashboard.php
│   ├── personas/
│   ├── grupos/
│   ├── calendarizaciones/
│   ├── asistencias/
│   └── reportes/
├── docente/            # Vistas del docente
│   ├── dashboard.php
│   └── asistencias/
├── estudiante/         # Vistas del estudiante
│   ├── dashboard.php
│   └── tutoria/
└── login.php           # Vista de login
```

**Funciones**:
- Renderizar HTML
- Incluir CSS y JavaScript
- Mostrar datos recibidos del controlador
- Formularios de entrada de datos

### 3. **Controlador (Controller)**
Gestiona las peticiones del usuario y coordina Modelo-Vista.

**Ubicación**: `app/Controllers/`

**Controladores principales**:

#### **LoginController.php**
- Autenticación de usuarios
- Validación de credenciales
- Creación y destrucción de sesiones

#### **AdminController.php**
- Dashboard del administrador
- Punto de entrada al panel administrativo
- Redirecciones según permisos

#### **Admin/** (Controladores administrativos)
- `PersonasController.php` - CRUD de personas
- `DocentesController.php` - Gestión de docentes
- `EstudiantesController.php` - Gestión de estudiantes
- `GrupoController.php` - Gestión de grupos
- `CalendarizacionController.php` - Gestión de calendarizaciones
- `AsistenciasController.php` - Control de asistencias
- `MatriculasController.php` - Gestión de matrículas
- `ImportarController.php` - Importación masiva
- `ReportesController.php` - Generación de reportes
- `DiasNoLaborablesController.php` - Gestión de días no laborables

#### **DocenteController.php**
- Dashboard del docente
- Acceso a funcionalidades de docente

#### **Docente/** (Controladores de docente)
- Gestión de asistencias propias
- Consulta de calendarizaciones

#### **EstudianteController.php**
- Dashboard del estudiante
- Consultas de información personal

#### **Estudiante/** (Controladores de estudiante)
- Consulta de tutorías
- Historial de asistencias

#### **Otros Controladores**
- `UsuariosController.php` - Gestión de usuarios del sistema
- `CarruselController.php` - Gestión del carrusel
- `Home.php` - Página de inicio

## 🔄 Flujo de una Petición HTTP

```
1. Usuario hace clic en "Ver Estudiantes"
   ↓
2. Navegador envía: GET /admin/estudiantes
   ↓
3. Router (Routes.php) identifica la ruta
   ↓
4. Llama a: Admin\EstudiantesController::index()
   ↓
5. Controlador:
   - Verifica sesión y permisos
   - Llama al modelo: $estudiantesModel->obtenerEstudiantes()
   ↓
6. Modelo:
   - Ejecuta consulta SQL
   - Retorna datos al controlador
   ↓
7. Controlador:
   - Procesa los datos
   - Pasa datos a la vista
   ↓
8. Vista:
   - Renderiza HTML con los datos
   - Incluye CSS/JS necesarios
   ↓
9. HTML se envía al navegador
   ↓
10. Usuario ve la lista de estudiantes
```

## 🛠️ Capa de Configuración

**Ubicación**: `app/Config/`

**Archivos importantes**:

### **Routes.php**
Define todas las rutas del sistema:
```php
$routes->get('/', 'Home::index');
$routes->get('/login', 'LoginController::index');
$routes->post('/login/authenticate', 'LoginController::authenticate');
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'AdminController::index');
    $routes->get('estudiantes', 'Admin\EstudiantesController::index');
    // ... más rutas
});
```

### **Database.php**
Configuración de conexión a base de datos:
```php
public array $default = [
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'tutoria',
    'DBDriver' => 'MySQLi',
    // ...
];
```

### **Filters.php**
Filtros de seguridad y autenticación

### **App.php**
Configuración general de la aplicación

## 🔐 Capa de Seguridad

### **Filtros (Filters)**
- **AuthFilter**: Verifica que el usuario esté autenticado
- **RoleFilter**: Verifica roles y permisos
- **CSRF Protection**: Protección contra ataques CSRF

### **Sesiones**
- Almacenadas en servidor
- Timeout por inactividad
- Datos encriptados

### **Validación de Datos**
- Validación en el controlador
- Validación en el modelo
- Sanitización de entradas
- Protección contra SQL Injection

## 📊 Capa de Base de Datos

### **Query Builder**
CodeIgniter 4 proporciona Query Builder para consultas seguras:

```php
// Ejemplo en un modelo
$query = $this->db->table('estudiantes')
                  ->where('estado', 'activo')
                  ->get();
```

### **Migraciones**
**Ubicación**: `app/Database/Migrations/`
- Control de versiones de la base de datos
- Creación/modificación de tablas
- Reproducible en diferentes entornos

### **Seeders**
**Ubicación**: `app/Database/Seeds/`
- Datos iniciales del sistema
- Usuarios de prueba
- Datos de ejemplo

## 🎨 Capa de Presentación

### **Assets Públicos**
**Ubicación**: `public/`

```
public/
├── assets/
│   ├── css/          # Estilos personalizados
│   ├── js/           # JavaScript personalizado
│   ├── img/          # Imágenes
│   └── uploads/      # Archivos subidos (carrusel, etc.)
├── vendors/          # Librerías externas
│   ├── bootstrap/
│   ├── jquery/
│   ├── datatables/
│   └── select2/
└── index.php         # Punto de entrada
```

### **Componentes Frontend**
- **Bootstrap 5**: Framework CSS
- **DataTables**: Tablas interactivas
- **Select2**: Selectores avanzados
- **SweetAlert2**: Alertas bonitas
- **jQuery**: Manipulación DOM y AJAX

## 🔌 Integraciones

### **PhpSpreadsheet**
- Lectura de archivos Excel
- Importación masiva de datos
- Generación de reportes Excel

### **Composer**
- Gestión de dependencias PHP
- Autoloading de clases
- Actualización de paquetes

## 📝 Convenciones de Código

### **Nombres de Archivos**
- Controladores: `NombreController.php` (PascalCase)
- Modelos: `NombreModel.php` (PascalCase)
- Vistas: `nombre.php` (lowercase con guiones)

### **Nombres de Métodos**
- Controladores: `metodoAccion()` (camelCase)
- Modelos: `obtenerDatos()` (camelCase)

### **Nombres de Variables**
- `$nombreVariable` (camelCase)
- `$datos_tabla` (snake_case en algunos casos)

## 🚀 Rendimiento y Optimización

### **Caché**
- Caché de vistas
- Caché de consultas
- **Ubicación**: `writable/cache/`

### **Logs**
- Registro de errores
- Registro de actividad
- **Ubicación**: `writable/logs/`

### **Autoloading**
- Carga automática de clases con PSR-4
- Optimización con Composer

---

**Siguiente**: [03_ESTRUCTURA_DIRECTORIOS.md](03_ESTRUCTURA_DIRECTORIOS.md) - Detalle de la estructura de directorios
