# 📊 INSTALACIÓN DE BASE DE DATOS - Sistema Tutoria

## 📌 Archivo Principal

**Archivo a ejecutar:** `database/tutoria_COMPLETO_ACTUALIZADO.sql`

Este archivo contiene la estructura completa y actualizada de la base de datos con todos los módulos implementados.

---

## 🚀 Instrucciones de Instalación

### **Opción 1: Usando HeidiSQL (Recomendado)**

1. Abrir **HeidiSQL** desde Laragon
2. Conectar a tu servidor MySQL local
3. Ir a **Archivo > Abrir** o presionar `Ctrl + O`
4. Seleccionar el archivo: `c:\laragon\www\Tutoria\database\tutoria_COMPLETO_ACTUALIZADO.sql`
5. Presionar **F9** o el botón ▶️ (Ejecutar)
6. Esperar a que termine la ejecución
7. Verificar que se creó la base de datos `tutoria`

### **Opción 2: Usando MySQL Command Line**

```bash
cd c:\laragon\www\Tutoria
mysql -u root -p < database/tutoria_COMPLETO_ACTUALIZADO.sql
```

### **Opción 3: Usando phpMyAdmin**

1. Abrir phpMyAdmin desde Laragon
2. Ir a la pestaña **Importar**
3. Seleccionar el archivo `tutoria_COMPLETO_ACTUALIZADO.sql`
4. Click en **Continuar**
5. Esperar a que termine la importación

---

## 📋 Estructura de la Base de Datos

### **Tablas Principales:**

#### **1. personas** (Tabla Central)
- `idpersona` - ID único
- `dni` - DNI/Documento (único)
- `tipo_documento` - Tipo: DNI, PASAPORTE, etc.
- `apellidos` - Apellidos completos
- `nombres` - Nombres completos
- `genero` - MASCULINO/FEMENINO
- `fecha_nacimiento` - Fecha de nacimiento
- `direccion`, `telefono`, `email` - Datos de contacto
- `foto` - Ruta de la foto
- `activo` - Estado
- `created_at`, `updated_at` - Fechas

#### **2. usuarios**
- Vinculada con `personas`
- Gestión de credenciales y acceso
- Niveles: ADMIN, DOCENTE, ESTUDIANTE, APODERADO

#### **3. estudiantes**
- Vinculada con `personas` y `usuarios`
- `codigo_qr` - Se genera automáticamente al matricular

#### **4. apoderados**
- Vinculada con `personas` y `usuarios`
- `relacion` - PADRE, MADRE, TUTOR, etc.
- `es_principal` - Apoderado principal

#### **5. docentes**
- Vinculada con `personas` y `usuarios`
- `especialidad` - Área de especialización
- `fecha_ingreso` - Fecha de ingreso

#### **6. matriculas**
- Vincula estudiantes con grupos
- **TRIGGER:** Al insertar, genera automáticamente código QR

#### **7. asistencias**
- Registro de entradas/salidas
- Estados: PRESENTE, TARDANZA, AUSENTE, JUSTIFICADO
- Métodos: QR, MANUAL

#### **8. grupos**
- PRIMARIA: 1A, 1B, 2A, 2B, 3A, 3B, 4A, 4B, 5A, 5B, 6A, 6B
- SECUNDARIA: 1A, 1B, 2A, 2B, 3A, 3B, 4A, 4B, 5A, 5B

#### **9. Otras Tablas:**
- `calendarizaciones` - Horarios y tolerancias
- `horarios` - Horarios por grupo y día
- `carrusel` - Imágenes del carrusel por rol
- `estudiante_apoderado` - Relación N:N

---

## 👥 Usuarios Iniciales

### **Administrador**
- **Usuario:** `admin22`
- **Contraseña:** `password`
- **Nivel:** ADMIN

### **Docente de Ejemplo**
- **Usuario:** `12345678@gmail.com`
- **Contraseña:** `123456`
- **Nivel:** DOCENTE
- **Nombre:** GARCIA LOPEZ, MARIA ELENA

### **Estudiante de Ejemplo**
- **Usuario:** `juan.cabana`
- **Contraseña:** `password`
- **Nivel:** ESTUDIANTE
- **Nombre:** CABANA OCHOA, JUAN CARLOS

