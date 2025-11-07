# 📧 Formato de Usuarios: DNI@gmail.com

**Fecha:** 2025-11-05  
**Sistema:** Tutoría - Gestión de Usuarios

---

## ✅ Formato Estándar de Usuarios

### **Usuario:**
```
DNI@gmail.com
```

### **Ejemplo:**
```
DNI: 12345678
Usuario: 12345678@gmail.com
```

---

## 🎯 Módulos que Crean Usuarios

| Módulo | Usuario Generado | Contraseña | Ejemplo |
|--------|------------------|------------|---------|
| **Docentes** | `DNI@gmail.com` | `123456` | 12345678@gmail.com |
| **Matrículas (Estudiantes)** | `DNI@gmail.com` | `123456` | 87654321@gmail.com |
| **Matrículas (Apoderados)** | `DNI@gmail.com` | `123456` | 99887766@gmail.com |

---

## 📋 Mensajes Informativos en el Sistema

### **1. Vista Crear Personas**
```html
<div class="alert alert-info">
    <strong>Importante:</strong> Este módulo solo registra la información personal. 
    Los usuarios de acceso se crean automáticamente en:
    <ul>
        <li><strong>Docentes:</strong> Al registrar un docente → Usuario: DNI@gmail.com | Contraseña: 123456</li>
        <li><strong>Estudiantes:</strong> Al matricular un estudiante → Usuario: DNI@gmail.com | Contraseña: 123456</li>
    </ul>
</div>
```

### **2. Vista Crear Docentes**
```html
<div class="alert alert-info">
    <strong>Información:</strong> El usuario y contraseña se generarán automáticamente.
    <ul>
        <li><strong>Usuario:</strong> DNI@gmail.com (Ejemplo: 12345678@gmail.com)</li>
        <li><strong>Contraseña por defecto:</strong> 123456</li>
    </ul>
</div>
```

### **3. Mensaje de Éxito al Crear Docente**
```
✅ Docente registrado exitosamente. 
   Usuario: 12345678@gmail.com | Contraseña: 123456
```

---

## 🔐 Reglas del Sistema

### **1. DNI Único = Usuario Único**
```
Si DNI es único → Usuario (DNI@gmail.com) también es único
```

### **2. Contraseña Por Defecto**
- Todos los usuarios se crean con contraseña: `123456`
- El usuario puede cambiarla después desde su perfil

### **3. Formato Consistente**
- **Siempre** usa el formato: `DNI@gmail.com`
- No hay excepciones ni variaciones

---

## 📊 Ejemplos Completos

### **Ejemplo 1: Docente**
```
DNI: 12345678
Apellidos: GARCÍA LÓPEZ
Nombres: JUAN CARLOS

Usuario generado: 12345678@gmail.com
Contraseña: 123456
Nivel de acceso: DOCENTE
```

### **Ejemplo 2: Estudiante (al matricular)**
```
DNI: 87654321
Apellidos: PÉREZ ROJAS
Nombres: MARÍA FERNANDA

Usuario generado: 87654321@gmail.com
Contraseña: 123456
Nivel de acceso: ESTUDIANTE
```

### **Ejemplo 3: Apoderado (al vincular)**
```
DNI: 99887766
Apellidos: TORRES MARTÍNEZ
Nombres: ANA LUCÍA

Usuario generado: 99887766@gmail.com
Contraseña: 123456
Nivel de acceso: APODERADO
```

---

## 🎓 Ventajas del Formato DNI@gmail.com

### **1. Fácil de Recordar**
- El usuario solo necesita recordar su DNI
- Formato familiar (correo electrónico)

### **2. Único y Seguro**
- Cada DNI es único
- No hay duplicados posibles

### **3. Simple de Comunicar**
- Fácil de decir verbalmente
- Fácil de escribir

### **4. Estandarizado**
- Todos los usuarios siguen el mismo patrón
- No hay confusiones

---

## 📝 Documentación para Usuarios

### **Para Docentes:**
```
Bienvenido al Sistema de Tutoría

Tu usuario de acceso es: [TU_DNI]@gmail.com
Ejemplo: Si tu DNI es 12345678, tu usuario es 12345678@gmail.com

Contraseña inicial: 123456
(Te recomendamos cambiarla después de tu primer acceso)

Accede en: https://tutoria.test/login
```

### **Para Estudiantes:**
```
Acceso al Sistema de Tutoría

Usuario: [TU_DNI]@gmail.com
Ejemplo: 87654321@gmail.com

Contraseña: 123456

Accede desde: https://tutoria.test/login
```

### **Para Apoderados:**
```
Sistema de Tutoría - Acceso de Apoderados

Tu usuario es: [TU_DNI]@gmail.com
Contraseña: 123456

Podrás ver la información de tus hijos/tutelados
```

---

## 🔧 Validaciones Implementadas

### **Al Crear Docente:**
```php
// 1. Validar DNI único en docentes
$docenteExiste = $this->db->table('docentes')->where('dni', $dni)->countAllResults();

// 2. Validar usuario único
$nomusuario = $dni . '@gmail.com';
$usuarioExiste = $this->db->table('usuarios')->where('nomusuario', $nomusuario)->countAllResults();
```

### **Al Matricular Estudiante:**
```php
// Generar usuario automático: DNI@gmail.com
$nomusuario = $personaData['dni'] . '@gmail.com';

// Verificar si el usuario ya existe
$usuarioExiste = $this->db->table('usuarios')->where('nomusuario', $nomusuario)->get()->getRowArray();
```

---

## 🎯 Consistencia en Todo el Sistema

| Vista/Módulo | Formato Usuario Mostrado |
|--------------|-------------------------|
| Personas (crear) | `DNI@gmail.com` ✅ |
| Docentes (crear) | `DNI@gmail.com` ✅ |
| Docentes (éxito) | `DNI@gmail.com` ✅ |
| Matrículas (código) | `DNI@gmail.com` ✅ |

---

## 📌 Resumen

### **¿Cómo se forma el usuario?**
```
DNI + @gmail.com
```

### **Ejemplo:**
```
DNI: 12345678
Usuario: 12345678@gmail.com
```

### **Contraseña inicial:**
```
123456
```

### **¿Dónde se crea?**
- ✅ Al registrar docente
- ✅ Al matricular estudiante
- ✅ Al vincular apoderado

### **¿Se puede cambiar el usuario?**
- ❌ No, el usuario es el DNI del usuario
- ✅ Solo se puede cambiar la contraseña

---

**Estado:** ✅ IMPLEMENTADO  
**Formato:** ✅ DNI@gmail.com  
**Consistencia:** ✅ En todo el sistema
