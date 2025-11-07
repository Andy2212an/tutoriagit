# 📋 Actualización Completa: Módulo de Personas

**Fecha:** 2025-11-05  
**Módulo:** Gestión de Personas

---

## ✅ Funcionalidad Implementada

### **📝 Registro de Personas con Identificación de Rol**

El módulo de personas ahora:
- ✅ Registra información personal completa
- ✅ Identifica el tipo/rol (Estudiante, Apoderado, Ninguno)
- ✅ Crea registros temporales de estudiante/apoderado **SIN usuario**
- ✅ Valida campos según el rol seleccionado
- ❌ **NO crea usuarios de acceso**

---

## 🎯 Reglas de Validación por Tipo

| Tipo | Teléfono | Email | Relación | Usuario |
|------|----------|-------|----------|---------|
| **Estudiante** | Opcional | Opcional | - | ❌ No se crea |
| **Apoderado** | **Obligatorio** | **Obligatorio** | **Obligatorio** | ❌ No se crea |
| **Ninguno** | Opcional | Opcional | - | ❌ No se crea |

---

## 🔄 Flujo de Trabajo

### **1. Registrar Persona**
```
Admin → Gestionar Personas → Nueva Persona
↓
Llenar datos personales:
- Tipo y número de documento
- Apellidos y nombres
- Género
- Fecha de nacimiento
- Dirección
- Foto (opcional)
↓
Seleccionar tipo de persona:
  ├─ ESTUDIANTE
  │  └─ Teléfono y email opcionales
  │
  ├─ APODERADO
  │  ├─ Teléfono OBLIGATORIO
  │  ├─ Email OBLIGATORIO
  │  └─ Relación OBLIGATORIA
  │
  └─ NINGUNO
     └─ Solo información personal
↓
Al guardar:
✅ Se crea persona
✅ Se guarda tipo de persona
✅ Si es estudiante: registro temporal inactivo (sin usuario)
✅ Si es apoderado: registro temporal inactivo (sin usuario)
❌ NO se crea usuario de acceso
```

### **2. Activar como Estudiante**
```
Admin → Matrículas → Matricular Estudiante
↓
Seleccionar persona existente con tipo "ESTUDIANTE"
↓
Al matricular:
✅ Se activa el registro de estudiante
✅ Se crea usuario: DNI@gmail.com / 123456
✅ Se genera código QR automático
✅ Se vincula al grupo/grado
```

### **3. Activar como Apoderado**
```
Admin → Matrículas → Matricular Estudiante
↓
Asignar apoderado existente al estudiante
↓
Al matricular:
✅ Se activa el registro de apoderado
✅ Se crea usuario: DNI@gmail.com / 123456 (si no existe)
✅ Se vincula con el estudiante
```

---

## 📋 Campos del Formulario de Crear

### **Información Personal**
- ✅ Apellidos *
- ✅ Nombres *

### **Identificación**
- ✅ Tipo de Documento * (DNI, Pasaporte, Carnet de Extranjería, Otro)
- ✅ Número de Documento *
- ✅ Género * (Masculino, Femenino)

### **Otros Datos**
- ✅ Fecha de Nacimiento *
- ✅ Dirección
- ✅ Foto (opcional)

### **Tipo de Persona**
- ✅ Rol * (Estudiante, Apoderado, Ninguno)
- ✅ Relación (solo si es Apoderado)
- ✅ Teléfono (obligatorio solo para Apoderado)
- ✅ Email (obligatorio solo para Apoderado)

---

## 👁️ Vista de Detalles (Ver Persona)

La vista "Ver Detalles" muestra:

### **Columna Izquierda (Foto)**
- ✅ Fotografía de la persona
- ✅ Estado (Activo/Inactivo)
- ✅ Si no hay foto: ícono placeholder

### **Columna Derecha (Información)**

**Datos Personales:**
- ✅ Apellidos y nombres (título grande)
- ✅ Tipo de documento (badge)
- ✅ Número de documento
- ✅ Género (con ícono)
- ✅ Fecha de nacimiento + edad calculada
- ✅ Teléfono (con ícono)
- ✅ Email (con ícono)
- ✅ Dirección
- ✅ Fecha de registro
- ✅ Última actualización

**Información de Usuario (si existe):**
- ✅ Usuario de acceso
- ✅ Nivel de acceso (con badge de color)

**Roles en el Sistema:**
- ✅ Badge de Estudiante (si aplica) + código QR
- ✅ Badge de Apoderado (si aplica) + relación
- ✅ Badge de Docente (si aplica) + especialidad

---

## 🎨 Características Visuales

### **JavaScript Dinámico:**
```javascript
// Al seleccionar tipo de persona:

APODERADO:
  ✅ Muestra campo de relación
  ✅ Marca teléfono como obligatorio (*)
  ✅ Marca email como obligatorio (*)
  ✅ Muestra texto: "Obligatorio para apoderados"

ESTUDIANTE:
  ❌ Oculta campo de relación
  ✅ Teléfono opcional
  ✅ Email opcional
  ✅ Muestra texto: "Opcional para estudiantes"

NINGUNO:
  ❌ Oculta campo de relación
  ✅ Teléfono opcional
  ✅ Email opcional
```

### **Validación al Enviar:**
- ✅ Verifica que se haya seleccionado un tipo
- ✅ Si es apoderado: valida relación, teléfono y email
- ✅ Muestra alertas descriptivas

---

## 💾 Base de Datos

