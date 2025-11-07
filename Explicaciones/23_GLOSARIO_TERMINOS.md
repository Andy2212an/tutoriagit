# Glosario de Términos

## 📚 Términos Generales del Sistema

### **Calendarización**
Período académico que define fechas de inicio y fin, horarios de clases, y tolerancia para tardanzas. Asocia grupos dentro de un año lectivo específico.

### **Grupo**
Conjunto de estudiantes organizados por nivel (PRIMARIA/SECUNDARIA), grado y sección. Un grupo tiene un tutor asignado y pertenece a una calendarización.

### **Matrícula**
Registro que asocia un estudiante con un grupo específico. Define el estado del estudiante (ACTIVO, RETIRADO, TRASLADADO).

### **Asistencia**
Registro de presencia de un estudiante en una fecha específica. Incluye hora de entrada/salida y estado (PRESENTE, TARDANZA, AUSENTE, JUSTIFICADO).

### **Tutor**
Docente asignado como responsable de un grupo de estudiantes.

### **Año Lectivo**
Período académico anual en el que se desarrollan las actividades educativas (ej: 2025).

### **Código QR**
Código de barras bidimensional único asignado a cada estudiante para registro rápido de asistencias.

---

## 🎓 Términos Educativos

### **Nivel**
Etapa educativa: PRIMARIA (grados 1-6) o SECUNDARIA (grados 1-5).

### **Grado**
Año de estudios dentro de un nivel educativo (1°, 2°, 3°, etc.).

### **Sección**
División de un grado cuando hay múltiples grupos del mismo año (A, B, C, etc.).

### **Cupo**
Capacidad máxima de estudiantes que puede tener un grupo.

### **Tardanza**
Llegada del estudiante después del horario establecido más la tolerancia permitida.

### **Salida Anticipada**
Salida del estudiante antes del horario de fin de clases establecido.

### **Día No Laborable**
Fecha en la que no se realizan actividades académicas (feriados, vacaciones, días festivos).

### **Tolerancia**
Tiempo adicional (en minutos) permitido después del horario de entrada sin considerar tardanza.

---

## 💻 Términos Técnicos

### **MVC (Model-View-Controller)**
Patrón arquitectónico que separa la aplicación en tres capas:
- **Model**: Gestión de datos y base de datos
- **View**: Presentación e interfaz de usuario
- **Controller**: Lógica de negocio y coordinación

### **CRUD**
Operaciones básicas de gestión de datos:
- **C**reate (Crear)
- **R**ead (Leer)
- **U**pdate (Actualizar)
- **D**elete (Eliminar)

### **ORM (Object-Relational Mapping)**
Técnica de programación que convierte datos entre sistemas incompatibles usando objetos. En CodeIgniter se usa con los Modelos.

### **Query Builder**
Constructor de consultas SQL que permite crear consultas de forma programática sin escribir SQL directamente.

### **Migration**
Archivo que define cambios en la estructura de la base de datos, permitiendo versionar el esquema.

### **Seeder**
Archivo que inserta datos iniciales o de prueba en la base de datos.

### **Helper**
Archivo con funciones auxiliares reutilizables en toda la aplicación.

### **Filter**
Middleware que se ejecuta antes o después de las peticiones HTTP para validar, autenticar o modificar datos.

### **Session**
Almacenamiento temporal de datos del usuario durante su navegación en el sistema.

### **Flash Data**
Datos de sesión que solo están disponibles en la siguiente petición (útil para mensajes).

### **Validation**
Proceso de verificar que los datos ingresados cumplan con reglas específicas.

### **Hash**
Función criptográfica que convierte texto (contraseñas) en una cadena única irreversible.

### **CSRF (Cross-Site Request Forgery)**
Tipo de ataque web. El sistema incluye protección CSRF mediante tokens.

### **SQL Injection**
Ataque mediante inserción de código SQL malicioso. Prevenido con Query Builder.

---

## 🗄️ Términos de Base de Datos

### **Primary Key (PK)**
Clave primaria, identificador único de cada registro en una tabla.

### **Foreign Key (FK)**
Clave foránea, campo que referencia la clave primaria de otra tabla.

### **UNIQUE**
Restricción que asegura que un campo no tenga valores duplicados.

### **INDEX**
Estructura que mejora la velocidad de búsqueda en una tabla.

### **JOIN**
Operación que combina registros de dos o más tablas basándose en una relación.

### **View**
Vista de base de datos, consulta SQL guardada que se comporta como una tabla virtual.

### **Transaction**
Conjunto de operaciones que se ejecutan como una unidad (todas o ninguna).

### **CASCADE**
Acción que se propaga automáticamente (ej: eliminar usuario elimina sus estudiantes).

### **Soft Delete**
Eliminación lógica marcando registro como inactivo sin borrarlo físicamente.

### **Timestamp**
Marca de tiempo que registra cuándo se creó o actualizó un registro.

---

## 🌐 Términos Web

### **HTTP Request**
Petición del navegador al servidor (GET, POST, PUT, DELETE).

### **HTTP Response**
Respuesta del servidor al navegador (HTML, JSON, XML).

### **GET**
Método HTTP para obtener datos (usado para consultas).

### **POST**
Método HTTP para enviar datos al servidor (usado para crear/actualizar).

