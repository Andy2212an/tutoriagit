# Preguntas de Base de Datos - SQL y Esquema

## 📊 Esquema y Relaciones

### **Pregunta 1: Explica la restricción UNIQUE en la tabla `matriculas`**

**Contexto**: 
```sql
UNIQUE KEY uk_estudiante_grupo (idestudiante, idgrupo)
```

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: Esta restricción **previene que un estudiante se matricule dos veces en el mismo grupo**.

```sql
-- ✅ PERMITIDO
INSERT INTO matriculas (idestudiante, idgrupo, estado) 
VALUES (1, 10, 'ACTIVO');

-- ❌ ERROR: Duplicate entry
INSERT INTO matriculas (idestudiante, idgrupo, estado) 
VALUES (1, 10, 'ACTIVO');

-- ✅ PERMITIDO (diferente grupo)
INSERT INTO matriculas (idestudiante, idgrupo, estado) 
VALUES (1, 11, 'ACTIVO');
```

**Regla de negocio**: Un estudiante puede estar en múltiples grupos, pero no duplicado en el mismo grupo.

**Casos válidos**:
- Estudiante 1 → Grupo 10 (ACTIVO)
- Estudiante 1 → Grupo 11 (ACTIVO)
- Estudiante 2 → Grupo 10 (ACTIVO)

**Caso inválido**:
- Estudiante 1 → Grupo 10 (dos veces)
</details>

---

### **Pregunta 2: ¿Qué pasa si eliminas un grupo que tiene matrículas?**

**Contexto**:
```sql
FOREIGN KEY (idgrupo) REFERENCES grupos(idgrupo) ON DELETE CASCADE
```

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: Se eliminan **en cascada** todas las matrículas y asistencias de ese grupo.

```sql
-- Si eliminas el grupo 10
DELETE FROM grupos WHERE idgrupo = 10;

-- Automáticamente se eliminan:
-- - Todas las filas en matriculas donde idgrupo = 10
-- - Todas las filas en asistencias donde idgrupo = 10
```

**ON DELETE CASCADE** significa: "Si eliminas el padre, elimina los hijos"

**Efecto en código**:
```php
// Al eliminar grupo
$this->db->table('grupos')->where('idgrupo', 10)->delete();

// No necesitas eliminar manualmente:
// - matriculas (se eliminan automáticamente)
// - asistencias (se eliminan automáticamente)
```

**Precaución**: ⚠️ No elimines grupos con datos históricos importantes
</details>

---

### **Pregunta 3: ¿Por qué `asistencias` tiene dos registros por estudiante por día?**

**Contexto**: Campo `tipo_registro ENUM('ENTRADA', 'SALIDA')`

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: Para registrar **entrada Y salida por separado**.

```sql
-- Registro 1: ENTRADA (07:30 AM)
INSERT INTO asistencias (idestudiante, idgrupo, fecha, hora_entrada, tipo_registro, estado)
VALUES (1, 5, '2025-11-07', '07:30:00', 'ENTRADA', 'PRESENTE');

-- Registro 2: SALIDA (13:30 PM)
INSERT INTO asistencias (idestudiante, idgrupo, fecha, hora_salida, tipo_registro, tipo_salida)
VALUES (1, 5, '2025-11-07', '13:30:00', 'SALIDA', 'NORMAL');
```

**Restricción única**:
```sql
UNIQUE KEY uk_asistencia_diaria_tipo (idestudiante, idgrupo, fecha, tipo_registro)
```
Previene duplicar entrada o salida del mismo día.

**Beneficios**:
- ✅ Registrar entrada a las 7:30 AM
- ✅ Registrar salida a las 1:30 PM (o anticipada)
- ✅ Separar estado de entrada (PRESENTE/TARDANZA) de tipo de salida (NORMAL/ANTICIPADA)

**Consulta para ver completo**:
```sql
SELECT 
    e.nombres,
    ae.fecha,
    ae.hora_entrada,
    ae.estado as estado_entrada,
    as2.hora_salida,
    as2.tipo_salida
FROM asistencias ae
LEFT JOIN asistencias as2 ON ae.idestudiante = as2.idestudiante 
    AND ae.fecha = as2.fecha 
    AND as2.tipo_registro = 'SALIDA'
JOIN estudiantes e ON e.idestudiante = ae.idestudiante
WHERE ae.tipo_registro = 'ENTRADA';
```
</details>

---

## 🔍 Consultas SQL

### **Pregunta 4: Escribe una consulta para obtener estudiantes con sus grupos**

