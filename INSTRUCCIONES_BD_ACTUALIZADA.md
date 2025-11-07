# 📚 Instalación Base de Datos Actualizada - Sistema Tutoría

**Fecha:** 2025-11-05  
**Archivo:** `tutoria_ACTUALIZADO_2025.sql`

---

## 🎯 Pasos de Instalación

### **Paso 1: Importar Base de Datos**
1. Abrir **HeidiSQL** o **phpMyAdmin**
2. Importar el archivo: `database/tutoria_ACTUALIZADO_2025.sql`
3. Verificar que se creó la base de datos `tutoria`

### **Paso 2: Ejecutar Migrations**
```bash
cd c:\laragon\www\Tutoria
php spark migrate
```

Esto creará la tabla `usuarios` con la estructura correcta.

### **Paso 3: Ejecutar Seeder (Usuarios Iniciales)**
```bash
php spark db:seed UsuariosSeeder
```

Esto creará el usuario administrador.

---

## 👤 Usuario Administrador

**Acceso inicial:**
```
Usuario: admin22
Contraseña: password
Rol: ADMIN
```

**URL de acceso:**
```
https://tutoria.test/index.php/login?rol=ADMIN
```

---

## 📋 Estructura de Tablas

### **Tablas Principales:**

| Tabla | Descripción | Campos Clave |
|-------|-------------|--------------|
| **personas** | Datos personales de todos | dni, tipo_documento, genero, apellidos, nombres, foto |
| **usuarios** | Credenciales de acceso | nomusuario (DNI@gmail.com), claveacceso, nivelacceso |
| **estudiantes** | Registro de estudiantes | idpersona, idusuario, codigo_qr |
| **apoderados** | Registro de apoderados | idpersona, idusuario, relacion |
| **docentes** | Registro de docentes | idpersona, idusuario, especialidad |
| **matriculas** | Matrículas de estudiantes | idestudiante, idgrupo, fecha_matricula |
| **grupos** | Grupos/grados/secciones | nivel, grado, seccion, alectivo |
| **horarios** | Horarios de clases | idgrupo, dia, hora_inicio, curso |
| **asistencias** | Control de asistencias | idestudiante, fecha, tipo_registro (ENTRADA/SALIDA), estado, metodo_registro (QR/MANUAL) |

---

## 🔄 Relaciones Entre Tablas

```
PERSONAS
    ├─→ ESTUDIANTES ─→ MATRICULAS ─→ GRUPOS
    ├─→ APODERADOS ─→ ESTUDIANTE_APODERADO
    └─→ DOCENTES ─→ HORARIOS

USUARIOS
    ├─→ ESTUDIANTES (login estudiantes)
    ├─→ APODERADOS (login apoderados)
    └─→ DOCENTES (login docentes)
```

---

## 🆕 Campos Nuevos en Tabla Personas

### **tipo_documento:**
- DNI
- PASAPORTE
- CARNET_EXTRANJERIA
- OTRO

### **genero:**
- MASCULINO
- FEMENINO

### **foto:**
- Ruta de la imagen del usuario
- Formato: `uploads/fotos/nombre_archivo.jpg`

---

## ✅ Triggers Automáticos

### **generar_codigo_qr_estudiante**
**Se ejecuta:** Al insertar en `matriculas`  
**Acción:** Genera automáticamente el código QR del estudiante  
**Formato:** `DNI del estudiante`

```sql
-- Ejemplo:
idestudiante = 5
DNI del estudiante = '12345678'
↓
codigo_qr = '12345678'
```

---

## 📧 Formato de Usuarios

### **Todos los usuarios se generan con:**
```
Usuario: DNI@gmail.com
Contraseña: 123456
```

### **Ejemplos:**

**Docente (DNI: 12345678):**
```
Usuario: 12345678@gmail.com
Contraseña: 123456
Nivel: DOCENTE
```

**Estudiante (DNI: 87654321):**
```
Usuario: 87654321@gmail.com
Contraseña: 123456
Nivel: ESTUDIANTE
```

**Apoderado (DNI: 99887766):**
```
Usuario: 99887766@gmail.com
Contraseña: 123456
Nivel: APODERADO
```

---

## 🎯 Flujo de Creación de Usuarios

### **1. Docentes:**
```
Admin → Gestionar Docentes → Crear Docente
↓
Ingresa: DNI, nombres, apellidos, especialidad
↓
Sistema crea automáticamente:
  ✅ Registro en personas (si no existe)
  ✅ Usuario: DNI@gmail.com / 123456
  ✅ Registro en docentes
```

### **2. Estudiantes:**
```
Admin → Matrículas → Matricular Estudiante
↓
Ingresa: DNI, nombres, apellidos, grupo
↓
Sistema crea automáticamente:
  ✅ Registro en personas (si no existe)
  ✅ Usuario: DNI@gmail.com / 123456
  ✅ Registro en estudiantes
  ✅ Registro en matriculas
  ✅ Código QR (trigger automático)
```

