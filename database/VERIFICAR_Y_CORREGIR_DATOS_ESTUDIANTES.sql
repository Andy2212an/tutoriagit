-- ========================================
-- SCRIPT PARA VERIFICAR Y CORREGIR DATOS
-- DE ESTUDIANTES CON INFORMACIÓN INCORRECTA
-- ========================================

USE tutoria;

-- ========================================
-- 1. VERIFICAR DATOS ACTUALES
-- ========================================
SELECT 
    'DATOS ACTUALES DE ESTUDIANTES' as info;

SELECT 
    e.idestudiante,
    p.dni,
    p.apellidos,
    p.nombres,
    p.fecha_nacimiento,
    e.codigo_qr,
    g.alectivo,
    g.nivel,
    g.grado,
    g.seccion
FROM estudiantes e
INNER JOIN personas p ON e.idpersona = p.idpersona
LEFT JOIN matriculas m ON e.idestudiante = m.idestudiante
LEFT JOIN grupos g ON m.idgrupo = g.idgrupo
WHERE e.activo = 1;

-- ========================================
-- 2. IDENTIFICAR DATOS PROBLEMÁTICOS
-- ========================================
SELECT 
    'ESTUDIANTES CON DATOS SOSPECHOSOS' as info;

-- DNI con más de 8 dígitos o caracteres extraños
SELECT 
    e.idestudiante,
    p.dni,
    p.apellidos,
    p.nombres,
    'DNI sospechoso' as problema
FROM estudiantes e
INNER JOIN personas p ON e.idpersona = p.idpersona
WHERE LENGTH(p.dni) > 8 OR p.dni REGEXP '[^0-9]'
    AND e.activo = 1;

-- Códigos QR con formato incorrecto
SELECT 
    e.idestudiante,
    e.codigo_qr,
    p.dni,
    p.apellidos,
    'Código QR no coincide con DNI' as problema
FROM estudiantes e
INNER JOIN personas p ON e.idpersona = p.idpersona
WHERE e.codigo_qr != p.dni 
    AND e.activo = 1;

-- Año lectivo incorrecto
SELECT 
    g.idgrupo,
    g.alectivo,
    g.nivel,
    g.grado,
    g.seccion,
    'Año lectivo sospechoso' as problema
FROM grupos g
WHERE g.alectivo NOT REGEXP '^[0-9]{4}$' OR g.alectivo < '2020'
    AND g.activo = 1;

-- ========================================
-- 3. CORRECCIONES RECOMENDADAS
-- ========================================

-- OPCIÓN A: Si el estudiante con idmatricula=1 tiene datos incorrectos
-- Reemplaza estos valores con datos reales:

-- Ejemplo de corrección para estudiante específico:
/*
UPDATE personas p
INNER JOIN estudiantes e ON p.idpersona = e.idpersona
INNER JOIN matriculas m ON e.idestudiante = m.idestudiante
SET 
    p.dni = '12345678',           -- DNI real del estudiante
    p.apellidos = 'GOMEZ PEREZ',  -- Apellidos reales
    p.nombres = 'JUAN CARLOS',    -- Nombres reales
    e.codigo_qr = '12345678'      -- Igual al DNI
WHERE m.idmatricula = 1;
*/

-- OPCIÓN B: Corregir año lectivo en grupos
-- UPDATE grupos SET alectivo = '2025' WHERE alectivo = '333';

-- OPCIÓN C: Sincronizar todos los códigos QR con DNI
UPDATE estudiantes e
INNER JOIN personas p ON e.idpersona = p.idpersona
SET e.codigo_qr = p.dni
WHERE e.codigo_qr != p.dni;

-- ========================================
-- 4. ELIMINAR DATOS DE PRUEBA INCORRECTOS
-- ========================================

-- Si quieres eliminar completamente estudiantes con datos inválidos:
/*
DELETE m FROM matriculas m
INNER JOIN estudiantes e ON m.idestudiante = e.idestudiante
INNER JOIN personas p ON e.idpersona = p.idpersona
WHERE LENGTH(p.dni) > 8 OR p.dni REGEXP '[^0-9]';

DELETE e FROM estudiantes e
INNER JOIN personas p ON e.idpersona = p.idpersona
WHERE LENGTH(p.dni) > 8 OR p.dni REGEXP '[^0-9]';

DELETE FROM personas 
WHERE LENGTH(dni) > 8 OR dni REGEXP '[^0-9]';
*/

-- ========================================
-- 5. VERIFICAR DESPUÉS DE CORRECCIONES
-- ========================================
SELECT 
    'DATOS DESPUÉS DE CORRECCIONES' as info;

SELECT 
    e.idestudiante,
    p.dni,
    p.apellidos,
    p.nombres,
    e.codigo_qr,
    g.alectivo,
    CONCAT(g.grado, '° ', g.nivel, ' - Sección ', g.seccion) as aula
FROM estudiantes e
INNER JOIN personas p ON e.idpersona = p.idpersona
LEFT JOIN matriculas m ON e.idestudiante = m.idestudiante
LEFT JOIN grupos g ON m.idgrupo = g.idgrupo
WHERE e.activo = 1
ORDER BY p.apellidos;

-- ========================================
-- INSTRUCCIONES:
-- ========================================
-- 1. Ejecutar las secciones 1 y 2 para ver qué datos están mal
-- 2. Descomentar y modificar las correcciones necesarias
-- 3. Ejecutar la sección 5 para verificar
-- 4. Volver a generar el carnet
-- ========================================
