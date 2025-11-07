# CAMBIOS REALIZADOS EN CALENDARIZACIONES

## 📋 Resumen
Se ha modificado el módulo de Calendarizaciones para incluir selección múltiple de días de la semana, eliminando la necesidad del módulo de Horarios.

---

## 🗄️ Cambios en Base de Datos

### Tabla `calendarizaciones`
**Archivo:** `database/tutoria_ACTUALIZADO_2025.sql`

**Campos agregados:**
- ✅ `nombre` VARCHAR(100) - Nombre descriptivo de la calendarización
- ✅ `dias_semana` SET('LUNES','MARTES','MIERCOLES','JUEVES','VIERNES','SABADO','DOMINGO') - Días activos (selección múltiple)
- ✅ `tolerancia_minutos` INT(3) - Ya existía, valor por defecto: 15

**Estructura actual:**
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
    updated_at DATETIME NULL,
    KEY idx_activo (activo)
);
```

### Tabla `horarios` 
**❌ ELIMINADA** - Ya no es necesaria porque los días se gestionan directamente en `calendarizaciones`

---

## 💻 Cambios en el Código

### 1. Modelo: `CalendarizacionModel.php`
**Ubicación:** `app/Models/CalendarizacionModel.php`

**Campos permitidos actualizados:**
```php
protected $allowedFields = [
    'nombre',
    'fechainicio',
    'fechafin',
    'horainicio',
    'horafin',
    'dias_semana',        // NUEVO
    'tolerancia_minutos',
    'activo'
];
```

**Validaciones agregadas:**
```php
protected $validationRules = [
    'nombre' => 'required|max_length[100]',      // NUEVO
    'fechainicio' => 'required|valid_date',
    'fechafin' => 'required|valid_date',
    'horainicio' => 'required',
    'horafin' => 'required',
    'dias_semana' => 'required'                   // NUEVO
];
```

### 2. Controlador: `CalendarizacionController.php`
**Ubicación:** `app/Controllers/CalendarizacionController.php`

**Métodos actualizados:**
- `store()` - Ahora procesa el campo `dias_semana` como array y lo convierte a string separado por comas
- `update()` - Misma funcionalidad que store()

**Procesamiento de días:**
```php
// Procesar días de la semana (puede ser array o string)
$diasSemana = $this->request->getPost('dias_semana');
if (is_array($diasSemana)) {
    $diasSemana = implode(',', $diasSemana);
}
```

### 3. Vistas Actualizadas

#### a) `create.php` - Formulario de Creación
**Ubicación:** `app/Views/admin/calendarizaciones/create.php`

**Nuevos campos agregados:**
- Campo `nombre` (text input)
- Selector de días de la semana (checkboxes múltiples)
- Campo `tolerancia_minutos` (number input)

**Ejemplo del selector de días:**
```php
<label class="form-label">Días de la Semana <span class="text-danger">*</span></label>
<div class="d-flex flex-wrap gap-3">
    <?php 
    $dias = ['LUNES', 'MARTES', 'MIERCOLES', 'JUEVES', 'VIERNES', 'SABADO', 'DOMINGO'];
    foreach($dias as $dia): ?>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="dias_semana[]" value="<?= $dia ?>">
        <label class="form-check-label"><?= ucfirst(strtolower($dia)) ?></label>
    </div>
    <?php endforeach; ?>
</div>
```

#### b) `edit.php` - Formulario de Edición
**Ubicación:** `app/Views/admin/calendarizaciones/edit.php`

**Mismos campos que create.php, pero con valores prellenados:**
```php
<?php 
$diasSeleccionados = isset($calendarizacion['dias_semana']) ? explode(',', $calendarizacion['dias_semana']) : [];
foreach($dias as $dia): 
    $checked = in_array($dia, $diasSeleccionados) ? 'checked' : '';
?>
```

#### c) `index.php` - Lista de Calendarizaciones
**Ubicación:** `app/Views/admin/calendarizaciones/index.php`

**Columnas reorganizadas:**
- ID
- Nombre (nuevo)
- Periodo (Fecha inicio - Fecha fin)
- Horario (Hora inicio - Hora fin)
- **Días de la Semana** (nuevo - con badges)
- Tolerancia (nuevo)
- Acciones

**Visualización de días con badges:**
```php
<?php 
$dias = explode(',', $cal['dias_semana']);
$diasCortos = ['LUNES' => 'Lun', 'MARTES' => 'Mar', 'MIERCOLES' => 'Mié', ...];
foreach($dias as $dia): ?>
    <span class="badge bg-primary me-1"><?= $diasCortos[$dia] ?></span>
