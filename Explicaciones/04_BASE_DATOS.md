# Base de Datos - tutoria

## 📊 Diagrama de Relaciones (ER)

```
┌─────────────┐         ┌──────────────┐         ┌─────────────┐
│  usuarios   │────────▶│ estudiantes  │────────▶│ matriculas  │
│             │         │              │         │             │
│ id (PK)     │         │idestudiante  │         │ idmatricula │
│ nomusuario  │         │ idusuario(FK)│         │idestudiante │
│ claveacceso │         │ dni          │         │ idgrupo     │
│ nivelacceso │         │ codigo_qr    │         │ estado      │
└─────────────┘         └──────────────┘         └──────┬──────┘
       │                        │                        │
       │                        │                        │
       │                        └────────────┐           │
       │                                     ▼           ▼
       │                              ┌─────────────────────┐
       │                              │    asistencias      │
       │                              │                     │
       │                              │ idasistencia (PK)   │
       │                              │ idestudiante (FK)   │
       │                              │ idgrupo (FK)        │
       │                              │ fecha               │
       │                              │ hora_entrada        │
       │                              │ hora_salida         │
       │                              │ estado              │
       │                              └─────────────────────┘
       │                                          ▲
       │                                          │
       │               ┌──────────────────────────┘
       │               │
       │         ┌─────────────────┐
       └────────▶│    docentes     │
                 │                 │
                 │ iddocente (PK)  │
                 │ idusuario (FK)  │
                 │ dni             │
                 │ especialidad    │
                 └─────────────────┘

┌─────────────────────┐        ┌──────────────────────┐
│  calendarizaciones  │◀───────│       grupos         │
│                     │        │                      │
│ idcalendarizacion   │        │ idgrupo (PK)         │
│ nombre              │        │ nivel                │
│ fechainicio         │        │ grado                │
│ fechafin            │        │ seccion              │
│ horainicio          │        │ idcalendarizacion(FK)│
│ horafin             │        │ idusuario_tutor (FK) │
└─────────────────────┘        └──────────────────────┘
                                          │
                                          │
                                          ▼
                                 ┌────────────────┐
                                 │    horarios    │
                                 │                │
                                 │ idhorario (PK) │
                                 │ idgrupo (FK)   │
                                 │ dia_semana     │
                                 │ hora_entrada   │
                                 │ hora_salida    │
                                 └────────────────┘

┌─────────────┐
│  carrusel   │
│             │
│ id (PK)     │
│ tipo_rol    │
│ titulo      │
│ imagen      │
└─────────────┘
```

## 📋 Tablas Principales

### 1. **usuarios**
Tabla base para todos los usuarios del sistema.

```sql
CREATE TABLE usuarios (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    apellidos VARCHAR(100) NOT NULL,
    nombres VARCHAR(100) NOT NULL,
    nomusuario VARCHAR(100) NOT NULL UNIQUE,
    claveacceso VARCHAR(255) NOT NULL,
    nivelacceso ENUM('ADMIN', 'DOCENTE', 'ESTUDIANTE') DEFAULT 'ESTUDIANTE',
    avatar VARCHAR(255) DEFAULT NULL,
    create_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    update_at DATETIME NULL
);
```

**Campos:**
- `id`: Identificador único del usuario
- `apellidos`: Apellidos del usuario
- `nombres`: Nombres del usuario
- `nomusuario`: Nombre de usuario para login (único)
- `claveacceso`: Contraseña hasheada (bcrypt)
- `nivelacceso`: Rol del usuario (ADMIN, DOCENTE, ESTUDIANTE)
- `avatar`: Ruta de la imagen de perfil
- `create_at`: Fecha de creación
- `update_at`: Fecha de última actualización

**Relaciones:**
- Tiene muchos `estudiantes` (uno a uno)
- Tiene muchos `docentes` (uno a uno)
- Tiene muchos `asistencias` (como registrador)

---

### 2. **estudiantes**
Información detallada de estudiantes.

```sql
CREATE TABLE estudiantes (
    idestudiante INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    idusuario INT(11) UNSIGNED NOT NULL,
    dni VARCHAR(20) NOT NULL UNIQUE,
    fecha_nacimiento DATE NOT NULL,
    direccion VARCHAR(255) NULL,
    telefono VARCHAR(20) NULL,
    email VARCHAR(100) NULL,
    nombre_apoderado VARCHAR(200) NULL,
    telefono_apoderado VARCHAR(20) NULL,
    codigo_qr VARCHAR(255) UNIQUE NOT NULL,
    foto VARCHAR(255) NULL,
    activo TINYINT(1) DEFAULT 1,
    FOREIGN KEY (idusuario) REFERENCES usuarios(id) ON DELETE CASCADE
);
```