**Contexto**: Vista `vista_estudiantes_grupos`

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**:
```sql
SELECT 
    e.idestudiante,
    e.dni,
    u.nombres,
    u.apellidos,
    g.idgrupo,
    g.nivel,
    g.grado,
    g.seccion,
    g.alectivo,
    m.estado as estado_matricula
FROM estudiantes e
INNER JOIN usuarios u ON u.id = e.idusuario
INNER JOIN matriculas m ON m.idestudiante = e.idestudiante
INNER JOIN grupos g ON g.idgrupo = m.idgrupo
WHERE m.estado = 'ACTIVO' 
  AND e.activo = 1
ORDER BY g.nivel, g.grado, g.seccion, u.apellidos;
```

**En el código PHP**:
```php
$query = $this->db->table('estudiantes e')
                  ->select('e.idestudiante, e.dni, u.nombres, u.apellidos,
                           g.nivel, g.grado, g.seccion, m.estado')
                  ->join('usuarios u', 'u.id = e.idusuario')
                  ->join('matriculas m', 'm.idestudiante = e.idestudiante')
                  ->join('grupos g', 'g.idgrupo = m.idgrupo')
                  ->where('m.estado', 'ACTIVO')
                  ->where('e.activo', 1)
                  ->get();
```

**Resultado esperado**:
```
| dni      | nombres | apellidos | nivel      | grado | seccion |
|----------|---------|-----------|------------|-------|---------|
| 6666666  | Juan    | CABANA    | PRIMARIA   | 1     | A       |
| 77777777 | Maria   | GARCIA    | SECUNDARIA | 3     | B       |
```
</details>

---

### **Pregunta 5: ¿Cómo contar el total de estudiantes matriculados por grupo?**

**Contexto**: Verificar cupo disponible

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**:
```sql
SELECT 
    g.idgrupo,
    g.nivel,
    g.grado,
    g.seccion,
    g.capacidad,
    COUNT(m.idmatricula) as total_matriculados,
    (g.capacidad - COUNT(m.idmatricula)) as cupo_disponible
FROM grupos g
LEFT JOIN matriculas m ON m.idgrupo = g.idgrupo AND m.estado = 'ACTIVO'
WHERE g.activo = 1
GROUP BY g.idgrupo
ORDER BY g.nivel, g.grado, g.seccion;
```

**En código PHP**:
```php
public function contarEstudiantes($idgrupo)
{
    return $this->db->table('matriculas')
                    ->where('idgrupo', $idgrupo)
                    ->where('estado', 'ACTIVO')
                    ->countAllResults();
}

public function tieneCupo($idgrupo)
{
    $grupo = $this->find($idgrupo);
    $matriculados = $this->contarEstudiantes($idgrupo);
    
    return $matriculados < $grupo['capacidad'];
}
```

**Resultado**:
```
| grupo       | capacidad | matriculados | disponible |
|-------------|-----------|--------------|------------|
| PRIMARIA 1A | 30        | 25           | 5          |
| PRIMARIA 1B | 30        | 30           | 0          |
```
</details>

---

### **Pregunta 6: Consulta SQL para obtener asistencias del último mes**

**Contexto**: Reporte mensual de asistencias

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**:
```sql
SELECT 
    e.dni,
    CONCAT(u.apellidos, ', ', u.nombres) as estudiante,
    g.nivel,
    g.grado,
    g.seccion,
    a.fecha,
    a.hora_entrada,
    a.estado,
    CASE 
        WHEN a.estado = 'PRESENTE' THEN 1
        WHEN a.estado = 'TARDANZA' THEN 1
        ELSE 0
    END as asistio
FROM asistencias a
INNER JOIN estudiantes e ON e.idestudiante = a.idestudiante
INNER JOIN usuarios u ON u.id = e.idusuario
INNER JOIN grupos g ON g.idgrupo = a.idgrupo
WHERE a.fecha >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)
  AND a.tipo_registro = 'ENTRADA'
ORDER BY a.fecha DESC, u.apellidos;
```

**Con estadísticas por estudiante**:
```sql
SELECT 
    e.idestudiante,
    u.nombres,
    u.apellidos,
    COUNT(CASE WHEN a.estado = 'PRESENTE' THEN 1 END) as presentes,
    COUNT(CASE WHEN a.estado = 'TARDANZA' THEN 1 END) as tardanzas,
    COUNT(CASE WHEN a.estado = 'AUSENTE' THEN 1 END) as ausentes,
    COUNT(CASE WHEN a.estado = 'JUSTIFICADO' THEN 1 END) as justificados,
    COUNT(*) as total,
    ROUND((COUNT(CASE WHEN a.estado IN ('PRESENTE', 'TARDANZA') THEN 1 END) / COUNT(*)) * 100, 2) as porcentaje_asistencia
FROM asistencias a
INNER JOIN estudiantes e ON e.idestudiante = a.idestudiante
INNER JOIN usuarios u ON u.id = e.idusuario
WHERE a.fecha >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)
  AND a.tipo_registro = 'ENTRADA'
GROUP BY e.idestudiante, u.nombres, u.apellidos
ORDER BY porcentaje_asistencia DESC;
```
</details>