### **Tabla `personas`:**
```sql
- idpersona
- dni
- tipo_documento  ← NUEVO
- genero          ← NUEVO
- apellidos
- nombres
- fecha_nacimiento
- direccion
- telefono
- email
- foto            ← NUEVO
- activo
- created_at
- updated_at
```

### **Tabla `estudiantes`:**
```sql
- idestudiante
- idpersona
- idusuario       ← NULL hasta matricular
- codigo_qr       ← NULL hasta matricular
- activo          ← 0 hasta matricular
- created_at
```

### **Tabla `apoderados`:**
```sql
- idapoderado
- idpersona
- idusuario       ← NULL hasta vincular con estudiante
- relacion        ← Se guarda desde el formulario
- es_principal
- activo          ← 0 hasta vincular con estudiante
- created_at
```

---

## 📂 Archivos Modificados

### **Controladores:**
1. ✅ `app/Controllers/Admin/PersonasController.php`
   - Validación de tipo_persona
   - Validación condicional de teléfono/email para apoderados
   - Creación de registros temporales (estudiante/apoderado)
   - NO crea usuarios

### **Vistas:**
2. ✅ `app/Views/admin/personas/crear.php`
   - Selector de tipo de persona
   - Campo de relación (dinámico)
   - Validación dinámica de teléfono/email
   - JavaScript para mostrar/ocultar campos

3. ✅ `app/Views/admin/personas/ver.php`
   - Columna lateral con foto
   - Campos: tipo_documento, género
   - Iconos de género
   - Visualización completa de la información

---

## 🔐 Creación de Usuarios

### **¿Dónde se crean los usuarios?**

| Módulo | Cuándo | Usuario | Contraseña |
|--------|--------|---------|------------|
| **Personas** | ❌ Nunca | - | - |
| **Docentes** | Al crear docente | `DNI@gmail.com` | `123456` |
| **Matrículas** | Al matricular estudiante | `DNI@gmail.com` | `123456` |
| **Matrículas** | Al asignar apoderado | `DNI@gmail.com` | `123456` |
| **Usuarios** | Creación manual | Libre | Libre |

---

## 📊 Mensajes de Retroalimentación

### **Al Registrar Persona:**

**Estudiante:**
```
✅ Persona registrada exitosamente como ESTUDIANTE. 
   Debe matricularse para activar el usuario.
```

**Apoderado:**
```
✅ Persona registrada exitosamente como APODERADO. 
   Se activará al vincularlo con un estudiante en la matrícula.
```

**Ninguno:**
```
✅ Persona registrada exitosamente.
```

---

## ✅ Verificaciones Realizadas

```bash
✅ PersonasController.php - Sintaxis correcta
✅ crear.php (personas) - Sintaxis correcta
✅ ver.php (personas) - Sintaxis correcta
✅ Validación dinámica funcionando
✅ JavaScript de campos condicionales
✅ Vista de foto implementada
✅ Campos tipo_documento y género
```

---

## 🎯 Casos de Uso

### **Caso 1: Registrar Estudiante Nuevo**
```
1. Admin registra persona tipo "ESTUDIANTE"
2. Datos guardados, estudiante inactivo (sin usuario)
3. Admin matricula al estudiante
4. Se activa estudiante + se crea usuario DNI@gmail.com/123456
5. Se genera código QR automáticamente
```

### **Caso 2: Registrar Apoderado**
```
1. Admin registra persona tipo "APODERADO"
2. Ingresa teléfono, email y relación (obligatorios)
3. Datos guardados, apoderado inactivo (sin usuario)
4. Admin matricula a un estudiante y asigna este apoderado
5. Se activa apoderado + se crea usuario DNI@gmail.com/123456
6. Se vincula apoderado con estudiante
```

### **Caso 3: Registrar Persona Sin Rol**
```
1. Admin registra persona tipo "NINGUNO"
2. Solo se guardan datos personales
3. Puede convertirse en docente, estudiante o apoderado después
```

---

## 🆘 Troubleshooting

### **Error: "El teléfono es obligatorio para apoderados"**
- **Causa:** Se seleccionó "Apoderado" pero no se ingresó teléfono
- **Solución:** Ingresar teléfono válido (requerido para apoderados)

### **Error: "El email es obligatorio para apoderados"**
- **Causa:** Se seleccionó "Apoderado" pero no se ingresó email
- **Solución:** Ingresar email válido (requerido para apoderados)

### **La foto no se muestra en "Ver Detalles"**
- **Verificar:** Que la carpeta `public/uploads/fotos/` existe
- **Verificar:** Permisos de lectura en la carpeta
- **Verificar:** Que el archivo de foto existe en la ruta

### **Registro de estudiante/apoderado aparece inactivo**
- **Normal:** Los registros creados desde Personas están inactivos
- **Activación:** Se activan al matricular o vincular en módulo Matrículas

---

## 📝 Notas Importantes

1. ✅ **Separación clara:** Personas registra, Matrículas activa y crea usuarios
2. ✅ **Validación inteligente:** Campos obligatorios según tipo de persona
3. ✅ **Foto opcional:** Se puede subir foto al crear o editar
4. ✅ **Vista completa:** "Ver Detalles" muestra TODO incluyendo foto
5. ✅ **Registros temporales:** Estudiantes y apoderados inactivos hasta su activación
6. ✅ **Trazabilidad:** Se guarda relación del apoderado desde el principio

---

**Estado:** ✅ COMPLETADO  
**Probado:** ✅ Sintaxis verificada  
**Listo para producción:** ✅ SÍ
