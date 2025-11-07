# Visión General del Proyecto - Sistema de Gestión de Tutorías

## 📖 ¿Qué es este Sistema?

El **Sistema de Gestión de Tutorías** es una aplicación web desarrollada con **CodeIgniter 4** (framework PHP) que permite administrar y gestionar sesiones de tutoría en una institución educativa.

## 🎯 Objetivo Principal

Proporcionar una plataforma integral para:
- Registrar y gestionar estudiantes, docentes y personal administrativo
- Programar y calendarizar sesiones de tutoría
- Controlar asistencias de estudiantes
- Generar reportes estadísticos
- Gestionar grupos y matrículas

## 👥 Usuarios del Sistema

El sistema está diseñado para tres tipos de usuarios:

### 1. **Administrador**
- Acceso completo al sistema
- Gestiona usuarios, docentes y estudiantes
- Crea y administra calendarizaciones
- Controla asistencias
- Genera reportes
- Importa datos masivos desde Excel
- Gestiona días no laborables

### 2. **Docente/Tutor**
- Ve sus calendarizaciones asignadas
- Registra asistencias de sus sesiones
- Consulta información de sus estudiantes
- Accede a reportes de sus tutorías

### 3. **Estudiante**
- Consulta sus tutorías programadas
- Ve su historial de asistencias
- Accede a información del carrusel/anuncios
- Consulta sus grupos asignados

## 🏗️ Tecnologías Utilizadas

### Backend
- **PHP 8.1+** - Lenguaje de programación
- **CodeIgniter 4** - Framework MVC
- **MySQL/MariaDB** - Base de datos relacional

### Frontend
- **HTML5** - Estructura
- **CSS3 + Bootstrap 5** - Estilos y diseño responsivo
- **JavaScript/jQuery** - Interactividad
- **DataTables** - Tablas interactivas
- **Select2** - Selectores mejorados
- **SweetAlert2** - Alertas modernas

### Herramientas Adicionales
- **PhpSpreadsheet** - Importación/exportación Excel
- **Composer** - Gestor de dependencias PHP
- **TCPDF/mPDF** - Generación de PDFs (si aplica)

## 🔑 Funcionalidades Principales

### Gestión de Personas
- CRUD completo de personas (estudiantes, docentes, administrativos)
- Validación de DNI único
- Campos personalizados por tipo de persona
- Importación masiva desde Excel

### Calendarización
- Creación de sesiones de tutoría
- Asignación de docentes y grupos
- Programación por fechas y horarios
- Gestión de días no laborables (feriados, vacaciones)
- Control de sesiones completadas vs pendientes

### Control de Asistencias
- Registro de asistencias por calendarización
- Múltiples estados: Asistió, Faltó, Tardanza, Justificado
- Observaciones por estudiante
- Validación de fechas y horarios
- Reportes de asistencia

### Gestión de Grupos
- Creación de grupos de estudiantes
- Asignación múltiple de estudiantes
- Visualización de miembros del grupo
- Edición y eliminación de grupos

### Matrículas
- Matrícula individual de estudiantes
- Matrícula masiva desde Excel
- Validación de estudiantes activos
- Control de duplicados

### Reportes
- Reporte de asistencias por calendarización
- Estadísticas generales
- Exportación a Excel y PDF
- Filtros avanzados

### Sistema de Usuarios
- Autenticación segura
- Roles y permisos
- Sesiones protegidas
- Cierre de sesión automático por inactividad

## 📊 Modelo de Datos Principal

```
Personas (Base)
    ├── Estudiantes
    ├── Docentes
    └── Usuarios (Administradores)

Grupos
    └── Grupo_Estudiantes (relación muchos a muchos)

Calendarizaciones
    ├── Docente (asignado)
    ├── Grupo (asignado)
    └── Asistencias (registros por estudiante)

Días No Laborables
    └── Feriados, Vacaciones, Días festivos
```

## 🔄 Flujo General del Sistema

1. **Administrador** crea personas (estudiantes, docentes)
2. **Administrador** crea grupos y asigna estudiantes
3. **Administrador** crea calendarizaciones asignando docente y grupo
4. **Docente** registra asistencias en la fecha programada
5. **Sistema** genera reportes y estadísticas
6. **Usuarios** consultan información según su rol

## 📁 Estructura del Proyecto

```
Tutoria/
├── app/                    # Código de la aplicación
│   ├── Controllers/        # Controladores MVC
│   ├── Models/            # Modelos de datos
│   ├── Views/             # Vistas HTML
│   ├── Config/            # Configuraciones
│   └── Database/          # Migraciones y seeds
├── public/                # Archivos públicos (CSS, JS, imágenes)
├── writable/              # Archivos temporales y logs
├── vendor/                # Dependencias de Composer
└── .env                   # Variables de entorno
```

## 🌟 Características Destacadas

- **Diseño Responsivo**: Funciona en desktop, tablet y móvil
- **Interfaz Intuitiva**: Diseño moderno con Bootstrap 5
- **Seguridad**: Validación de datos, protección CSRF, sesiones seguras
- **Escalabilidad**: Arquitectura MVC permite fácil expansión
- **Importación Masiva**: Ahorra tiempo con carga de datos desde Excel
- **Reportes Dinámicos**: Genera informes en tiempo real

## 🚀 Casos de Uso Principales

1. **Planificación de Tutorías**: Programar sesiones de tutoría para el semestre
2. **Seguimiento de Asistencias**: Llevar control detallado de participación
3. **Gestión de Personal**: Administrar información de docentes y estudiantes
4. **Análisis de Datos**: Generar reportes para toma de decisiones
5. **Comunicación**: Publicar anuncios mediante el carrusel

## 📈 Beneficios del Sistema

- ✅ Centraliza la información de tutorías
- ✅ Automatiza procesos manuales
- ✅ Reduce errores de registro
- ✅ Facilita el seguimiento de estudiantes
- ✅ Genera reportes automáticos
- ✅ Mejora la comunicación institucional
- ✅ Ahorra tiempo administrativo

---

**Siguiente**: [02_ARQUITECTURA_SISTEMA.md](02_ARQUITECTURA_SISTEMA.md) - Conoce la arquitectura técnica del sistema