<?php endforeach; ?>
```

---

## 🗑️ Archivos que Puedes Eliminar

### Módulo de Horarios (ya no necesario):
1. **Controlador:** `app/Controllers/Admin/HorariosController.php`
2. **Vistas:**
   - `app/Views/admin/horarios/index.php`
   - `app/Views/admin/horarios/create.php`
   - `app/Views/admin/horarios/edit.php`
3. **Documentación:**
   - `GUIA_HORARIOS_POR_NIVEL.md`
   - `database/MEJORA_HORARIOS_POR_NIVEL.sql`
   - `docs/classes/App-Controllers-Admin-HorariosController.html`
   - `docs/files/app-controllers-admin-horarioscontroller.html`

---

## 🚀 Instrucciones de Implementación

### 1. Actualizar la Base de Datos
```sql
-- Ejecutar en HeidiSQL o tu gestor MySQL:

-- 1. Agregar el campo dias_semana a la tabla existente
ALTER TABLE calendarizaciones 
ADD COLUMN dias_semana SET('LUNES', 'MARTES', 'MIERCOLES', 'JUEVES', 'VIERNES', 'SABADO', 'DOMINGO') NOT NULL AFTER horafin;

-- 2. Agregar el campo nombre (si no existe)
ALTER TABLE calendarizaciones 
ADD COLUMN nombre VARCHAR(100) NOT NULL AFTER idcalendarizacion;

-- 3. Eliminar la tabla horarios (si existe)
DROP TABLE IF EXISTS horarios;
```

### 2. Actualizar Registros Existentes (Opcional)
Si ya tienes calendarizaciones, debes asignarles valores:
```sql
-- Asignar días de Lunes a Viernes por defecto
UPDATE calendarizaciones 
SET dias_semana = 'LUNES,MARTES,MIERCOLES,JUEVES,VIERNES',
    nombre = CONCAT('Horario ', idcalendarizacion)
WHERE nombre IS NULL OR nombre = '';
```

### 3. Eliminar Referencias a Horarios
- Eliminar el enlace del menú lateral (sidebar) que apunta a `/admin/horarios`
- Eliminar la ruta en `app/Config/Routes.php` relacionada con horarios

---

## 📊 Ventajas del Nuevo Sistema

1. ✅ **Simplicidad:** Un solo lugar para gestionar fechas, horas Y días de la semana
2. ✅ **Flexibilidad:** Se pueden seleccionar múltiples días (ej: Lunes, Miércoles, Viernes)
3. ✅ **Menos tablas:** Eliminación de la tabla `horarios`, reduciendo complejidad
4. ✅ **Mejor UX:** Interfaz más intuitiva con checkboxes visuales
5. ✅ **Vista mejorada:** Badges coloridos para mostrar los días seleccionados

---

## 🎯 Ejemplo de Uso

### Crear una calendarización:
- **Nombre:** "Horario Regular 2025"
- **Periodo:** 01/03/2025 - 20/12/2025
- **Horario:** 08:00 - 13:00
- **Días:** ☑️ Lunes ☑️ Martes ☑️ Miércoles ☑️ Jueves ☑️ Viernes
- **Tolerancia:** 15 minutos

### Resultado en BD:
```
nombre: "Horario Regular 2025"
fechainicio: 2025-03-01
fechafin: 2025-12-20
horainicio: 08:00:00
horafin: 13:00:00
dias_semana: LUNES,MARTES,MIERCOLES,JUEVES,VIERNES
tolerancia_minutos: 15
```

---

## ✅ Estado de Implementación

- [x] Base de datos actualizada (SQL)
- [x] Modelo actualizado
- [x] Controlador actualizado
- [x] Vista create.php actualizada
- [x] Vista edit.php actualizada
- [x] Vista index.php actualizada
- [ ] Actualizar base de datos en servidor (ejecutar ALTER TABLE)
- [ ] Eliminar módulo de horarios
- [ ] Actualizar menú de navegación
- [ ] Probar funcionalidad completa

---

## 📝 Notas Adicionales

- El campo `dias_semana` es tipo SET en MySQL, lo que permite almacenar múltiples valores eficientemente
- Los valores se almacenan como: `LUNES,MARTES,MIERCOLES` (sin espacios)
- En el código PHP se manejan como arrays para facilitar el procesamiento
- Los badges en la vista usan abreviaturas: Lun, Mar, Mié, Jue, Vie, Sáb, Dom

---

**Fecha de cambios:** 2025-11-06
**Desarrollador:** Sistema Tutoria
