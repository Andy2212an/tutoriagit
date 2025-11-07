# Estructura de Directorios

## 📁 Estructura Completa del Proyecto

```
Tutoria/
│
├── 📂 app/                          # Código principal de la aplicación
│   ├── 📂 Config/                   # Archivos de configuración
│   │   ├── App.php                  # Configuración general
│   │   ├── Database.php             # Conexión a base de datos
│   │   ├── Routes.php               # Definición de rutas
│   │   ├── Filters.php              # Filtros de seguridad
│   │   ├── Autoload.php             # Autoloading de clases
│   │   └── ... (otros configs)
│   │
│   ├── 📂 Controllers/              # Controladores MVC
│   │   ├── 📂 Admin/                # Controladores administrativos
│   │   │   ├── AsistenciasController.php
│   │   │   ├── DiasNoLaborablesController.php
│   │   │   ├── DocentesController.php
│   │   │   ├── EstudiantesController.php
│   │   │   ├── ImportarController.php
│   │   │   ├── MatriculasController.php
│   │   │   ├── PersonasController.php
│   │   │   └── ReportesController.php
│   │   │
│   │   ├── 📂 Docente/              # Controladores de docente
│   │   │   └── (funcionalidades docente)
│   │   │
│   │   ├── 📂 Estudiante/           # Controladores de estudiante
│   │   │   └── (funcionalidades estudiante)
│   │   │
│   │   ├── AdminController.php      # Dashboard admin
│   │   ├── BaseController.php       # Controlador base
│   │   ├── CalendarizacionController.php
│   │   ├── CarruselController.php
│   │   ├── DocenteController.php    # Dashboard docente
│   │   ├── EstudianteController.php # Dashboard estudiante
│   │   ├── GrupoController.php
│   │   ├── Home.php                 # Página inicio
│   │   ├── LoginController.php      # Autenticación
│   │   └── UsuariosController.php   # Gestión usuarios
│   │
│   ├── 📂 Models/                   # Modelos de datos
│   │   ├── CalendarizacionModel.php # Modelo de calendarización
│   │   ├── CarruselModel.php        # Modelo del carrusel
│   │   ├── DiaNoLaborableModel.php  # Modelo días no laborables
│   │   ├── GrupoModel.php           # Modelo de grupos
│   │   └── UsuarioModel.php         # Modelo de usuarios
│   │
│   ├── 📂 Views/                    # Vistas (HTML)
│   │   ├── 📂 admin/                # Vistas administrativas
│   │   │   ├── 📂 personas/         # CRUD personas
│   │   │   ├── 📂 estudiantes/      # Gestión estudiantes
│   │   │   ├── 📂 docentes/         # Gestión docentes
│   │   │   ├── 📂 grupos/           # Gestión grupos
│   │   │   ├── 📂 calendarizaciones/ # Gestión calendarización
│   │   │   ├── 📂 asistencias/      # Control asistencias
│   │   │   ├── 📂 matriculas/       # Gestión matrículas
│   │   │   ├── 📂 importar/         # Importación masiva
│   │   │   ├── 📂 reportes/         # Reportes
│   │   │   ├── 📂 dias_no_laborables/ # Días no laborables
│   │   │   ├── 📂 usuarios/         # Gestión usuarios
│   │   │   ├── 📂 carrusel/         # Gestión carrusel
│   │   │   ├── 📂 components/       # Componentes reutilizables
│   │   │   │   ├── header.php
│   │   │   │   ├── footer.php
│   │   │   │   └── sidebar.php
│   │   │   └── dashboard.php        # Dashboard principal
│   │   │
│   │   ├── 📂 docente/              # Vistas de docente
│   │   │   ├── dashboard.php
│   │   │   ├── calendarizaciones.php
│   │   │   └── asistencias.php
│   │   │
│   │   ├── 📂 estudiante/           # Vistas de estudiante
│   │   │   ├── dashboard.php
│   │   │   ├── mis_tutorias.php
│   │   │   └── mis_asistencias.php
│   │   │
│   │   ├── 📂 errors/               # Páginas de error
│   │   │   ├── html/
│   │   │   │   ├── error_404.php
│   │   │   │   └── error_500.php
│   │   │
│   │   └── login.php                # Página de login
│   │
│   ├── 📂 Database/                 # Base de datos
│   │   ├── 📂 Migrations/           # Migraciones (versiones BD)
│   │   ├── 📂 Seeds/                # Datos iniciales
│   │   └── tutoria.sql              # Esquema completo
│   │
│   ├── 📂 Filters/                  # Filtros HTTP
│   │   └── (autenticación, roles)
│   │
│   ├── 📂 Helpers/                  # Funciones auxiliares
│   │   └── (utilidades personalizadas)
│   │
│   ├── 📂 Language/                 # Idiomas/traducciones
│   │   └── en/ (español por defecto)
│   │
│   ├── 📂 Libraries/                # Librerías personalizadas
│   │
│   ├── 📂 ThirdParty/               # Código de terceros
│   │
│   ├── Common.php                   # Funciones comunes
│   └── index.html                   # Protección directorio
│
├── 📂 public/                       # Archivos públicos accesibles web
│   ├── 📂 assets/                   # Recursos estáticos
│   │   ├── 📂 css/                  # Estilos personalizados
│   │   │   ├── admin.css
│   │   │   ├── dashboard.css
│   │   │   ├── login.css
│   │   │   └── custom.css
│   │   │
│   │   ├── 📂 js/                   # JavaScript personalizado
│   │   │   ├── admin.js
│   │   │   ├── grupos.js
│   │   │   ├── calendarizaciones.js
│   │   │   ├── asistencias.js
│   │   │   └── common.js
│   │   │
│   │   ├── 📂 img/                  # Imágenes del sistema
│   │   │   ├── logo.png
│   │   │   ├── avatar-default.png
│   │   │   └── backgrounds/
│   │   │
│   │   └── 📂 uploads/              # Archivos subidos
│   │       ├── 📂 carrusel/         # Imágenes del carrusel
│   │       ├── 📂 perfiles/         # Fotos de perfil
│   │       └── 📂 documentos/       # Documentos varios
│   │
│   ├── 📂 vendors/                  # Librerías frontend
│   │   ├── 📂 bootstrap/            # Bootstrap 5
│   │   │   ├── css/
│   │   │   └── js/
│   │   │
│   │   ├── 📂 jquery/               # jQuery
│   │   │   └── jquery.min.js
│   │   │
│   │   ├── 📂 datatables/           # DataTables
│   │   │   ├── css/
│   │   │   └── js/
│   │   │
│   │   ├── 📂 select2/              # Select2
│   │   │   ├── css/
│   │   │   └── js/
│   │   │
│   │   ├── 📂 sweetalert2/          # SweetAlert2
│   │   │   ├── css/
│   │   │   └── js/
│   │   │
│   │   ├── 📂 fontawesome/          # Font Awesome (iconos)
│   │   │   ├── css/
│   │   │   └── webfonts/
│   │   │
│   │   └── 📂 adminlte/             # AdminLTE (si se usa)
│   │       ├── css/
│   │       └── js/
│   │
│   ├── .htaccess                    # Configuración Apache
│   ├── index.php                    # Punto de entrada
│   ├── robots.txt                   # SEO robots
│   └── favicon.ico                  # Icono del sitio
│
├── 📂 writable/                     # Archivos escribibles
│   ├── 📂 cache/                    # Caché del sistema
│   │   └── (archivos temporales)
│   │
│   ├── 📂 logs/                     # Logs del sistema
│   │   └── log-YYYY-MM-DD.log
│   │
│   ├── 📂 session/                  # Sesiones PHP
│   │   └── (archivos de sesión)
│   │
│   └── 📂 uploads/                  # Subidas temporales
│       └── (archivos temporales)
│
├── 📂 tests/                        # Pruebas automatizadas
│   ├── 📂 _support/
│   ├── 📂 unit/
│   └── 📂 feature/
│
├── 📂 vendor/                       # Dependencias de Composer
│   ├── codeigniter4/
│   ├── phpoffice/                   # PhpSpreadsheet
│   └── ... (otras librerías PHP)
│
├── 📂 docs/                         # Documentación adicional
│   └── (documentación generada)
│
├── 📂 Explicaciones/                # 📚 DOCUMENTACIÓN DEL PROYECTO
│   ├── 00_INDICE_GENERAL.md
│   ├── 01_VISION_GENERAL_PROYECTO.md
│   ├── 02_ARQUITECTURA_SISTEMA.md
│   └── ... (resto de documentación)
│
├── 📄 .env                          # Variables de entorno
├── 📄 .gitignore                    # Archivos ignorados por Git
├── 📄 composer.json                 # Dependencias PHP
├── 📄 composer.lock                 # Versiones bloqueadas
├── 📄 phpunit.xml.dist              # Configuración PHPUnit
├── 📄 spark                         # CLI de CodeIgniter
├── 📄 README.md                     # Descripción del proyecto
├── 📄 LICENSE                       # Licencia del proyecto
└── 📄 *.md                          # Documentos markdown varios
```