---

## 🎯 Vistas de Base de Datos

### **Pregunta 7: ¿Para qué sirve la vista `vista_control_diario`?**

**Contexto**: Vistas pre-creadas en `tutoria.sql`

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: Simplifica consultas complejas de control diario, combinando entrada y salida en una sola fila.

**Definición de la vista**:
```sql
CREATE OR REPLACE VIEW vista_control_diario AS
SELECT 
    e.idestudiante,
    e.dni,
    u.nombres,
    u.apellidos,
    g.nivel,
    g.grado,
    g.seccion,
    DATE(COALESCE(ae.fecha, as2.fecha)) as fecha,
    ae.hora_entrada,
    ae.estado as estado_entrada,
    as2.hora_salida,
    as2.tipo_salida,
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
LEFT JOIN asistencias ae ON e.idestudiante = ae.idestudiante 
    AND ae.tipo_registro = 'ENTRADA'
LEFT JOIN asistencias as2 ON e.idestudiante = as2.idestudiante 
    AND as2.tipo_registro = 'SALIDA' 
    AND ae.fecha = as2.fecha
WHERE m.estado = 'ACTIVO';
```

**Uso simplificado**:
```php
// En lugar de hacer joins complejos, solo:
$query = $this->db->table('vista_control_diario')
                  ->where('fecha', date('Y-m-d'))
                  ->where('nivel', 'PRIMARIA')
                  ->get();
```

**Beneficios**:
- ✅ Combina entrada y salida en una fila
- ✅ Calcula estado_registro automáticamente
- ✅ Simplifica código de controladores
- ✅ Consultas más rápidas (si se indexa)
</details>

---

### **Pregunta 8: ¿Cuándo usar LEFT JOIN vs INNER JOIN?**

**Contexto**: Consultas con relaciones opcionales

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**:

**INNER JOIN**: Solo registros que tienen match en ambas tablas
```sql
-- Solo estudiantes QUE TIENEN asistencia registrada
SELECT e.nombres, a.fecha
FROM estudiantes e
INNER JOIN asistencias a ON a.idestudiante = e.idestudiante;
```
**Resultado**: Si un estudiante no tiene asistencia, NO aparece

---

**LEFT JOIN**: Todos los registros de la tabla izquierda, con o sin match
```sql
-- TODOS los estudiantes, tengan o no asistencia
SELECT e.nombres, a.fecha
FROM estudiantes e
LEFT JOIN asistencias a ON a.idestudiante = e.idestudiante;
```
**Resultado**: Si un estudiante no tiene asistencia, aparece con `a.fecha = NULL`

---

**Ejemplo práctico del proyecto**:
```php
// Obtener TODOS los estudiantes de un grupo para registrar asistencia
// Incluso los que NO tienen asistencia aún registrada
$query = $this->db->table('matriculas m')
                  ->select('e.*, u.nombres, a.estado')
                  ->join('estudiantes e', 'e.idestudiante = m.idestudiante')
                  ->join('usuarios u', 'u.id = e.idusuario')
                  ->join('asistencias a', "a.idestudiante = e.idestudiante 
                                           AND a.fecha = '$fecha'", 'left') // LEFT JOIN
                  ->where('m.idgrupo', $idgrupo)
                  ->get();
```

**Regla**: Usa **LEFT JOIN** cuando la relación es opcional (puede o no existir)
</details>

---

## 🔢 Índices y Optimización

### **Pregunta 9: ¿Por qué hay índices en `dni` y `codigo_qr`?**

**Contexto**:
```sql
KEY idx_dni (dni),
KEY idx_codigo_qr (codigo_qr)
```

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: Para **optimizar búsquedas frecuentes** por estos campos.

**Consultas típicas que se benefician**:
```sql
-- Búsqueda por DNI (al registrar estudiante)
SELECT * FROM estudiantes WHERE dni = '12345678';

-- Búsqueda por QR (al registrar asistencia con QR)
SELECT * FROM estudiantes WHERE codigo_qr = '12345678';
```

**Sin índice**: La BD debe revisar **todas las filas** (Table Scan)
**Con índice**: La BD usa estructura de árbol, búsqueda en O(log n)

**Impacto**:
```
Sin índice: 10,000 estudiantes → ~10,000 comparaciones
Con índice: 10,000 estudiantes → ~13 comparaciones (log₂ 10,000)
```

**Otros índices importantes**:
```sql
KEY idx_fecha (fecha)          -- Búsquedas por fecha en asistencias
KEY idx_activo (activo)        -- Filtrar solo registros activos
KEY idx_nivelacceso (nivelacceso) -- Filtrar usuarios por rol
```