**Campos importantes:**
- `idestudiante`: ID único del estudiante
- `idusuario`: Referencia al usuario base
- `dni`: Documento de identidad (único)
- `codigo_qr`: Código QR único para registro de asistencias
- `nombre_apoderado`: Nombre del padre/madre/apoderado
- `telefono_apoderado`: Teléfono de contacto del apoderado

**Relaciones:**
- Pertenece a `usuarios` (uno a uno)
- Tiene muchas `matriculas` (uno a muchos)
- Tiene muchas `asistencias` (uno a muchos)

---

### 3. **docentes**
Información de docentes/tutores.

```sql
CREATE TABLE docentes (
    iddocente INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    idusuario INT(11) UNSIGNED NOT NULL,
    dni VARCHAR(20) NOT NULL UNIQUE,
    fecha_nacimiento DATE NULL,
    direccion VARCHAR(255) NULL,
    telefono VARCHAR(20) NULL,
    email VARCHAR(100) NULL,
    especialidad VARCHAR(100) NULL,
    fecha_ingreso DATE NULL,
    activo TINYINT(1) DEFAULT 1,
    FOREIGN KEY (idusuario) REFERENCES usuarios(id) ON DELETE CASCADE
);
```

**Campos importantes:**
- `especialidad`: Área de especialización del docente
- `fecha_ingreso`: Fecha de ingreso a la institución

**Relaciones:**
- Pertenece a `usuarios` (uno a uno)
- Tiene muchos `grupos` (como tutor)

---

### 4. **grupos**
Grupos/secciones de estudiantes.

```sql
CREATE TABLE grupos (
    idgrupo INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    alectivo VARCHAR(20) NOT NULL,
    nivel ENUM('PRIMARIA', 'SECUNDARIA') NOT NULL,
    grado VARCHAR(10) NOT NULL,
    seccion VARCHAR(10) DEFAULT NULL,
    capacidad INT(3) DEFAULT 30,
    idcalendarizacion INT(11) UNSIGNED NULL,
    idusuario_tutor INT(11) UNSIGNED NULL,
    activo TINYINT(1) DEFAULT 1,
    UNIQUE KEY uk_grupo (alectivo, nivel, grado, seccion),
    FOREIGN KEY (idcalendarizacion) REFERENCES calendarizaciones(idcalendarizacion),
    FOREIGN KEY (idusuario_tutor) REFERENCES usuarios(id)
);
```

**Campos importantes:**
- `alectivo`: Año lectivo (ej: "2025")
- `nivel`: PRIMARIA o SECUNDARIA
- `grado`: Grado del grupo (1, 2, 3, 4, 5, 6 para primaria; 1, 2, 3, 4, 5 para secundaria)
- `seccion`: Sección del grupo (A, B, C, etc.)
- `capacidad`: Máximo de estudiantes
- `idusuario_tutor`: Docente asignado como tutor

**Relaciones:**
- Pertenece a `calendarizaciones` (muchos a uno)
- Pertenece a `usuarios` (como tutor, muchos a uno)
- Tiene muchas `matriculas` (uno a muchos)
- Tiene muchas `asistencias` (uno a muchos)
- Tiene muchos `horarios` (uno a muchos)

---

### 5. **calendarizaciones**
Períodos de calendarización del año escolar.

```sql
CREATE TABLE calendarizaciones (
    idcalendarizacion INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    fechainicio DATE NOT NULL,
    fechafin DATE NOT NULL,
    horainicio TIME NOT NULL,
    horafin TIME NOT NULL,
    tolerancia_minutos INT(3) DEFAULT 15,
    activo TINYINT(1) DEFAULT 1
);
```

**Campos importantes:**
- `nombre`: Nombre descriptivo (ej: "Año Lectivo 2025")
- `fechainicio`/`fechafin`: Rango de fechas del período
- `horainicio`/`horafin`: Horario general de clases
- `tolerancia_minutos`: Minutos de tolerancia para tardanzas

**Relaciones:**
- Tiene muchos `grupos` (uno a muchos)

