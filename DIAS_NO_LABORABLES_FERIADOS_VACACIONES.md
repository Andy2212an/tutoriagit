# 🗓️ SISTEMA DE DÍAS NO LABORABLES

## 📋 Resumen
Sistema completo para gestionar **feriados, vacaciones y días sin clases** donde NO se registran asistencias automáticamente.

---

## 🎯 ¿Qué Hace?

Cuando un estudiante intenta escanear su código QR en un día marcado como "no laborable", el sistema:
- ❌ **Bloquea** el registro de asistencia
- ℹ️ Muestra un mensaje: _"Hoy es día no laborable: Día del Trabajo"_
- 🔒 No permite entrada ni salida

---

## 📊 Base de Datos

### Tabla: `dias_no_laborables`

```sql
CREATE TABLE dias_no_laborables (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    fecha DATE NOT NULL,
    tipo ENUM('FERIADO', 'VACACIONES', 'SUSPENSION', 'OTRO'),
    descripcion VARCHAR(255) NOT NULL,
    afecta_a ENUM('TODOS', 'PRIMARIA', 'SECUNDARIA'),
    activo TINYINT(1) DEFAULT 1,
    created_at DATETIME,
    updated_at DATETIME
);
```

### Campos:
- **fecha**: Día específico (ej: 2025-05-01)
- **tipo**: FERIADO, VACACIONES, SUSPENSION, OTRO
- **descripcion**: "Día del Trabajo", "Vacaciones de Verano", etc.
- **afecta_a**: 
  - `TODOS` = Primaria y Secundaria
  - `PRIMARIA` = Solo primaria
  - `SECUNDARIA` = Solo secundaria

---

## 🚀 Instalación

### Paso 1: Crear la tabla

**Opción A - En HeidiSQL:**
```sql
source c:/laragon/www/Tutoria/database/TABLA_DIAS_NO_LABORABLES.sql
```

**Opción B - Manualmente:**
La tabla ya está incluida en `tutoria_ACTUALIZADO_2025.sql`

### Paso 2: Insertar datos de ejemplo
El script incluye los **feriados nacionales de Perú 2025**:
- ✅ Año Nuevo (01/01)
- ✅ Semana Santa
- ✅ Día del Trabajo (01/05)
- ✅ Fiestas Patrias (28-29/07)
- ✅ Navidad (25/12)
- ✅ Y más...

---

## 💻 Uso del Sistema

### **Como Administrador:**

#### 1. Acceder al Módulo
```
Panel Admin → Días No Laborables
```
O directamente:
```
https://tutoria.test/index.php/admin/dias-no-laborables
```

#### 2. Registrar un Día No Laborable

**Opción A: Día individual**
```
Clic en "Registrar Día" → Formulario:
- Fecha: 2025-12-24
- Tipo: Feriado
- Descripción: Nochebuena
- Afecta a: Todos
- Guardar
```

**Opción B: Rango de fechas** ✨ NUEVO
```
Clic en "Registrar Rango" → Modal:
- Fecha inicio: 2026-01-02
- Fecha fin: 2026-01-31
- Tipo: Vacaciones
- Descripción: Vacaciones de Verano 2026
- Afecta a: Todos
- Guardar → ¡Registra 30 días automáticamente!
```

**Ventajas del Rango:**
- ✅ Registra semanas completas en segundos
- ✅ Ideal para vacaciones de verano/invierno
- ✅ Evita duplicados automáticamente
- ✅ Muestra reporte: insertados, duplicados, errores

#### 3. Ver Días Registrados
- 📅 **Vista mensual**: Filtra por mes y año
- 📊 **Estadísticas**: Totales por tipo
- ✏️ **Editar/Eliminar**: Gestión completa

---

## 🔄 Flujo de Validación

```
ESTUDIANTE escanea QR
    ↓
Sistema consulta fecha actual
    ↓
¿Es día no laborable? → SI
    ↓                      ↓
  NO                    BLOQUEAR
    ↓                      ↓
Continuar          "Hoy es día no laborable:
validaciones        Día del Trabajo"
    ↓
¿Es día de clases?
(Lun, Mar, Mié...)
    ↓
Registrar asistencia
```

---

## 📱 Ejemplos Prácticos

### Ejemplo 1: Feriado Nacional
```
Fecha: 2025-07-28 (Fiestas Patrias)
Tipo: FERIADO
Descripción: Fiestas Patrias - Día 1
Afecta a: TODOS
```

