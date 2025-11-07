# 🎯 CONTROL DE ASISTENCIAS POR CALENDARIZACIÓN

## 📋 Resumen de Mejoras

Se ha implementado un sistema completo de control de asistencias basado en las **Calendarizaciones**, donde cada grupo tiene un turno (Mañana/Tarde/Noche) y horarios específicos que determinan automáticamente:

- ✅ Hora de entrada permitida
- ✅ Hora de salida permitida
- ✅ Días de clase válidos
- ✅ Tolerancia para tardanzas
- ✅ Turno del grupo (automático)

---

## 🔄 Flujo del Sistema

### 1️⃣ Configuración de Calendarización
El administrador crea una calendarización con:
- **Nombre**: "Horario Mañana 2025"
- **Periodo**: 01/03/2025 - 20/12/2025
- **Horario**: 08:00 - 13:00
- **Días**: Lunes, Martes, Miércoles, Jueves, Viernes
- **Tolerancia**: 15 minutos

### 2️⃣ Asignación a Grupo
Al crear/editar un grupo, se asigna la calendarización:
- **Grupo**: 1° A Primaria
- **Calendarización**: Horario Mañana 2025
- **Turno**: MAÑANA (calculado automáticamente según horainicio)

### 3️⃣ Matrícula de Estudiante
Al matricular un estudiante:
- Se vincula al grupo
- Hereda la calendarización del grupo
- Su código QR queda listo para asistencias

### 4️⃣ Registro de Asistencia con QR
Cuando el estudiante escanea su código QR:

**Validaciones automáticas:**
1. ✓ ¿El estudiante tiene matrícula activa?
2. ✓ ¿El grupo tiene calendarización configurada?
3. ✓ ¿Hoy es un día de clases? (valida contra dias_semana)
4. ✓ ¿Está dentro del periodo? (fechainicio - fechafin)

**Si es ENTRADA:**
- Compara hora actual vs (horainicio + tolerancia)
- Si llega antes del límite → **PRESENTE**
- Si llega después del límite → **TARDANZA**

**Si es SALIDA:**
- Registra hora de salida
- Puede ser NORMAL o ANTICIPADA

---

## 🗄️ Cambios en Base de Datos

### Tabla `calendarizaciones`
```sql
CREATE TABLE calendarizaciones (
    idcalendarizacion INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    fechainicio DATE NOT NULL,
    fechafin DATE NOT NULL,
    horainicio TIME NOT NULL,
    horafin TIME NOT NULL,
    dias_semana SET('LUNES', 'MARTES', 'MIERCOLES', 'JUEVES', 'VIERNES', 'SABADO', 'DOMINGO') NOT NULL,
    tolerancia_minutos INT(3) DEFAULT 15,
    activo TINYINT(1) DEFAULT 1,
    created_at DATETIME NULL,
    updated_at DATETIME NULL
);
```

### Tabla `grupos` - Campo NUEVO
```sql
CREATE TABLE grupos (
    ...
    idcalendarizacion INT(11) UNSIGNED NULL,
    turno ENUM('MAÑANA', 'TARDE', 'NOCHE') DEFAULT NULL,  -- ✨ NUEVO
    ...
);
```

**Determinación automática de turno:**
- **MAÑANA**: horainicio entre 06:00 - 11:59
- **TARDE**: horainicio entre 12:00 - 17:59
- **NOCHE**: horainicio entre 18:00 - 05:59

---

## 💻 Cambios en el Código

### 1. GrupoModel.php - Métodos nuevos

```php
/**
 * Determina el turno según la hora de inicio
 */
public function determinarTurno($horainicio)
{
    $hora = (int)substr($horainicio, 0, 2);
    
    if ($hora >= 6 && $hora < 12) return 'MAÑANA';
    elseif ($hora >= 12 && $hora < 18) return 'TARDE';
    else return 'NOCHE';
}

/**
 * Actualiza el turno de un grupo basándose en su calendarización
 */
public function actualizarTurno($idgrupo)
{
    $grupo = $this->getGrupoWithCalendarizacion($idgrupo);
    
    if ($grupo && isset($grupo['horainicio'])) {
        $turno = $this->determinarTurno($grupo['horainicio']);
        return $this->update($idgrupo, ['turno' => $turno]);
    }
    
    return false;
}
```

### 2. AsistenciasController.php - Lógica mejorada

**Consulta con calendarización:**
```php
SELECT e.idestudiante, p.dni, p.nombres, p.apellidos,
       g.nivel, g.grado, g.seccion, g.turno,
       c.horainicio, c.horafin, c.tolerancia_minutos, c.dias_semana
FROM estudiantes e
INNER JOIN personas p ON e.idpersona = p.idpersona
LEFT JOIN matriculas m ON e.idestudiante = m.idestudiante
LEFT JOIN grupos g ON m.idgrupo = g.idgrupo
LEFT JOIN calendarizaciones c ON g.idcalendarizacion = c.idcalendarizacion
WHERE e.codigo_qr = ?
```

