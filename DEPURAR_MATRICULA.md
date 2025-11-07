# 🔍 Guía de Problemas Resueltos y Mejoras - Sistema Tutoría

## 📌 Índice Rápido

1. [Mejoras de Diseño Panel Admin](#-mejoras-de-diseño-panel-admin-nuevo) ⭐ NUEVO
2. [Carnet Sin Colores al Imprimir](#-problema-resuelto-carnet-sin-colores-al-imprimirdescargar-pdf)
3. [Carnet con Datos Incorrectos](#-problema-resuelto-carnet-con-datos-incorrectos-333-33334-2222)
4. [Tabla Asistencias - Columnas Faltantes](#-problema-resuelto-tabla-asistencias---columnas-faltantes)
5. [Código QR con DNI](#-problema-resuelto-código-qr-con-dni)
6. [Error de Matrícula](#error-actual)

---

# 🎨 Mejoras de Diseño Panel Admin (NUEVO)

## ✅ Sistema Unificado Implementado

Se ha creado un sistema de diseño moderno y consistente para todo el panel de administración.

### 📁 Nuevos Archivos de Includes

**Ubicación:** `app/Views/admin/includes/`

- ✅ `header.php` - HTML head + meta tags + estilos
- ✅ `main_styles.php` - Estilos unificados y modernos
- ✅ `sidebar.php` - Menú lateral mejorado
- ✅ `footer.php` - Scripts + funcionalidad móvil

### 🎯 Características Principales

**Diseño Responsive Completo**
- 📱 Sidebar colapsable en móvil con botón hamburguesa
- 🔲 Overlay de fondo en móvil
- 📏 Tablas con scroll horizontal
- 🔄 Adaptación automática a todos los tamaños

**Componentes Mejorados**
- ✅ Cards modernas con sombras
- ✅ Tablas optimizadas
- ✅ Botones con gradientes y efectos hover
- ✅ Sidebar con scroll personalizado
- ✅ Header sticky con perfil de usuario
- ✅ Alertas con auto-dismiss

**Variables CSS Globales**
```css
--primary-color: #991B1B
--primary-dark: #7C1111
--secondary-color: #DC2626
--sidebar-width: 260px
```

### 📖 Documentación Completa

Ver archivos:
- **GUIA_DISENO_ADMIN.md** - Guía completa de uso
- **RESUMEN_MEJORAS_DISENO.md** - Resumen de cambios

### 🔄 Cómo Usar en Nuevas Páginas

```php
<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>
<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

<div class="main-content">
    <div class="header">
        <!-- Header de página -->
    </div>
    
    <div class="dashboard-content">
        <!-- Tu contenido -->
    </div>
</div>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
```

---

# 🔍 Guía para Depurar Error de Matrícula

## Error Actual
```
Error al realizar la matrícula
```

## 🛠️ Pasos para Identificar el Problema

### 1. Ver los Logs de Error

Los logs están en: `c:\laragon\www\Tutoria\writable\logs\`

Buscar el archivo más reciente `log-YYYY-MM-DD.log`

Abrir y buscar líneas que contengan:
- `Error al matricular estudiante`
- `Error en transacción de matrícula`
- `Iniciando matrícula para estudiante ID`

### 2. Verificar Datos del Formulario

Al intentar matricular, verifica que:

✅ **Estudiante seleccionado**
- Debe aparecer en el select "Seleccionar Estudiante para Matricular"
- Verifica que el estudiante tiene un `idestudiante` válido

✅ **Grupo/Aula seleccionado**
- Debe aparecer en el select "Grupo / Aula"
- Verifica que hay grupos activos en la base de datos

### 3. Verificar Base de Datos

Ejecuta estos queries en HeidiSQL o phpMyAdmin:

```sql
-- Verificar estudiantes disponibles
SELECT 
    e.idestudiante,
    e.activo as est_activo,
    p.dni,
    p.apellidos,
    p.nombres
FROM estudiantes e
INNER JOIN personas p ON e.idpersona = p.idpersona
WHERE p.activo = 1;

-- Verificar grupos activos
SELECT * FROM grupos WHERE activo = 1;

-- Verificar estructura de tabla matriculas
DESCRIBE matriculas;

-- Verificar estructura de tabla estudiantes
DESCRIBE estudiantes;
```

### 4. Posibles Causas del Error

#### A. Campo faltante en tabla `estudiantes`
Si el error menciona un campo inexistente, verifica que la tabla `estudiantes` tenga:
- `idestudiante`
- `idpersona`
- `idusuario`
- `codigo_qr`
- `activo`
- `created_at`
- `updated_at`

#### B. Campo faltante en tabla `usuarios`
Verifica que la tabla `usuarios` tenga:
- `id`
- `idpersona`
- `nomusuario`
- `claveacceso`
- `nivelacceso`
- `activo`
- `create_at` (⚠️ Nota: es `create_at` no `created_at`)

#### C. Relación de clave foránea
Verifica que `estudiantes.idpersona` exista en `personas.idpersona`

#### D. No hay grupos activos
Si no hay grupos en la tabla, la matrícula fallará.

### 5. Soluciones Rápidas

#### Si no hay grupos:
```sql
INSERT INTO grupos (nivel, grado, seccion, alectivo, capacidad, activo, created_at) 
VALUES ('PRIMARIA', '1', 'A', '2025', 30, 1, NOW());
```

#### Si la tabla estudiantes no tiene los campos correctos:
```sql
-- Verificar estructura
SHOW CREATE TABLE estudiantes;

-- Si falta el campo codigo_qr
ALTER TABLE estudiantes ADD COLUMN codigo_qr VARCHAR(50) NULL AFTER idusuario;

-- Si falta el campo activo
ALTER TABLE estudiantes ADD COLUMN activo TINYINT(1) DEFAULT 1 AFTER codigo_qr;
```

#### Si hay problema con el campo `create_at` en usuarios:
El sistema usa `create_at` (sin 'd'), asegúrate que ese sea el nombre correcto.

### 6. Probar con Datos Mínimos

Intenta matricular con:
1. Un estudiante registrado
2. Un grupo activo
3. SIN apoderados (dejar vacío)

Si funciona, el problema está en la sección de apoderados.

### 7. Activar Modo Debugging en CodeIgniter

Edita `c:\laragon\www\Tutoria\.env`:
```
CI_ENVIRONMENT = development
```

Esto mostrará errores detallados en pantalla.

## 📋 Checklist antes de Matricular

- [ ] El estudiante está en la tabla `personas` con `activo=1`
- [ ] El estudiante está en la tabla `estudiantes`
- [ ] Existe al menos un grupo en la tabla `grupos` con `activo=1`
- [ ] La tabla `usuarios` existe (creada por migration)
- [ ] La tabla `matriculas` existe
- [ ] La tabla `estudiante_apoderado` existe

## 🔧 PROBLEMA RESUELTO: Carnet Sin Colores al Imprimir/Descargar PDF

### ❌ Problema: El carnet sale sin color al descargar PDF

**Síntomas:**
- Al imprimir o guardar como PDF, el carnet pierde los colores
- Sale en blanco y negro o escala de grises
- Los fondos rojos y decoraciones no aparecen

**Causa:** Los navegadores modernos deshabilitan colores de fondo en impresión por defecto para ahorrar tinta.

### ✅ Solución Implementada

Se agregó CSS especial para forzar la impresión de colores:

```css
@media print {
    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        color-adjust: exact !important;
    }
    
    /* Forzar colores en todos los elementos */
    .carnet-header {
        background: linear-gradient(...) !important;
        color: white !important;
    }
}
```

### 📝 Archivos Corregidos

✅ `app/Views/admin/matriculas/carnet.php`  
✅ `app/Views/admin/estudiantes/carnet.php`  
✅ `app/Views/estudiante/carnet.php`

### 🎯 Cómo Usar

**Al imprimir desde el navegador:**

1. Haz clic en "Imprimir Carnet"
2. En la ventana de impresión, selecciona:
   - **Destino:** "Microsoft Print to PDF" o "Guardar como PDF"
   - ✅ **Asegúrate que esté activado:** "Gráficos de fondo" o "Background graphics"
3. Guardar

**En Chrome/Edge:**
- ⚙️ Más configuraciones → ✅ Marcar "Gráficos de fondo"

**En Firefox:**
- ⚙️ Opciones → ✅ Marcar "Imprimir fondos"

### 🎨 Resultado
- ✅ Carnet con todos los colores (rojo, fondos grises)
- ✅ Código QR visible y claro
- ✅ Diseño completo preservado
- ✅ Listo para imprimir profesionalmente

---

## 🔧 PROBLEMA RESUELTO: Carnet con Datos Incorrectos (333, 33334, 2222)

### ❌ Error: Carnet muestra números extraños

**Síntomas:**
- El carnet muestra números como 33334, 2222, 333
- Año lectivo aparece como "333"
- Datos no coinciden con el estudiante real

**Causa:** Datos de prueba incorrectos en la base de datos (tabla `personas` y `grupos`)

### ✅ Solución

**1. Verificar datos actuales**
```sql
-- Ubicación: database/VERIFICAR_Y_CORREGIR_DATOS_ESTUDIANTES.sql
-- Ejecutar las secciones 1 y 2 del script
```

**2. Correcciones comunes:**

```sql
-- a) Corregir año lectivo
UPDATE grupos SET alectivo = '2025' WHERE alectivo = '333' OR alectivo REGEXP '[^0-9]{4}';

-- b) Sincronizar códigos QR con DNI
UPDATE estudiantes e
INNER JOIN personas p ON e.idpersona = p.idpersona
SET e.codigo_qr = p.dni
WHERE e.codigo_qr != p.dni;

-- c) Corregir datos específicos de un estudiante
UPDATE personas p
INNER JOIN estudiantes e ON p.idpersona = e.idpersona
INNER JOIN matriculas m ON e.idestudiante = m.idestudiante
SET 
    p.dni = '12345678',          -- DNI real
    p.apellidos = 'APELLIDOS',   -- Apellidos reales
    p.nombres = 'NOMBRES',       -- Nombres reales
    e.codigo_qr = '12345678'     -- Igual al DNI
WHERE m.idmatricula = 1;         -- ID de la matrícula del carnet
```

**3. Limpiar datos de prueba inválidos (OPCIONAL)**
```sql
-- Eliminar personas con DNI inválido (más de 8 dígitos o con letras)
-- ⚠️ CUIDADO: Esto eliminará registros permanentemente
```

### 🎯 Resultado
- Carnet muestra el DNI correcto del estudiante
- Año lectivo correcto (ej: 2025)
- Código QR con el DNI real
- Datos consistentes y correctos

---

## 🔧 PROBLEMA RESUELTO: Tabla Asistencias - Columnas Faltantes

### ❌ Error: Unknown column 'a.tipo_registro' in 'field list'

**Causa:** La tabla `asistencias` importada no tenía todas las columnas que el código necesita.

### ✅ Solución Implementada

**Columnas agregadas:**
- `tipo_registro` - ENUM('ENTRADA', 'SALIDA')
- `tipo_salida` - ENUM('NORMAL', 'ANTICIPADA')
- `metodo_registro` - ENUM('QR', 'MANUAL')
- `registrado_por` - Usuario que registró manualmente

### 📝 Para Aplicar la Corrección

**Opción 1: Script de actualización (RECOMENDADO)**
```sql
-- Ejecutar en HeidiSQL/phpMyAdmin
-- Ubicación: database/FIX_ASISTENCIAS_ADD_COLUMNAS.sql
```

**Opción 2: Reimportar la base de datos**
```bash
# El archivo tutoria_ACTUALIZADO_2025.sql ya está corregido
# Eliminar la BD actual y reimportar
```

### 🎯 Resultado
- Módulo de asistencias funcionando correctamente
- Registro de entrada/salida con QR
- Seguimiento de salidas anticipadas
- Reporte completo de asistencias

---

## 🔧 PROBLEMA RESUELTO: Código QR con DNI

### ❌ Problema Anterior
El código QR se generaba con formato `QR-000004-2025` (ID del estudiante) en lugar del **DNI del estudiante**.

### ✅ Solución Implementada

**1. Trigger corregido** en `database/tutoria_ACTUALIZADO_2025.sql`
- Ahora el trigger `generar_codigo_qr_estudiante` obtiene el DNI de la tabla personas
- El código QR es ahora el DNI del estudiante (ejemplo: `12345678`)

**2. Script de actualización** en `database/FIX_CODIGO_QR_CON_DNI.sql`
- Ejecutar este script para actualizar los códigos QR existentes
- Cambia todos los códigos con formato `QR-XXXXXX-YYYY` al DNI correspondiente

### 📝 Para Aplicar la Corrección

```sql
-- Ejecutar el script de corrección
-- Ubicación: database/FIX_CODIGO_QR_CON_DNI.sql

-- O ejecutar manualmente:
UPDATE estudiantes e
JOIN personas p ON e.idpersona = p.idpersona
SET e.codigo_qr = p.dni
WHERE e.codigo_qr LIKE 'QR-%' OR e.codigo_qr IS NULL;
```

### 🎯 Resultado
- Carnet muestra el DNI como código QR
- El QR es más útil para asistencias y control de acceso
- Formato consistente: el DNI del estudiante

---

## 🆘 Si el Error Persiste

Comparte el contenido del log de error y el resultado de estos queries:

```sql
-- Estado actual del estudiante
SELECT * FROM estudiantes WHERE idestudiante = [ID_DEL_ESTUDIANTE];

-- Verificar si ya tiene usuario
SELECT * FROM usuarios WHERE idpersona = [ID_PERSONA_DEL_ESTUDIANTE];

-- Verificar si ya está matriculado
SELECT * FROM matriculas WHERE idestudiante = [ID_DEL_ESTUDIANTE];
```
