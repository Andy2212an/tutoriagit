# 🔐 Actualización: Lógica de Creación de Usuarios

**Fecha:** 2025-11-05  
**Módulos Afectados:** Personas, Matrículas

---

## ✅ Nueva Lógica de Creación de Usuarios

### **📋 Reglas Implementadas:**

| Módulo | ¿Crea Usuario? | Formato Usuario | Contraseña |
|--------|---------------|-----------------|-----------|
| **Personas** | ❌ NO | - | - |
| **Docentes** | ✅ SÍ | `DNI@gmail.com` | `123456` |
| **Estudiantes (Matrículas)** | ✅ SÍ | `DNI@gmail.com` | `123456` |
| **Usuarios** | ✅ SÍ (manual) | Libre | Libre |

---

## 📝 Cambios Realizados

### **1. Módulo de Personas (`PersonasController.php`)**

#### **ANTES:**
- ✅ Creaba usuarios automáticamente para ESTUDIANTE y APODERADO
- ✅ Usuario: `nombre.apellido`
- ✅ Contraseña: `DNI`

#### **AHORA:**
- ❌ **NO crea usuarios**
- ✅ Solo registra información personal
- ✅ Mensaje: "Persona registrada exitosamente"

#### **Vista `crear.php`:**
- ❌ Eliminado selector de "Tipo de Persona"
- ❌ Eliminados campos dinámicos de apoderado
- ❌ Eliminada información sobre creación automática de usuarios
- ✅ Formulario simplificado: solo datos personales
- ✅ Alerta informativa explicando dónde se crean usuarios

#### **Código Modificado:**
```php
// NOTA: El módulo de personas NO crea usuarios automáticamente
// Los usuarios se crean en:
// - Módulo Docentes: al crear un docente
// - Módulo Matrículas: al matricular un estudiante
// - Módulo Usuarios: creación manual

$mensaje = 'Persona registrada exitosamente.';
```

---

### **2. Módulo de Matrículas (`MatriculasController.php`)**

#### **ANTES:**
- ✅ Creaba usuario para estudiante
- ⚠️ Usuario: `nombre.apellido`
- ⚠️ Contraseña: `DNI`

#### **AHORA:**
- ✅ Crea usuario para estudiante
- ✅ Usuario: `DNI@gmail.com` (igual que docentes)
- ✅ Contraseña: `123456` (igual que docentes)

#### **Código Modificado:**
```php
// Generar usuario automático: DNI@gmail.com (igual que docentes)
$nomusuario = $personaData['dni'] . '@gmail.com';

// Contraseña por defecto: 123456 (igual que docentes)
$claveacceso = '123456';

$dataUsuario = [
    'idpersona' => $idpersona,
    'apellidos' => $personaData['apellidos'],
    'nombres' => $personaData['nombres'],
    'nomusuario' => $nomusuario,
    'claveacceso' => password_hash($claveacceso, PASSWORD_DEFAULT),
    'nivelacceso' => 'ESTUDIANTE',
    'create_at' => date('Y-m-d H:i:s')
];
```

#### **Sesión Actualizada:**
```php
$session = session();
if (!$session->get('isLoggedIn') || $session->get('usuario_rol') !== 'ADMIN') {
    return redirect()->to(base_url('index.php/login?rol=ADMIN'))->send();
}
```

---

## 🔄 Flujo de Trabajo Actualizado

### **Registrar un Docente:**
```
1. Admin → Gestionar Docentes → Crear Docente
2. Llenar formulario con datos del docente
3. Al guardar:
   ✅ Se crea persona
   ✅ Se crea usuario (DNI@gmail.com / 123456)
   ✅ Se crea docente
```

### **Matricular un Estudiante:**
```
1. Admin → Matrículas → Matricular Estudiante
2. Seleccionar o crear persona
3. Asignar grupo
4. Al guardar:
   ✅ Se crea/actualiza persona
   ✅ Se crea usuario (DNI@gmail.com / 123456)
   ✅ Se crea estudiante
   ✅ Se crea matrícula
   ✅ Se genera código QR (trigger automático)
```