**Validación de día:**
```php
// Verificar que hoy sea un día válido según la calendarización
$diaHoy = strtoupper($this->getDiaSemana(date('N')));
$diasPermitidos = explode(',', $estudiante['dias_semana'] ?? '');

if (!in_array($diaHoy, $diasPermitidos)) {
    return ['success' => false, 'message' => "Hoy $diaHoy no es un día de clases"];
}
```

**Cálculo de tardanza:**
```php
// Calcular hora límite usando la tolerancia de la calendarización
$tolerancia = $estudiante['tolerancia_minutos'] ?? 15;
$horaInicio = strtotime($estudiante['horainicio']);
$horaLimite = date('H:i:s', strtotime("+{$tolerancia} minutes", $horaInicio));

// Determinar estado: PRESENTE o TARDANZA
$estado = ($hora_actual <= $horaLimite) ? 'PRESENTE' : 'TARDANZA';
```

---

## 📊 Ejemplos de Uso

### Ejemplo 1: Grupo de Mañana
```sql
-- Crear calendarización
INSERT INTO calendarizaciones (nombre, fechainicio, fechafin, horainicio, horafin, dias_semana, tolerancia_minutos)
VALUES ('Horario Mañana', '2025-03-01', '2025-12-20', '08:00:00', '13:00:00', 'LUNES,MARTES,MIERCOLES,JUEVES,VIERNES', 15);

-- Crear grupo
INSERT INTO grupos (alectivo, nivel, grado, seccion, idcalendarizacion, turno)
VALUES ('2025', 'PRIMARIA', '1', 'A', 1, 'MAÑANA');
```

**Comportamiento al escanear QR:**
- Estudiante escanea a las 08:10 → **PRESENTE** (dentro de tolerancia)
- Estudiante escanea a las 08:20 → **TARDANZA** (fuera de tolerancia)
- Estudiante escanea un domingo → **ERROR: "No es día de clases"**

### Ejemplo 2: Grupo de Tarde
```sql
INSERT INTO calendarizaciones (nombre, fechainicio, fechafin, horainicio, horafin, dias_semana, tolerancia_minutos)
VALUES ('Horario Tarde', '2025-03-01', '2025-12-20', '14:00:00', '18:00:00', 'LUNES,MARTES,MIERCOLES,JUEVES,VIERNES', 10);

INSERT INTO grupos (alectivo, nivel, grado, seccion, idcalendarizacion, turno)
VALUES ('2025', 'SECUNDARIA', '5', 'B', 2, 'TARDE');
```

**Comportamiento:**
- Tolerancia de solo 10 minutos
- Estudiante escanea a las 14:05 → **PRESENTE**
- Estudiante escanea a las 14:15 → **TARDANZA**

---

## 🎨 Respuestas del Sistema

### Entrada Exitosa
```json
{
    "success": true,
    "message": "✓ ENTRADA registrada correctamente",
    "tipo": "ENTRADA",
    "estudiante": {
        "nombres": "Juan Pérez",
        "dni": "12345678",
        "grupo": "PRIMARIA 1A - Turno MAÑANA",
        "hora": "08:10 AM",
        "hora_inicio_clase": "08:00 AM",
        "tolerancia": "15 min",
        "estado": "PRESENTE"
    }
}
```

### Tardanza
```json
{
    "success": true,
    "message": "⏰ TARDANZA registrada correctamente",
    "tipo": "ENTRADA",
    "estudiante": {
        "nombres": "María López",
        "dni": "87654321",
        "grupo": "SECUNDARIA 5B - Turno TARDE",
        "hora": "14:15 PM",
        "hora_inicio_clase": "14:00 PM",
        "tolerancia": "10 min",
        "estado": "TARDANZA"
    }
}
```

### Error - Día no válido
```json
{
    "success": false,
    "message": "Hoy SABADO no es un día de clases según el horario del grupo."
}
```

### Error - Sin calendarización
```json
{
    "success": false,
    "message": "El grupo no tiene un horario configurado. Contacte al administrador."
}
```

---

## 🔧 Migración para Base de Datos Existente

```sql
-- 1. Agregar dias_semana a calendarizaciones
ALTER TABLE calendarizaciones 
ADD COLUMN dias_semana SET('LUNES', 'MARTES', 'MIERCOLES', 'JUEVES', 'VIERNES', 'SABADO', 'DOMINGO') 
NOT NULL DEFAULT 'LUNES,MARTES,MIERCOLES,JUEVES,VIERNES' AFTER horafin;

-- 2. Agregar nombre a calendarizaciones
ALTER TABLE calendarizaciones 
ADD COLUMN nombre VARCHAR(100) NOT NULL DEFAULT 'Horario' AFTER idcalendarizacion;

-- 3. Agregar turno a grupos
ALTER TABLE grupos 
ADD COLUMN turno ENUM('MAÑANA', 'TARDE', 'NOCHE') DEFAULT NULL AFTER idcalendarizacion;

-- 4. Actualizar turno de grupos existentes
UPDATE grupos g
INNER JOIN calendarizaciones c ON g.idcalendarizacion = c.idcalendarizacion
SET g.turno = CASE
    WHEN HOUR(c.horainicio) >= 6 AND HOUR(c.horainicio) < 12 THEN 'MAÑANA'
    WHEN HOUR(c.horainicio) >= 12 AND HOUR(c.horainicio) < 18 THEN 'TARDE'
    ELSE 'NOCHE'
END;

-- 5. Eliminar tabla horarios (ya no necesaria)
DROP TABLE IF EXISTS horarios;
```