### **3. Apoderados:**
```
Admin → Matrículas → Asignar Apoderado
↓
Selecciona persona existente o crea nueva
↓
Sistema crea automáticamente:
  ✅ Usuario: DNI@gmail.com / 123456 (si no existe)
  ✅ Registro en apoderados
  ✅ Vinculación con estudiante
```

---

## 🔐 Seguridad

### **Validaciones Implementadas:**
- ✅ DNI único en tabla personas
- ✅ Usuario único en tabla usuarios
- ✅ Formato de usuario: DNI@gmail.com
- ✅ Contraseña hasheada con password_hash()
- ✅ Transacciones en operaciones múltiples

---

## 📁 Estructura de Carpetas

```
Tutoria/
├── database/
│   ├── tutoria_ACTUALIZADO_2025.sql  ← USAR ESTE
│   ├── tutoria_SIN_USUARIOS.sql      (obsoleto)
│   └── tutoria_COMPLETO_ACTUALIZADO.sql (obsoleto)
├── writable/
│   └── uploads/
│       └── fotos/                    ← Crear esta carpeta
├── public/
│   └── uploads/
│       └── fotos/                    ← Crear esta carpeta
└── app/
    ├── Controllers/
    ├── Models/
    └── Views/
```

---

## 🆘 Solución de Problemas

### **Error: "Table usuarios doesn't exist"**
```bash
# Ejecutar migrations:
php spark migrate
```

### **Error: "Usuario admin22 no existe"**
```bash
# Ejecutar seeder:
php spark db:seed UsuariosSeeder
```

### **Error: "Cannot add foreign key constraint"**
**Solución:** Importar el SQL ANTES de ejecutar las migrations

### **Error: "Duplicate entry for key usuarios.nomusuario"**
**Causa:** El usuario ya existe  
**Solución:** Verificar en la tabla usuarios y eliminar duplicado si es necesario

---

## ✅ Verificación de Instalación

### **1. Verificar tablas creadas:**
```sql
SHOW TABLES FROM tutoria;
```

Debe mostrar:
- apoderados
- asistencias
- calendarizaciones
- carrusel
- docentes
- estudiante_apoderado
- estudiantes
- grupos
- horarios
- matriculas
- migrations (creada por CodeIgniter)
- personas
- usuarios (creada por migrations)

### **2. Verificar usuario admin:**
```sql
SELECT * FROM usuarios WHERE nomusuario = 'admin22';
```

### **3. Verificar trigger:**
```sql
SHOW TRIGGERS WHERE `Trigger` = 'generar_codigo_qr_estudiante';
```

---

## 📊 Datos Iniciales

### **Carrusel:**
- 4 registros (Admin, Docente, Estudiante, Apoderado)

### **Usuarios:**
- 1 administrador (admin22)

### **Resto de tablas:**
- Vacías, listas para usar

---

## 🔄 Actualización desde Versión Anterior

Si ya tienes una instalación previa:

### **Opción 1: Instalación Limpia (Recomendado)**
```bash
# 1. Hacer backup de datos importantes
# 2. Eliminar base de datos actual
DROP DATABASE tutoria;

# 3. Importar SQL actualizado
# 4. Ejecutar migrations
php spark migrate

# 5. Ejecutar seeder
php spark db:seed UsuariosSeeder
```

### **Opción 2: Migración de Datos**
```sql
-- Agregar campos nuevos a tabla personas existente
ALTER TABLE personas 
ADD COLUMN tipo_documento ENUM('DNI', 'PASAPORTE', 'CARNET_EXTRANJERIA', 'OTRO') DEFAULT 'DNI' AFTER dni,
ADD COLUMN genero ENUM('MASCULINO', 'FEMENINO') DEFAULT 'MASCULINO' AFTER nombres,
ADD COLUMN foto VARCHAR(255) NULL AFTER email;

-- Actualizar registros existentes
UPDATE personas SET tipo_documento = 'DNI' WHERE tipo_documento IS NULL;
UPDATE personas SET genero = 'MASCULINO' WHERE genero IS NULL;
```

---

## 📝 Notas Finales

1. ✅ **Siempre** importar el SQL ANTES de las migrations
2. ✅ La tabla `usuarios` se crea con migrations, NO con el SQL
3. ✅ El formato de usuario es **DNI@gmail.com** (basado en el DNI del campo personas.dni)
4. ✅ La contraseña por defecto es **123456** para todos los usuarios nuevos
5. ✅ Los usuarios pueden cambiar su contraseña después del primer login
6. ✅ Las fotos se guardan en `public/uploads/fotos/`

---

**Estado:** ✅ LISTO PARA USAR  
**Versión:** 2025-11-05  
**Compatible con:** CodeIgniter 4