## 📝 Descripción Detallada de Carpetas Principales

### 🔹 `/app` - Aplicación Principal
Contiene todo el código de la aplicación siguiendo la estructura MVC de CodeIgniter 4.

### 🔹 `/app/Config` - Configuraciones
- **App.php**: URL base, timezone, encoding
- **Database.php**: Credenciales y configuración de BD
- **Routes.php**: Mapeo de URLs a controladores
- **Filters.php**: Middleware de autenticación y seguridad

### 🔹 `/app/Controllers` - Controladores
Gestiona la lógica de negocio y coordina modelos y vistas:
- **Admin/**: Todas las funcionalidades administrativas
- **Docente/**: Funcionalidades para docentes
- **Estudiante/**: Funcionalidades para estudiantes
- Controladores principales por módulo

### 🔹 `/app/Models` - Modelos
Interacción con la base de datos:
- Consultas SQL seguras
- Validación de datos
- Relaciones entre tablas
- Lógica de datos

### 🔹 `/app/Views` - Vistas
Templates HTML organizados por rol de usuario:
- **admin/**: Panel administrativo completo
- **docente/**: Interfaz del docente
- **estudiante/**: Interfaz del estudiante
- **components/**: Componentes reutilizables (header, footer, sidebar)

### 🔹 `/app/Database` - Base de Datos
- **Migrations/**: Control de versiones de la BD
- **Seeds/**: Datos iniciales (usuarios admin, datos de prueba)
- **tutoria.sql**: Esquema completo para instalación rápida

### 🔹 `/public` - Archivos Públicos
Única carpeta accesible desde el navegador:
- **assets/**: CSS, JS e imágenes propias
- **vendors/**: Librerías de terceros (Bootstrap, jQuery, etc.)
- **uploads/**: Archivos subidos por usuarios
- **index.php**: Bootstrap de la aplicación

### 🔹 `/writable` - Archivos Temporales
Carpeta con permisos de escritura para:
- **cache/**: Caché de vistas y datos
- **logs/**: Registro de errores y actividad
- **session/**: Almacenamiento de sesiones
- **uploads/**: Archivos temporales

### 🔹 `/vendor` - Dependencias
Paquetes instalados con Composer:
- CodeIgniter 4 Framework
- PhpSpreadsheet (Excel)
- PHPUnit (testing)
- Otras librerías PHP

### 🔹 `/tests` - Pruebas
Suite de testing:
- Unit tests
- Feature tests
- Integration tests

## 🎯 Archivos Importantes en la Raíz

### `.env`
Variables de entorno (configuración sensible):
```env
# Entorno
environment = development

# Base de datos
database.default.hostname = localhost
database.default.database = tutoria
database.default.username = root
database.default.password = 

# Aplicación
app.baseURL = 'http://localhost/Tutoria/'
```

### `composer.json`
Define dependencias PHP del proyecto:
- CodeIgniter 4
- PhpSpreadsheet
- PHPUnit

### `spark`
CLI de CodeIgniter para:
- Ejecutar migraciones
- Crear controladores/modelos
- Limpiar caché
- Ejecutar seeders

### `.gitignore`
Archivos excluidos de Git:
- `.env` (credenciales)
- `writable/*` (temporales)
- `vendor/*` (dependencias)
- Archivos de sistema

## 🔐 Permisos de Carpetas

### Carpetas con permisos de escritura (777 o 755):
```
writable/
writable/cache/
writable/logs/
writable/session/
writable/uploads/
public/assets/uploads/
```

### Carpetas de solo lectura:
```
app/
vendor/
tests/
```

## 🚀 Flujo de Archivos

### Petición Web:
```
1. public/index.php (entrada)
   ↓
2. app/Config/Routes.php (enrutamiento)
   ↓
3. app/Controllers/* (lógica)
   ↓
4. app/Models/* (datos)
   ↓
5. app/Views/* (presentación)
   ↓
6. Respuesta HTML al navegador
```

### Assets estáticos:
```
public/assets/css/custom.css
public/assets/js/admin.js
public/vendors/bootstrap/css/bootstrap.min.css
```

## 📦 Gestión de Dependencias

### PHP (Composer):
```bash
composer install        # Instalar dependencias
composer update         # Actualizar dependencias
composer require pkg    # Agregar nueva dependencia
```

### Frontend (Manual o NPM):
- Bootstrap, jQuery, DataTables descargados manualmente
- Ubicados en `public/vendors/`

---

**Siguiente**: [04_BASE_DATOS.md](04_BASE_DATOS.md) - Esquema de la base de datos