### **Apoderado de Ejemplo**
- **Usuario:** `roberto.cabana`
- **Contraseña:** `password`
- **Nivel:** APODERADO
- **Nombre:** CABANA PEREZ, ROBERTO

---

## 🔧 Características Especiales

### **1. TRIGGER Automático**
Al matricular un estudiante, se genera automáticamente su código QR:
```
Formato: DNI-IDGRUPO-TIMESTAMP
Ejemplo: 66666666-1-1730800000
```

### **2. Vistas Creadas**
- `vista_estudiantes_completa` - Info completa de estudiantes
- `vista_estudiantes_apoderados` - Relación estudiante-apoderado
- `vista_estudiantes_grupos` - Estudiantes con sus grupos
- `vista_control_diario` - Control de asistencias diario

### **3. Índices Optimizados**
- DNI indexado para búsquedas rápidas
- Estados y fechas indexados
- Foreign keys con ON DELETE CASCADE o SET NULL

---

## ⚙️ Configuración CodeIgniter

Verificar configuración en: `app/Config/Database.php`

```php
'hostname' => 'localhost',
'username' => 'root',
'password' => '',
'database' => 'tutoria',
'DBDriver' => 'MySQLi',
'port'     => 3306,
```

O en el archivo `.env`:

```env
database.default.hostname = localhost
database.default.database = tutoria
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.port = 3306
```

---

## ✅ Verificación Post-Instalación

### **1. Verificar que se crearon todas las tablas:**

```sql
USE tutoria;
SHOW TABLES;
```

Deberías ver 13 tablas:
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
- personas
- usuarios

### **2. Verificar datos iniciales:**

```sql
-- Ver usuarios creados
SELECT * FROM usuarios;

-- Ver personas creadas
SELECT * FROM personas;

-- Ver grupos creados
SELECT COUNT(*) as total_grupos FROM grupos;
-- Debería mostrar: 22 grupos (12 primaria + 10 secundaria)
```

### **3. Probar inicio de sesión:**

Acceder a: `http://localhost/Tutoria/public/index.php/login`

Credenciales: `admin22` / `password`

---

## 🆘 Solución de Problemas

### **Error: "Unknown database 'tutoria'"**
**Solución:** El archivo SQL crea la base de datos automáticamente. Solo ejecuta el archivo completo.

### **Error: "Cannot add foreign key constraint"**
**Solución:** Asegúrate de ejecutar el archivo completo desde el inicio (DROP DATABASE IF EXISTS).

### **Error: "Duplicate entry for key 'PRIMARY'"**
**Solución:** El archivo incluye `DROP DATABASE`, ejecuta desde el principio.

### **Trigger no funciona**
**Solución:** Verifica que tienes permisos de TRIGGER en MySQL:
```sql
GRANT TRIGGER ON tutoria.* TO 'root'@'localhost';
FLUSH PRIVILEGES;
```

---

## 📝 Notas Importantes

1. ✅ La base de datos usa **utf8mb4** para soporte completo de caracteres
2. ✅ Todas las tablas usan **InnoDB** para soporte de transacciones
3. ✅ Los **Foreign Keys** están configurados con CASCADE y SET NULL apropiados
4. ✅ El **TRIGGER** genera códigos QR automáticamente al matricular
5. ✅ Las contraseñas están **hasheadas** con bcrypt
6. ✅ Los módulos de **Personas** y **Docentes** están completamente implementados

---

## 🔄 Actualizaciones Futuras

Si necesitas agregar nuevos campos o tablas, crea archivos ALTER separados y guárdalos en la carpeta `database/`.

Ejemplo:
```sql
USE tutoria;
ALTER TABLE personas ADD COLUMN nuevo_campo VARCHAR(100) NULL;
```

---

## 📞 Soporte

Para más información, revisa la documentación del proyecto en:
- README.md
- INSTRUCCIONES_MATRICULAS.md
- CAMBIOS_REALIZADOS.md

**Última actualización:** 2025-11-05
**Versión Base de Datos:** 2.0 (Con módulos Personas y Docentes implementados)
