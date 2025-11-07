-- Crear y seleccionar la base de datos
DROP DATABASE IF EXISTS tutoria;
CREATE DATABASE tutoria;
USE tutoria;

-- ========================================
-- TABLA: usuarios
-- ========================================
CREATE TABLE usuarios (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    apellidos VARCHAR(100) NOT NULL,
    nombres VARCHAR(100) NOT NULL,
    nomusuario VARCHAR(100) NOT NULL UNIQUE,
    claveacceso VARCHAR(255) NOT NULL,
    nivelacceso ENUM('ADMIN', 'DOCENTE', 'ESTUDIANTE') DEFAULT 'ESTUDIANTE',
    avatar VARCHAR(255) DEFAULT NULL,
    create_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    update_at DATETIME NULL,
    
    KEY idx_nomusuario (nomusuario),
    KEY idx_nivelacceso (nivelacceso)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================
-- TABLA: carrusel
-- ========================================
CREATE TABLE carrusel (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tipo_rol VARCHAR(20) NOT NULL COMMENT 'ESTUDIANTE, DOCENTE o ADMIN',
    titulo VARCHAR(100) NOT NULL,
    descripcion TEXT NULL,
    imagen VARCHAR(255) NOT NULL,
    activo TINYINT(1) DEFAULT 1,
    orden INT(3) DEFAULT 0,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    
    KEY idx_tipo_rol (tipo_rol),
    KEY idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================
-- TABLA: calendarizaciones
-- ========================================
CREATE TABLE calendarizaciones (
    idcalendarizacion INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    fechainicio DATE NOT NULL,
    fechafin DATE NOT NULL,
    horainicio TIME NOT NULL,
    horafin TIME NOT NULL,
    tolerancia_minutos INT(3) DEFAULT 15,
    activo TINYINT(1) DEFAULT 1,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    
    KEY idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================
-- TABLA: grupos
-- ========================================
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
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    
    UNIQUE KEY uk_grupo (alectivo, nivel, grado, seccion),
    FOREIGN KEY (idcalendarizacion) REFERENCES calendarizaciones(idcalendarizacion) ON DELETE SET NULL,
    FOREIGN KEY (idusuario_tutor) REFERENCES usuarios(id) ON DELETE SET NULL,
    KEY idx_nivel (nivel),
    KEY idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================
-- TABLA: estudiantes
-- ========================================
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
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL,
    
    FOREIGN KEY (idusuario) REFERENCES usuarios(id) ON DELETE CASCADE,
    KEY idx_dni (dni),
    KEY idx_codigo_qr (codigo_qr),
    KEY idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================
-- TABLA: matriculas
-- ========================================
CREATE TABLE matriculas (
    idmatricula INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    idestudiante INT(11) UNSIGNED NOT NULL,
    idgrupo INT(11) UNSIGNED NOT NULL,
    fecha_matricula DATE NOT NULL,
    estado ENUM('ACTIVO', 'RETIRADO', 'TRASLADADO') DEFAULT 'ACTIVO',
    observaciones TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL,
    
    FOREIGN KEY (idestudiante) REFERENCES estudiantes(idestudiante) ON DELETE CASCADE,
    FOREIGN KEY (idgrupo) REFERENCES grupos(idgrupo) ON DELETE CASCADE,
    UNIQUE KEY uk_estudiante_grupo (idestudiante, idgrupo),
    KEY idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================
-- TABLA: asistencias
-- ========================================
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
    
    FOREIGN KEY (idestudiante) REFERENCES estudiantes(idestudiante) ON DELETE CASCADE,
    FOREIGN KEY (idgrupo) REFERENCES grupos(idgrupo) ON DELETE CASCADE,
    FOREIGN KEY (registrado_por) REFERENCES usuarios(id) ON DELETE SET NULL,
    UNIQUE KEY uk_asistencia_diaria_tipo (idestudiante, idgrupo, fecha, tipo_registro),
    KEY idx_fecha (fecha),
    KEY idx_estado (estado),
    KEY idx_metodo (metodo_registro),
    KEY idx_tipo_registro (tipo_registro),
    KEY idx_tipo_salida (tipo_salida)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================
-- TABLA: horarios
-- ========================================
CREATE TABLE horarios (
    idhorario INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    idgrupo INT(11) UNSIGNED NOT NULL,
    dia_semana ENUM('LUNES', 'MARTES', 'MIERCOLES', 'JUEVES', 'VIERNES', 'SABADO') NOT NULL,
    hora_entrada TIME NOT NULL,
    hora_salida TIME NOT NULL,
    activo TINYINT(1) DEFAULT 1,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    
    FOREIGN KEY (idgrupo) REFERENCES grupos(idgrupo) ON DELETE CASCADE,
    UNIQUE KEY uk_grupo_dia (idgrupo, dia_semana),
    KEY idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================
-- TABLA: docentes
-- ========================================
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
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL,
    
    FOREIGN KEY (idusuario) REFERENCES usuarios(id) ON DELETE CASCADE,
    KEY idx_dni (dni),
    KEY idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================
-- DATOS INICIALES
-- ========================================

-- Usuario Admin por defecto (contraseña: password)
INSERT INTO usuarios (apellidos, nombres, nomusuario, claveacceso, nivelacceso, create_at) VALUES
('Admin', '22', 'admin22', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ADMIN', NOW());

-- Carrusel
INSERT INTO carrusel (tipo_rol, titulo, descripcion, imagen, activo, orden, created_at) VALUES
('ESTUDIANTE', 'Estudiante', 'Accede a tus cursos, materiales y progreso académico.', 'assets/img/estudiante.png', 1, 1, NOW()),
('DOCENTE', 'Docente', 'Administra tus clases y evalúa fácilmente.', 'assets/img/docente.png', 1, 2, NOW()),
('ADMIN', 'Administrador', 'Gestiona toda la plataforma desde un solo lugar.', 'assets/img/administrador.png', 1, 3, NOW());

-- Calendarización
INSERT INTO calendarizaciones (nombre, fechainicio, fechafin, horainicio, horafin, tolerancia_minutos, activo, created_at) VALUES
('Año Lectivo 2025', '2025-03-01', '2025-12-15', '07:30:00', '13:30:00', 15, 1, NOW());

-- Grupos PRIMARIA
INSERT INTO grupos (alectivo, nivel, grado, seccion, capacidad, idcalendarizacion, activo, created_at) VALUES
('2025', 'PRIMARIA', '1', 'A', 30, 1, 1, NOW()),
('2025', 'PRIMARIA', '1', 'B', 30, 1, 1, NOW()),
('2025', 'PRIMARIA', '2', 'A', 30, 1, 1, NOW()),
('2025', 'PRIMARIA', '2', 'B', 30, 1, 1, NOW()),
('2025', 'PRIMARIA', '3', 'A', 30, 1, 1, NOW()),
('2025', 'PRIMARIA', '3', 'B', 30, 1, 1, NOW()),
('2025', 'PRIMARIA', '4', 'A', 30, 1, 1, NOW()),
('2025', 'PRIMARIA', '4', 'B', 30, 1, 1, NOW()),
('2025', 'PRIMARIA', '5', 'A', 30, 1, 1, NOW()),
('2025', 'PRIMARIA', '5', 'B', 30, 1, 1, NOW()),
('2025', 'PRIMARIA', '6', 'A', 30, 1, 1, NOW()),
('2025', 'PRIMARIA', '6', 'B', 30, 1, 1, NOW());

-- Grupos SECUNDARIA
INSERT INTO grupos (alectivo, nivel, grado, seccion, capacidad, idcalendarizacion, activo, created_at) VALUES
('2025', 'SECUNDARIA', '1', 'A', 30, 1, 1, NOW()),
('2025', 'SECUNDARIA', '1', 'B', 30, 1, 1, NOW()),
('2025', 'SECUNDARIA', '2', 'A', 30, 1, 1, NOW()),
('2025', 'SECUNDARIA', '2', 'B', 30, 1, 1, NOW()),
('2025', 'SECUNDARIA', '3', 'A', 30, 1, 1, NOW()),
('2025', 'SECUNDARIA', '3', 'B', 30, 1, 1, NOW()),
('2025', 'SECUNDARIA', '4', 'A', 30, 1, 1, NOW()),
('2025', 'SECUNDARIA', '4', 'B', 30, 1, 1, NOW()),
('2025', 'SECUNDARIA', '5', 'A', 30, 1, 1, NOW()),
('2025', 'SECUNDARIA', '5', 'B', 30, 1, 1, NOW());

-- Estudiantes de ejemplo
INSERT INTO usuarios (apellidos, nombres, nomusuario, claveacceso, nivelacceso, create_at) VALUES
('CABANA OCHOA', 'Juan Carlos', 'juan.cabana', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ESTUDIANTE', NOW()),
('CABANA OCHOA', 'ANGEL CAVIR', 'angel.cabana', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ESTUDIANTE', NOW()),
('GARCIA LOPEZ', 'Maria Elena', 'maria.garcia', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ESTUDIANTE', NOW()),
('RODRIGUEZ PEREZ', 'Carlos Alberto', 'carlos.rodriguez', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ESTUDIANTE', NOW()),
('FERNANDEZ TORRES', 'Ana Sofia', 'ana.fernandez', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ESTUDIANTE', NOW());

INSERT INTO estudiantes (idusuario, dni, fecha_nacimiento, codigo_qr, telefono_apoderado, activo, created_at) VALUES
(2, '6666666', '2010-05-15', '6666666', '987654321', 1, NOW()),
(3, '66666662', '2010-08-20', '66666662', '987654322', 1, NOW()),
(4, '77777777', '2011-03-10', '77777777', '987654323', 1, NOW()),
(5, '88888888', '2011-06-25', '88888888', '987654324', 1, NOW()),
(6, '99999999', '2012-01-30', '99999999', '987654325', 1, NOW());

-- Matrículas
INSERT INTO matriculas (idestudiante, idgrupo, fecha_matricula, estado, created_at) VALUES
(1, 1, '2025-03-01', 'ACTIVO', NOW()),
(2, 15, '2025-03-01', 'ACTIVO', NOW()),
(3, 2, '2025-03-01', 'ACTIVO', NOW()),
(4, 15, '2025-03-01', 'ACTIVO', NOW()),
(5, 3, '2025-03-01', 'ACTIVO', NOW());

-- Asistencias de ejemplo (últimos 7 días)
INSERT INTO asistencias (idestudiante, idgrupo, fecha, hora_entrada, tipo_registro, estado, metodo_registro, created_at) VALUES
(1, 1, '2025-10-28', '07:30:00', 'ENTRADA', 'PRESENTE', 'QR', NOW()),
(1, 1, '2025-10-29', '07:35:00', 'ENTRADA', 'PRESENTE', 'QR', NOW()),
(1, 1, '2025-10-30', '07:30:00', 'ENTRADA', 'PRESENTE', 'QR', NOW()),
(2, 15, '2025-10-28', '07:40:00', 'ENTRADA', 'PRESENTE', 'QR', NOW()),
(2, 15, '2025-10-29', '08:10:00', 'ENTRADA', 'TARDANZA', 'QR', NOW()),
(2, 15, '2025-10-30', '07:30:00', 'ENTRADA', 'PRESENTE', 'QR', NOW()),
(3, 2, '2025-10-28', '07:30:00', 'ENTRADA', 'PRESENTE', 'QR', NOW()),
(3, 2, '2025-10-29', '07:30:00', 'ENTRADA', 'PRESENTE', 'QR', NOW()),
(3, 2, '2025-10-30', '07:30:00', 'ENTRADA', 'PRESENTE', 'QR', NOW());

INSERT INTO asistencias (idestudiante, idgrupo, fecha, hora_salida, tipo_salida, tipo_registro, estado, metodo_registro, created_at) VALUES
(1, 1, '2025-10-28', '13:30:00', 'NORMAL', 'SALIDA', 'PRESENTE', 'QR', NOW()),
(1, 1, '2025-10-29', '13:30:00', 'NORMAL', 'SALIDA', 'PRESENTE', 'QR', NOW()),
(1, 1, '2025-10-30', '13:30:00', 'NORMAL', 'SALIDA', 'PRESENTE', 'QR', NOW()),
(2, 15, '2025-10-28', '13:30:00', 'NORMAL', 'SALIDA', 'PRESENTE', 'QR', NOW()),
(2, 15, '2025-10-29', '11:30:00', 'ANTICIPADA', 'SALIDA', 'PRESENTE', 'QR', NOW()),
(2, 15, '2025-10-30', '13:30:00', 'NORMAL', 'SALIDA', 'PRESENTE', 'QR', NOW()),
(3, 2, '2025-10-28', '13:30:00', 'NORMAL', 'SALIDA', 'PRESENTE', 'QR', NOW()),
(3, 2, '2025-10-29', '13:30:00', 'NORMAL', 'SALIDA', 'PRESENTE', 'QR', NOW()),
(3, 2, '2025-10-30', '13:30:00', 'NORMAL', 'SALIDA', 'PRESENTE', 'QR', NOW());

-- Agregar observación a salida anticipada
UPDATE asistencias SET observaciones = 'Dolor de estómago' 
WHERE idestudiante = 2 AND fecha = '2025-10-29' AND tipo_salida = 'ANTICIPADA';

-- ========================================
-- VISTAS (TODAS LAS NECESARIAS)
-- ========================================

-- Vista 1: Control Diario
CREATE OR REPLACE VIEW vista_control_diario AS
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
INNER JOIN usuarios u ON e.idusuario = u.id
INNER JOIN matriculas m ON e.idestudiante = m.idestudiante
INNER JOIN grupos g ON m.idgrupo = g.idgrupo
LEFT JOIN asistencias ae ON e.idestudiante = ae.idestudiante AND ae.tipo_registro = 'ENTRADA'
LEFT JOIN asistencias as2 ON e.idestudiante = as2.idestudiante AND as2.tipo_registro = 'SALIDA' AND ae.fecha = as2.fecha
WHERE m.estado = 'ACTIVO'
ORDER BY fecha DESC, u.apellidos;

-- Vista 2: Salidas Anticipadas
CREATE OR REPLACE VIEW vista_salidas_anticipadas AS
SELECT 
    e.idestudiante, e.dni,
    CONCAT(u.apellidos, ', ', u.nombres) as estudiante,
    g.nivel, g.grado, g.seccion,
    a.fecha, a.hora_salida, a.observaciones as motivo
FROM asistencias a
INNER JOIN estudiantes e ON a.idestudiante = e.idestudiante
INNER JOIN usuarios u ON e.idusuario = u.id
INNER JOIN grupos g ON a.idgrupo = g.idgrupo
WHERE a.tipo_registro = 'SALIDA' AND a.tipo_salida = 'ANTICIPADA'
ORDER BY a.fecha DESC;

-- Vista 3: Reporte Completo
CREATE OR REPLACE VIEW vista_reporte_completo AS
SELECT 
    e.idestudiante, e.dni, u.nombres, u.apellidos,
    CONCAT(u.apellidos, ', ', u.nombres) as nombre_completo,
    g.idgrupo, g.nivel, g.grado, g.seccion, g.alectivo,
    ae.fecha,
    DAYNAME(ae.fecha) as dia_semana,
    WEEK(ae.fecha) as semana_numero,
    MONTH(ae.fecha) as mes_numero,
    YEAR(ae.fecha) as anio,
    ae.hora_entrada, ae.estado as estado_entrada,
    as2.hora_salida, as2.tipo_salida,
    as2.observaciones as motivo_salida,
    e.telefono_apoderado,
    CASE 
        WHEN ae.hora_entrada IS NOT NULL AND as2.hora_salida IS NOT NULL THEN 'COMPLETO'
        WHEN ae.hora_entrada IS NOT NULL AND as2.hora_salida IS NULL THEN 'SOLO_ENTRADA'
        WHEN ae.hora_entrada IS NULL THEN 'AUSENTE'
    END as estado_registro
FROM estudiantes e
INNER JOIN usuarios u ON e.idusuario = u.id
INNER JOIN matriculas m ON e.idestudiante = m.idestudiante
INNER JOIN grupos g ON m.idgrupo = g.idgrupo
LEFT JOIN asistencias ae ON e.idestudiante = ae.idestudiante AND ae.tipo_registro = 'ENTRADA'
LEFT JOIN asistencias as2 ON e.idestudiante = as2.idestudiante AND as2.tipo_registro = 'SALIDA' AND ae.fecha = as2.fecha
WHERE m.estado = 'ACTIVO';

-- Vista 4: Estudiantes con Grupos (LA QUE FALTABA)
CREATE OR REPLACE VIEW vista_estudiantes_grupos AS
SELECT 
    e.idestudiante,
    e.dni,
    u.nombres,
    u.apellidos,
    e.codigo_qr,
    e.telefono_apoderado,
    g.idgrupo,
    g.nivel,
    g.grado,
    g.seccion,
    g.alectivo,
    m.estado as estado_matricula,
    m.fecha_matricula
FROM estudiantes e
INNER JOIN usuarios u ON e.idusuario = u.id
INNER JOIN matriculas m ON e.idestudiante = m.idestudiante
INNER JOIN grupos g ON m.idgrupo = g.idgrupo
WHERE m.estado = 'ACTIVO' AND e.activo = 1;

-- ========================================
-- VERIFICACIÓN FINAL
-- ========================================

SELECT '✅ BASE DE DATOS CREADA EXITOSAMENTE CON TODAS LAS VISTAS' as mensaje;

-- Resumen de tablas
SELECT 
    'USUARIOS' as tabla, COUNT(*) as total FROM usuarios
UNION ALL SELECT 'ESTUDIANTES', COUNT(*) FROM estudiantes
UNION ALL SELECT 'GRUPOS', COUNT(*) FROM grupos
UNION ALL SELECT 'MATRICULAS', COUNT(*) FROM matriculas
UNION ALL SELECT 'ASISTENCIAS', COUNT(*) FROM asistencias;

-- Verificar vistas creadas
SELECT 
    'vista_control_diario' as vista, COUNT(*) as registros FROM vista_control_diario
UNION ALL SELECT 'vista_salidas_anticipadas', COUNT(*) FROM vista_salidas_anticipadas
UNION ALL SELECT 'vista_reporte_completo', COUNT(*) FROM vista_reporte_completo
UNION ALL SELECT 'vista_estudiantes_grupos', COUNT(*) FROM vista_estudiantes_grupos;

-- Ver estudiantes con sus grupos
SELECT * FROM vista_estudiantes_grupos ORDER BY nivel, grado, seccion, apellidos;