---

### 6. **matriculas**
Registro de matrícula de estudiantes en grupos.

```sql
CREATE TABLE matriculas (
    idmatricula INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    idestudiante INT(11) UNSIGNED NOT NULL,
    idgrupo INT(11) UNSIGNED NOT NULL,
    fecha_matricula DATE NOT NULL,
    estado ENUM('ACTIVO', 'RETIRADO', 'TRASLADADO') DEFAULT 'ACTIVO',
    observaciones TEXT NULL,
    FOREIGN KEY (idestudiante) REFERENCES estudiantes(idestudiante),
    FOREIGN KEY (idgrupo) REFERENCES grupos(idgrupo),
    UNIQUE KEY uk_estudiante_grupo (idestudiante, idgrupo)
);
```

**Campos importantes:**
- `estado`: Estado de la matrícula
  - `ACTIVO`: Estudiante activo en el grupo
  - `RETIRADO`: Estudiante retirado
  - `TRASLADADO`: Estudiante trasladado a otro grupo

**Relaciones:**
- Pertenece a `estudiantes` (muchos a uno)
- Pertenece a `grupos` (muchos a uno)

**Restricción única:** Un estudiante no puede matricularse dos veces en el mismo grupo.

---

### 7. **asistencias**
Registro de asistencias de estudiantes.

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
    FOREIGN KEY (idestudiante) REFERENCES estudiantes(idestudiante),
    FOREIGN KEY (idgrupo) REFERENCES grupos(idgrupo),
    FOREIGN KEY (registrado_por) REFERENCES usuarios(id),
    UNIQUE KEY uk_asistencia_diaria_tipo (idestudiante, idgrupo, fecha, tipo_registro)
);
```

**Campos importantes:**
- `tipo_registro`: ENTRADA o SALIDA (se registran por separado)
- `estado`: Estado de la asistencia
  - `PRESENTE`: Asistió en horario
  - `TARDANZA`: Llegó tarde
  - `AUSENTE`: No asistió
  - `JUSTIFICADO`: Falta justificada
- `tipo_salida`: NORMAL o ANTICIPADA
- `metodo_registro`: QR (código QR) o MANUAL
- `observaciones`: Notas adicionales (ej: motivo de salida anticipada)
- `registrado_por`: Usuario que registró la asistencia

**Relaciones:**
- Pertenece a `estudiantes` (muchos a uno)
- Pertenece a `grupos` (muchos a uno)
- Pertenece a `usuarios` (como registrador, muchos a uno)

---

### 8. **horarios**
Horarios de los grupos por día de semana.

```sql
CREATE TABLE horarios (
    idhorario INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    idgrupo INT(11) UNSIGNED NOT NULL,
    dia_semana ENUM('LUNES', 'MARTES', 'MIERCOLES', 'JUEVES', 'VIERNES', 'SABADO') NOT NULL,
    hora_entrada TIME NOT NULL,
    hora_salida TIME NOT NULL,
    activo TINYINT(1) DEFAULT 1,
    FOREIGN KEY (idgrupo) REFERENCES grupos(idgrupo),
    UNIQUE KEY uk_grupo_dia (idgrupo, dia_semana)
);
```

**Campos importantes:**
- `dia_semana`: Día de la semana
- `hora_entrada`/`hora_salida`: Horario específico del día

**Relaciones:**
- Pertenece a `grupos` (muchos a uno)

---

### 9. **carrusel**
Imágenes del carrusel por rol de usuario.

```sql
CREATE TABLE carrusel (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tipo_rol VARCHAR(20) NOT NULL COMMENT 'ESTUDIANTE, DOCENTE o ADMIN',
    titulo VARCHAR(100) NOT NULL,
    descripcion TEXT NULL,
    imagen VARCHAR(255) NOT NULL,
    activo TINYINT(1) DEFAULT 1,
    orden INT(3) DEFAULT 0
);
```

**Campos importantes:**
- `tipo_rol`: Rol al que se muestra (ESTUDIANTE, DOCENTE, ADMIN)
- `orden`: Orden de visualización
- `activo`: Si está activo o no

---

## 📊 Vistas (Views)

### **vista_control_diario**
Vista completa del control diario de asistencias.

```sql
SELECT 
    e.idestudiante, e.dni, u.nombres, u.apellidos,
    g.nivel, g.grado, g.seccion,
    DATE(COALESCE(ae.fecha, as2.fecha)) as fecha,
    ae.hora_entrada, ae.estado as estado_entrada,
    as2.hora_salida, as2.tipo_salida,
    as2.observaciones as motivo_salida,
    CASE 
        WHEN ae.hora_entrada IS NOT NULL AND as2.hora_salida IS NOT NULL THEN 'COMPLETO'
        WHEN ae.hora_entrada IS NOT NULL AND as2.hora_salida IS NULL THEN 'SOLO ENTRADA'
        ELSE 'SIN REGISTRO'
    END as estado_registro