### **URL (Uniform Resource Locator)**
Dirección web que identifica un recurso (ej: /admin/estudiantes).

### **Route**
Regla que mapea una URL a un controlador específico.

### **Base URL**
URL raíz de la aplicación (ej: http://localhost/Tutoria/).

### **Asset**
Recurso estático (CSS, JavaScript, imágenes).

### **AJAX**
Técnica para actualizar partes de una página sin recargarla completamente.

### **JSON**
Formato de intercambio de datos ligero y legible.

### **API (Application Programming Interface)**
Conjunto de funciones para interactuar con el sistema programáticamente.

---

## 🎨 Términos de Interfaz

### **Dashboard**
Panel principal con resumen de información importante.

### **DataTable**
Tabla interactiva con búsqueda, paginación y ordenamiento.

### **Select2**
Selector mejorado con búsqueda y selección múltiple.

### **SweetAlert**
Librería para mostrar alertas y confirmaciones bonitas.

### **Modal**
Ventana emergente que se muestra sobre el contenido principal.

### **Breadcrumb**
Navegación que muestra la ruta actual (Inicio > Admin > Estudiantes).

### **Badge**
Etiqueta pequeña para mostrar estados o contadores.

### **Card**
Contenedor con borde para agrupar contenido relacionado.

### **Responsive Design**
Diseño que se adapta a diferentes tamaños de pantalla (desktop, tablet, móvil).

---

## 🔐 Términos de Seguridad

### **Autenticación**
Proceso de verificar la identidad del usuario (login).

### **Autorización**
Proceso de verificar qué puede hacer el usuario (permisos).

### **Rol**
Conjunto de permisos asignados a un tipo de usuario (ADMIN, DOCENTE, ESTUDIANTE).

### **Token**
Cadena única generada para validar operaciones específicas.

### **Bcrypt**
Algoritmo de hash para almacenar contraseñas de forma segura.

### **Session Hijacking**
Ataque que roba la sesión de un usuario. Prevenido con tokens seguros.

### **XSS (Cross-Site Scripting)**
Ataque mediante inyección de scripts maliciosos. Prevenido con sanitización.

---

## 📦 Términos de CodeIgniter 4

### **namespace**
Organización del código en espacios de nombres para evitar conflictos.

### **use**
Importación de clases para usarlas en el archivo actual.

### **extends**
Herencia de clases (un controlador extiende BaseController).

### **$this**
Referencia al objeto actual dentro de una clase.

### **helper()**
Función para cargar archivos helper.

### **base_url()**
Función que retorna la URL base de la aplicación.

### **view()**
Función para renderizar una vista.

### **redirect()**
Función para redirigir a otra URL.

### **session()**
Función para acceder a datos de sesión.

### **WRITEPATH**
Constante con la ruta a la carpeta writable/.

### **APPPATH**
Constante con la ruta a la carpeta app/.

---

## 🔧 Términos de Composer

### **Composer**
Gestor de dependencias para PHP.

### **vendor/**
Carpeta donde se instalan las dependencias.

### **composer.json**
Archivo que define las dependencias del proyecto.

### **composer.lock**
Archivo que bloquea versiones específicas de dependencias.

### **autoload**
Carga automática de clases sin necesidad de require/include.

### **PSR-4**
Estándar de autoloading de PHP.

---

## 📊 Términos de Reportes

### **Export**
Exportación de datos a formato externo (Excel, PDF, CSV).

### **Import**
Importación de datos desde archivo externo.

### **PhpSpreadsheet**
Librería PHP para leer y escribir archivos Excel.

### **Filtro**
Criterio para seleccionar subconjunto de datos (por fecha, grupo, etc.).

### **Estadística**
Cálculo agregado sobre datos (suma, promedio, porcentaje, etc.).

---

## 🚀 Términos de Desarrollo

### **IDE (Integrated Development Environment)**
Entorno de desarrollo integrado (VS Code, PHPStorm, etc.).

### **Debug**
Proceso de encontrar y corregir errores en el código.

### **Log**
Registro de eventos y errores del sistema.

### **Cache**
Almacenamiento temporal de datos para mejorar rendimiento.

### **Environment**
Entorno de ejecución (development, production, testing).

### **Git**
Sistema de control de versiones.

### **Repository**
Repositorio de código fuente.

---

## 📱 Términos de Bootstrap

### **Container**
Contenedor principal de Bootstrap para el layout.

### **Row**
Fila del sistema de grid de Bootstrap.

### **Column**
Columna del sistema de grid (col-md-6, col-12, etc.).

### **Button**
Botón estilizado con clases de Bootstrap (btn btn-primary).

### **Form**
Formulario estilizado con Bootstrap.

### **Alert**
Mensaje de notificación (success, danger, warning, info).

### **Navbar**
Barra de navegación responsiva.

---

Este glosario cubre los términos más importantes utilizados en el proyecto. Para conceptos de CodeIgniter 4, consulta la documentación oficial: https://codeigniter.com/user_guide/

---

**Anterior**: [22_INSTALACION_CONFIGURACION.md](22_INSTALACION_CONFIGURACION.md)  
**Siguiente**: [24_REFERENCIAS_CODEIGNITER.md](24_REFERENCIAS_CODEIGNITER.md)