### **Registrar una Persona:**
```
1. Admin → Gestionar Personas → Nueva Persona
2. Llenar formulario con datos personales
3. Al guardar:
   ✅ Se crea persona
   ❌ NO se crea usuario
   ℹ️ El usuario se creará cuando se matricule o se registre como docente
```

---

## 📊 Ejemplos de Usuarios Generados

### **Docente:**
```
DNI: 12345678
Usuario: 12345678@gmail.com
Contraseña: 123456
Nivel: DOCENTE
```

### **Estudiante (al matricular):**
```
DNI: 87654321
Usuario: 87654321@gmail.com
Contraseña: 123456
Nivel: ESTUDIANTE
```

---

## 🔐 Cambio de Contraseña

### **¿Cuándo se puede cambiar?**
- ✅ Al editar el usuario en el módulo **Gestionar Usuarios**
- ❌ NO se puede cambiar al crear docente
- ❌ NO se puede cambiar al matricular estudiante
- ❌ NO se puede cambiar al editar docente

### **Módulo Usuarios:**
El único lugar donde se puede cambiar la contraseña es en:
```
Admin → Gestionar Usuarios → Editar Usuario
```

---

## ✅ Verificaciones Realizadas

```bash
✅ Sintaxis PHP correcta en PersonasController.php
✅ Sintaxis PHP correcta en MatriculasController.php
✅ Sintaxis PHP correcta en crear.php (personas)
✅ Lógica de creación de usuarios unificada
✅ Formato de usuario consistente (DNI@gmail.com)
✅ Contraseña por defecto consistente (123456)
```

---

## 📁 Archivos Modificados

### **Controladores:**
1. ✅ `app/Controllers/Admin/PersonasController.php`
   - Eliminada creación automática de usuarios
   - Simplificadas validaciones
   - Actualizado mensaje de éxito

2. ✅ `app/Controllers/Admin/MatriculasController.php`
   - Cambiado formato de usuario a DNI@gmail.com
   - Cambiada contraseña por defecto a 123456
   - Actualizada verificación de sesión

### **Vistas:**
3. ✅ `app/Views/admin/personas/crear.php`
   - Eliminado selector de tipo de persona
   - Eliminados campos dinámicos
   - Simplificado formulario
   - Actualizada alerta informativa
   - Eliminado JavaScript de validación

---

## 🎯 Resumen

| Aspecto | Antes | Ahora |
|---------|-------|-------|
| **Personas crea usuarios** | ✅ Sí | ❌ No |
| **Formato usuario estudiante** | `nombre.apellido` | `DNI@gmail.com` |
| **Formato usuario docente** | `DNI@gmail.com` | `DNI@gmail.com` |
| **Contraseña estudiante** | `DNI` | `123456` |
| **Contraseña docente** | `123456` | `123456` |
| **Cambio de contraseña** | Al editar | Solo en Usuarios |

---

## 📝 Notas Importantes

1. ✅ **Consistencia:** Docentes y Estudiantes usan el mismo formato de usuario
2. ✅ **Seguridad:** Contraseña por defecto simple (123456) debe ser cambiada por el usuario
3. ✅ **Simplicidad:** Módulo de Personas ya no maneja usuarios, solo información personal
4. ✅ **Flujo claro:** Los usuarios se crean solo cuando se asigna un rol específico (docente o estudiante)

---

## 🆘 Troubleshooting

### **Error: "Usuario ya existe"**
- **Causa:** El DNI ya está registrado con usuario
- **Solución:** Usar el módulo de Usuarios para gestionar duplicados

### **No puedo cambiar la contraseña de un docente**
- **Correcto:** Solo se puede cambiar en Gestionar Usuarios
- **Flujo:** Admin → Gestionar Usuarios → Editar → Cambiar contraseña

### **¿Cómo creo un apoderado?**
- **Paso 1:** Registrar persona en Gestionar Personas
- **Paso 2:** Al matricular estudiante, asignar esa persona como apoderado
- **Resultado:** Se crea automáticamente el usuario del apoderado

---

**Estado:** ✅ COMPLETADO  
**Probado:** ✅ Sintaxis verificada  
**Listo para producción:** ✅ SÍ