FROM estudiantes e
-- ... joins ...
```

**Uso:** Consultar el control diario de asistencias con entrada y salida.

---

### **vista_salidas_anticipadas**
Lista de salidas anticipadas de estudiantes.

```sql
SELECT 
    e.idestudiante, e.dni,
    CONCAT(u.apellidos, ', ', u.nombres) as estudiante,
    g.nivel, g.grado, g.seccion,
    a.fecha, a.hora_salida, a.observaciones as motivo
FROM asistencias a
WHERE a.tipo_registro = 'SALIDA' AND a.tipo_salida = 'ANTICIPADA'
```

**Uso:** Reportes de estudiantes que salieron antes de tiempo.

---

### **vista_reporte_completo**
Vista completa para reportes avanzados.

```sql
SELECT 
    e.idestudiante, e.dni, u.nombres, u.apellidos,
    g.nivel, g.grado, g.seccion, g.alectivo,
    ae.fecha,
    DAYNAME(ae.fecha) as dia_semana,
    WEEK(ae.fecha) as semana_numero,
    MONTH(ae.fecha) as mes_numero,
    -- ... más campos ...
```

**Uso:** Análisis estadístico y reportes completos.

---

### **vista_estudiantes_grupos**
Relación de estudiantes con sus grupos activos.

```sql
SELECT 
    e.idestudiante, e.dni, u.nombres, u.apellidos,
    g.idgrupo, g.nivel, g.grado, g.seccion, g.alectivo,
    m.estado as estado_matricula, m.fecha_matricula
FROM estudiantes e
-- ... joins ...
WHERE m.estado = 'ACTIVO' AND e.activo = 1
```

**Uso:** Listar estudiantes matriculados activos por grupo.

---

## 🔑 Índices Importantes

### Índices para optimización:
- `idx_nomusuario` en usuarios (búsqueda por nombre de usuario)
- `idx_dni` en estudiantes y docentes (búsqueda por DNI)
- `idx_codigo_qr` en estudiantes (registro de asistencia)
- `idx_fecha` en asistencias (consultas por fecha)
- `idx_activo` en múltiples tablas (filtrar registros activos)

---

## 🔐 Usuario por Defecto

**Usuario Admin:**
- Usuario: `admin22`
- Contraseña: `password`
- Nivel: `ADMIN`

> **Nota:** Cambiar contraseña después de la primera instalación.

---

## 📈 Datos Iniciales

La base de datos incluye:
- ✅ 1 usuario administrador
- ✅ 3 items de carrusel (uno por rol)
- ✅ 1 calendarización (Año Lectivo 2025)
- ✅ 22 grupos (12 primaria + 10 secundaria)
- ✅ 5 estudiantes de ejemplo
- ✅ 5 matrículas de ejemplo
- ✅ 27 registros de asistencia de ejemplo

---

## 🔄 Triggers y Restricciones

### Eliminación en Cascada:
- Al eliminar un `usuario`, se eliminan automáticamente sus `estudiantes`/`docentes`
- Al eliminar un `estudiante`, se eliminan sus `matriculas` y `asistencias`
- Al eliminar un `grupo`, se eliminan sus `matriculas`, `asistencias` y `horarios`

### Restricciones Únicas:
- `nomusuario` en usuarios (no duplicados)
- `dni` en estudiantes y docentes (único)
- `codigo_qr` en estudiantes (único)
- `(alectivo, nivel, grado, seccion)` en grupos (único)
- `(idestudiante, idgrupo)` en matriculas (no doble matrícula)
- `(idestudiante, idgrupo, fecha, tipo_registro)` en asistencias (único por día y tipo)

---

**Siguiente**: [05_MODULO_AUTENTICACION.md](05_MODULO_AUTENTICACION.md) - Sistema de login