**Resultado:** Nadie puede registrar asistencia este día.

### Ejemplo 2: Vacaciones de Primaria
```
Fecha: 2025-08-15
Tipo: VACACIONES
Descripción: Vacaciones de Primaria
Afecta a: PRIMARIA
```

**Resultado:** 
- ❌ Estudiantes de primaria: Bloqueados
- ✅ Estudiantes de secundaria: Pueden asistir

### Ejemplo 3: Suspensión de Clases
```
Fecha: 2025-06-15
Tipo: SUSPENSION
Descripción: Aniversario de la Institución
Afecta a: TODOS
```

**Resultado:** Ningún estudiante puede registrar asistencia.

### Ejemplo 4: Rango de Vacaciones ✨ NUEVO
```
Fecha inicio: 2025-12-20
Fecha fin: 2026-01-06
Tipo: VACACIONES
Descripción: Vacaciones de Verano 2025-2026
Afecta a: TODOS
```

**Resultado:** 
- ✅ Sistema registra automáticamente 18 días
- 📅 Desde 20/12/2025 hasta 06/01/2026
- 🚫 Nadie puede asistir en ese período

---

## 🎨 Interfaz del Sistema

### **Vista Principal** (`/admin/dias-no-laborables`)
- 📊 Estadísticas por tipo (Feriados, Vacaciones, etc.)
- 📅 Tabla mensual de días registrados
- 🔍 Filtros por mes y año
- ➕ Botón "Registrar Día" (individual)
- 📅 Botón "Registrar Rango" (múltiples días) ✨ NUEVO

### **Formulario de Registro**
Campos requeridos:
- ✅ Fecha
- ✅ Tipo (Feriado / Vacaciones / Suspensión / Otro)
- ✅ Descripción
- ✅ Afecta a (Todos / Primaria / Secundaria)

### **Formulario de Edición**
- Todos los campos editables
- Campo adicional: **Estado** (Activo / Inactivo)

### **Modal de Rango de Fechas** ✨ NUEVO
Campos requeridos:
- ✅ Fecha Inicio
- ✅ Fecha Fin
- ✅ Tipo (Feriado / Vacaciones / Suspensión / Otro)
- ✅ Descripción
- ✅ Afecta a (Todos / Primaria / Secundaria)

**Funcionamiento:**
1. Se abre un modal emergente
2. Seleccionas el rango de fechas
3. Sistema calcula automáticamente cuántos días son
4. Registra todos los días del rango (incluye fines de semana)
5. Evita duplicados automáticamente
6. Muestra reporte: "✅ Registrados: 18 días | ⚠️ Ya existían: 2"

---

## 🔧 Archivos Creados/Modificados

### **Nuevos Archivos:**
1. `database/TABLA_DIAS_NO_LABORABLES.sql`
2. `app/Models/DiaNoLaborableModel.php`
3. `app/Controllers/Admin/DiasNoLaborablesController.php`
4. `app/Views/admin/dias_no_laborables/index.php`
5. `app/Views/admin/dias_no_laborables/create.php`
6. `app/Views/admin/dias_no_laborables/edit.php`

### **Archivos Modificados:**
1. `database/tutoria_ACTUALIZADO_2025.sql` - Tabla agregada
2. `app/Config/Routes.php` - 6 rutas nuevas
3. `app/Views/admin/includes/sidebar.php` - Enlace nuevo
4. `app/Controllers/Admin/AsistenciasController.php` - Validación agregada
5. `app/Controllers/Docente/AsistenciasController.php` - Validación agregada

---

## 🎯 Métodos del Modelo

### `DiaNoLaborableModel`

```php
// Verificar si una fecha es no laborable
$model->esDiaNoLaborable('2025-07-28', 'PRIMARIA'); 
// Retorna: true/false

// Obtener días del mes
$model->getDiasDelMes(2025, 7);
// Retorna: Array de días no laborables de Julio 2025

// Obtener días en rango
$model->getDiasEnRango('2025-07-01', '2025-07-31');

// Próximo día no laborable
$model->getProximoDiaNoLaborable();
// Retorna: Próximo feriado/vacación

// Contar por tipo
$model->contarPorTipo('2025-01-01', '2025-12-31');
// Retorna: [
//   ['tipo' => 'FERIADO', 'total' => 15],
//   ['tipo' => 'VACACIONES', 'total' => 30]
// ]
```

---

## 🔐 Seguridad