**O ejecutar directamente:**
```bash
source c:/laragon/www/Tutoria/database/MIGRACION_CALENDARIZACIONES_CON_DIAS.sql
```

---

## ✅ Ventajas del Nuevo Sistema

| Antes | Ahora |
|-------|-------|
| Hora fija 08:00 para todos | Cada grupo tiene su horario |
| Sin validación de días | Valida días según calendarización |
| Tolerancia fija | Tolerancia configurable |
| Sin concepto de turno | Turno automático (Mañana/Tarde/Noche) |
| Tabla horarios separada | Todo integrado en calendarizaciones |
| Sin control de periodo | Valida fechainicio y fechafin |

---

## 📱 Integración con Matrícula y QR

### Flujo Completo
```
1. ADMIN crea Calendarización
   ↓
2. ADMIN crea Grupo y asigna Calendarización
   ↓ (turno se calcula automáticamente)
3. ADMIN matricula Estudiante en Grupo
   ↓ (código QR se genera con DNI)
4. ESTUDIANTE escanea QR en lector
   ↓
5. SISTEMA valida:
   - ¿Tiene matrícula activa? ✓
   - ¿Grupo tiene calendarización? ✓
   - ¿Hoy es día de clases? ✓
   - ¿Está en periodo válido? ✓
   ↓
6. SISTEMA calcula:
   - Hora límite = horainicio + tolerancia
   - Estado = hora actual ≤ límite ? PRESENTE : TARDANZA
   ↓
7. REGISTRA asistencia automáticamente
```

---

## 🎯 Casos de Uso

### Caso 1: Colegio con 2 turnos
- **Mañana**: 08:00 - 13:00 (Primaria)
- **Tarde**: 14:00 - 18:00 (Secundaria)

**Configuración:**
```sql
-- Calendarización Mañana
INSERT INTO calendarizaciones (nombre, fechainicio, fechafin, horainicio, horafin, dias_semana, tolerancia_minutos)
VALUES ('Turno Mañana', '2025-03-01', '2025-12-20', '08:00:00', '13:00:00', 'LUNES,MARTES,MIERCOLES,JUEVES,VIERNES', 15);

-- Calendarización Tarde  
INSERT INTO calendarizaciones (nombre, fechainicio, fechafin, horainicio, horafin, dias_semana, tolerancia_minutos)
VALUES ('Turno Tarde', '2025-03-01', '2025-12-20', '14:00:00', '18:00:00', 'LUNES,MARTES,MIERCOLES,JUEVES,VIERNES', 10);

-- Grupos de primaria (mañana)
INSERT INTO grupos (alectivo, nivel, grado, seccion, idcalendarizacion, turno)
VALUES ('2025', 'PRIMARIA', '1', 'A', 1, 'MAÑANA');

-- Grupos de secundaria (tarde)
INSERT INTO grupos (alectivo, nivel, grado, seccion, idcalendarizacion, turno)
VALUES ('2025', 'SECUNDARIA', '5', 'A', 2, 'TARDE');
```

### Caso 2: Días especiales
Un grupo que solo asiste Lunes, Miércoles y Viernes:

```sql
INSERT INTO calendarizaciones (nombre, fechainicio, fechafin, horainicio, horafin, dias_semana, tolerancia_minutos)
VALUES ('Horario Interdiario', '2025-03-01', '2025-12-20', '09:00:00', '12:00:00', 'LUNES,MIERCOLES,VIERNES', 20);
```

El sistema **bloqueará automáticamente** el registro de asistencias los martes, jueves, sábados y domingos.

---

## 📝 Checklist de Implementación

- [x] Actualizar tabla `calendarizaciones` (dias_semana, nombre)
- [x] Actualizar tabla `grupos` (turno)
- [x] Actualizar `CalendarizacionModel.php`
- [x] Actualizar `GrupoModel.php` (métodos de turno)
- [x] Actualizar `AsistenciasController.php` (lógica dinámica)
- [x] Script de migración SQL
- [ ] Actualizar vistas de grupos (mostrar turno)
- [ ] Actualizar vistas de asistencias (mostrar horarios)
- [ ] Probar escaneo QR con diferentes turnos
- [ ] Probar validación de días
- [ ] Documentar para usuarios finales

---

## 🚀 Próximos Pasos

1. **Ejecutar migración SQL**
```bash
mysql -u root -p tutoria < c:/laragon/www/Tutoria/database/MIGRACION_CALENDARIZACIONES_CON_DIAS.sql
```

2. **Configurar calendarizaciones** desde el panel admin

3. **Asignar calendarizaciones a grupos existentes**

4. **Probar el sistema de asistencias con código QR**

---

**Sistema actualizado y listo para controlar asistencias por calendarización** ✅

**Fecha:** 2025-11-06  
**Desarrollador:** Sistema Tutoría