**Código que se beneficia**:
```php
// Búsqueda por DNI en importación masiva
$estudiante = $this->db->table('estudiantes')
                       ->where('dni', $dni) // Usa índice
                       ->get()
                       ->getRowArray();
```
</details>

---

### **Pregunta 10: ¿Qué es una transacción y cuándo usarla?**

**Contexto**: Operaciones múltiples que deben ser atómicas

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: Una **transacción** agrupa múltiples operaciones SQL que deben ejecutarse completamente o no ejecutarse.

**Ejemplo en el proyecto** (crear estudiante):
```php
$this->db->transStart(); // Iniciar transacción

// 1. Crear usuario
$this->usuarioModel->insert([
    'nombres'     => 'Juan',
    'apellidos'   => 'Pérez',
    'nomusuario'  => '12345678',
    'claveacceso' => '12345678',
    'nivelacceso' => 'ESTUDIANTE'
]);
$idusuario = $this->usuarioModel->getInsertID();

// 2. Crear estudiante
$this->db->table('estudiantes')->insert([
    'idusuario'  => $idusuario,
    'dni'        => '12345678',
    'codigo_qr'  => '12345678',
    'activo'     => 1
]);

$this->db->transComplete(); // Finalizar transacción

if ($this->db->transStatus() === false) {
    // Si algo falló, TODO se revierte (ROLLBACK)
    return redirect()->back()->with('error', 'Error al crear');
}

// Si todo bien, se confirma (COMMIT)
return redirect()->to('/admin/estudiantes')->with('success', 'Creado');
```

**¿Por qué?**
- Si crear `usuario` funciona pero crear `estudiante` falla
- Sin transacción: Quedas con usuario "huérfano"
- Con transacción: Se revierten ambas operaciones

**Cuándo usar**:
- ✅ Crear estudiante (usuario + estudiante)
- ✅ Trasladar estudiante (cambiar matrícula + crear nueva)
- ✅ Eliminar grupo (eliminar relacionados)
- ✅ Importación masiva (todo o nada)

**SQL equivalente**:
```sql
START TRANSACTION;

INSERT INTO usuarios (...) VALUES (...);
INSERT INTO estudiantes (...) VALUES (...);

COMMIT;  -- Si todo bien
-- o
ROLLBACK; -- Si hubo error
```
</details>

---

## 🎲 Datos Iniciales

### **Pregunta 11: ¿Qué datos incluye la instalación inicial?**

**Contexto**: Contenido de `tutoria.sql`

<details>
<summary>💡 Ver Respuesta</summary>

**Respuesta**: La instalación incluye datos mínimos para empezar:

**1. Usuario Admin**:
```sql
INSERT INTO usuarios (apellidos, nombres, nomusuario, claveacceso, nivelacceso) 
VALUES ('Admin', '22', 'admin22', '$2y$10$...hash...', 'ADMIN');
```
- Usuario: `admin22`
- Contraseña: `password`

**2. Carrusel (3 items)**:
```sql
INSERT INTO carrusel (tipo_rol, titulo, descripcion, imagen) VALUES
('ESTUDIANTE', 'Estudiante', 'Accede a tus cursos...', 'assets/img/estudiante.png'),
('DOCENTE', 'Docente', 'Administra tus clases...', 'assets/img/docente.png'),
('ADMIN', 'Administrador', 'Gestiona toda la plataforma...', 'assets/img/administrador.png');
```

**3. Calendarización (1 año lectivo)**:
```sql
INSERT INTO calendarizaciones (nombre, fechainicio, fechafin, horainicio, horafin) 
VALUES ('Año Lectivo 2025', '2025-03-01', '2025-12-15', '07:30:00', '13:30:00');
```

**4. Grupos (22 grupos)**:
- 12 grupos de PRIMARIA (1A, 1B, 2A, 2B... 6A, 6B)
- 10 grupos de SECUNDARIA (1A, 1B, 2A, 2B... 5A, 5B)

**5. Estudiantes de ejemplo (5)**:
```sql
INSERT INTO usuarios (apellidos, nombres, nomusuario, nivelacceso) VALUES
('CABANA OCHOA', 'Juan Carlos', 'juan.cabana', 'ESTUDIANTE'),
('CABANA OCHOA', 'ANGEL CAVIR', 'angel.cabana', 'ESTUDIANTE'),
-- ... más estudiantes
```

**6. Matrículas de ejemplo (5)**
**7. Asistencias de ejemplo (27 registros)**

**Total**:
- 1 admin
- 5 estudiantes ejemplo
- 22 grupos
- 1 calendarización
- 27 asistencias muestra
</details>

---

**Total de Preguntas**: 11  
**Nivel**: ⭐⭐ Intermedio  
**Siguiente**: [03_PREGUNTAS_MODELOS.md](03_PREGUNTAS_MODELOS.md)