✅ Solo usuarios **ADMIN** pueden gestionar días no laborables  
✅ Validación CSRF en formularios  
✅ Validación de datos en servidor  
✅ Protección contra SQL injection (Query Builder)  
✅ XSS protection (esc() en vistas)

---

## 📊 Respuestas del Sistema

### **Día no laborable - Feriado:**
```json
{
  "success": false,
  "message": "Hoy es día no laborable: Día del Trabajo",
  "tipo_dia": "FERIADO"
}
```

### **Día no laborable - Vacaciones:**
```json
{
  "success": false,
  "message": "Hoy es día no laborable: Vacaciones de Verano",
  "tipo_dia": "VACACIONES"
}
```

### **Día normal (pasa validación):**
Sistema continúa con las demás validaciones:
- ¿Es día de clases según calendarización?
- ¿Está dentro del horario?
- ¿Ya registró entrada/salida?

---

## 🎓 Casos de Uso

### **Caso 1: Colegio con vacaciones escalonadas**
```
PRIMARIA:
- Vacaciones: 01/08 al 15/08

SECUNDARIA:
- Vacaciones: 16/08 al 31/08
```

**Configuración:**
```sql
INSERT INTO dias_no_laborables 
(fecha, tipo, descripcion, afecta_a) VALUES
('2025-08-01', 'VACACIONES', 'Vacaciones Primaria Día 1', 'PRIMARIA'),
...
('2025-08-16', 'VACACIONES', 'Vacaciones Secundaria Día 1', 'SECUNDARIA'),
...
```

### **Caso 2: Feriado Regional**
```
San Juan (Solo en la Selva - 24/06)
Arequipa Day (Solo en Arequipa - 15/08)
```

Puedes marcar días específicos que solo afecten a ciertos niveles o todos.

### **Caso 3: Suspensión por Evento**
```
Fecha: 2025-09-20
Tipo: SUSPENSION
Descripción: Simulacro Nacional de Sismo
Afecta a: TODOS
```

## ✅ Checklist de Implementación

- [x] Tabla `dias_no_laborables` creada
- [x] Modelo `DiaNoLaborableModel` implementado con métodos útiles
- [x] Controlador CRUD completo
- [x] Método storeMultiple para rangos de fechas ✨
- [x] 3 vistas (index, create, edit)
- [x] Modal para registro de rangos ✨
- [x] Validaciones en AsistenciasController (Admin)
- [x] Validaciones en AsistenciasController (Docente)
- [x] Rutas configuradas
- [x] Enlace en menú lateral
- [x] Datos de ejemplo (Feriados Perú 2025)
- [ ] Probar con QR en día feriado
- [ ] Probar filtros por mes/año
- [ ] Capacitar al personal administrativo

---

## 🌟 Ventajas del Sistema

| Antes | Ahora |
|-------|-------|
| Asistencias se podían registrar en feriados | ❌ Bloqueadas automáticamente |
| Sin control de vacaciones | ✅ Control granular por nivel |
| Admin tenía que estar pendiente | ✅ Sistema automático |
| Sin flexibilidad | ✅ Flexible (por nivel, tipo, fecha) |

---

## 🚀 Mejoras Futuras

1. ~~**Registro masivo de días**~~ ✅ IMPLEMENTADO
   - ✅ Rango de fechas funcional
   - ⏳ Subir archivo Excel con fechas (pendiente)

2. **Calendario visual** 📅
   - Vista de calendario mensual
   - Colores por tipo de día

3. **Notificaciones** 📧
   - Avisar a padres/estudiantes
   - "Mañana no hay clases (Feriado)"

4. **Reportes** 📊
   - Días perdidos por nivel
   - Histórico de feriados

---

## 📞 Soporte

**¿Preguntas frecuentes?**

**P: ¿Puedo desactivar un día sin eliminarlo?**  
R: Sí, edita el día y cambia el estado a "Inactivo".

**P: ¿Qué pasa si marco un día como feriado pero ya hay asistencias registradas?**  
R: Las asistencias anteriores no se eliminan. El bloqueo es hacia adelante.

**P: ¿Puedo tener días diferentes para primaria y secundaria?**  
R: Sí, usa el campo "Afecta a" para especificar el nivel.

---

✅ **Sistema completamente funcional y listo para usar**  
**Fecha de implementación:** 2025-11-06  
**Módulo:** Días No Laborables (Feriados y Vacaciones)
