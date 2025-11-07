# 🚀 INSTRUCCIONES DE INSTALACIÓN - Base de Datos Tutoria

## ⚠️ IMPORTANTE: Orden Correcto de Ejecución

---

## 📋 Paso 1: Ejecutar Archivo SQL en HeidiSQL

### Archivo a usar: `database/tutoria_SIN_USUARIOS.sql`

Este archivo crea:
- ✅ Base de datos `tutoria`
- ✅ Todas las tablas (EXCEPTO `usuarios`)
- ✅ Trigger automático
- ✅ Vistas
- ✅ Datos iniciales (personas, grupos, carrusel, calendarización)

### Pasos en HeidiSQL:

1. **Abrir HeidiSQL** desde Laragon
2. **Conectar** a tu servidor MySQL
3. **Abrir el archivo:**
   - Menú: `Archivo > Abrir` (Ctrl + O)
   - Seleccionar: `c:\laragon\www\Tutoria\database\tutoria_SIN_USUARIOS.sql`
4. **Ejecutar:**
   - Presionar `F9` o botón ▶️
   - Esperar a que termine
5. **Verificar:**
   - Debe aparecer: `✅ BASE DE DATOS CREADA EXITOSAMENTE (SIN USUARIOS)`
   - Refrescar la lista de bases de datos
   - Verás `tutoria` con 12 tablas

---

## 📋 Paso 2: Crear Tabla USUARIOS con Migration

### Comando en terminal:

```bash
cd c:\laragon\www\Tutoria
php spark migrate
```

### ¿Qué hace?

- ✅ Crea la tabla `usuarios`
- ✅ Con todos sus campos y configuraciones

### Salida esperada:

```
Running all new migrations...
        Running: (App) 2025-10-09-234029_App\Database\Migrations\TUsuarios
Migrations complete.
```

---

## 📋 Paso 3: Insertar Usuario Admin con Seeder

### Comando en terminal:

```bash
php spark db:seed SUsuarios
```

### ¿Qué hace?

- ✅ Inserta el usuario administrador
- ✅ Usuario: `admin22`
- ✅ Contraseña: `password`

### Salida esperada:

```
Seeded: App\Database\Seeds\SUsuarios
```

---

## ✅ Verificación Final

### En HeidiSQL, ejecutar:

```sql
USE tutoria;

-- Ver todas las tablas (debe mostrar 13 tablas)
SHOW TABLES;

-- Ver usuarios creados
SELECT * FROM usuarios;

-- Ver personas creadas  
SELECT * FROM personas;

-- Contar grupos (debe ser 22)
SELECT COUNT(*) as total_grupos FROM grupos;
```

### Resultado esperado:

**13 Tablas:**
1. personas
2. usuarios
3. estudiantes
4. apoderados
5. estudiante_apoderado
6. docentes
7. carrusel
8. calendarizaciones
9. grupos
10. matriculas
11. asistencias
12. horarios
13. (más vistas)

**Usuario Admin:**
- Usuario: `admin22`
- Contraseña: `password`
- Nivel: `ADMIN`

**Grupos:** 22 grupos (12 primaria + 10 secundaria)

---

## 🎯 Resumen del Proceso

```
┌─────────────────────────────────────┐
│  1. HeidiSQL                        │
│     tutoria_SIN_USUARIOS.sql        │
│     (Crea BD y tablas sin usuarios) │
└─────────────────────────────────────┘
              ↓
┌─────────────────────────────────────┐
│  2. Terminal                        │
│     php spark migrate               │
│     (Crea tabla usuarios)           │
└─────────────────────────────────────┘
              ↓
┌─────────────────────────────────────┐
│  3. Terminal                        │
│     php spark db:seed SUsuarios     │
│     (Inserta usuario admin)         │
└─────────────────────────────────────┘
              ↓
┌─────────────────────────────────────┐
│  ✅ LISTO PARA USAR                 │
│     http://localhost/Tutoria        │
└─────────────────────────────────────┘
```

---

## 🔧 Solución de Problemas

### Error: "Table 'usuarios' already exists"

**Solución:**
```sql
DROP DATABASE tutoria;
```
Luego ejecutar desde el Paso 1.

---

### Error: "Cannot add foreign key constraint"

**Causa:** Intentaste ejecutar el SQL después de las migrations.

**Solución:**
1. Borrar la BD: `DROP DATABASE tutoria;`
2. Ejecutar en orden: Paso 1 → Paso 2 → Paso 3

---

### Error: Syntax error en INSERT de carrusel

**Causa:** Archivo SQL con coma extra.

**Solución:** Usar el archivo `tutoria_SIN_USUARIOS.sql` (ya corregido).

---

### No puedo hacer login con admin22

**Verificar:**
```sql
SELECT * FROM usuarios WHERE nomusuario = 'admin22';
```

**Si está vacío:**
```bash
php spark db:seed SUsuarios
```

---

## 📝 Archivos SQL Disponibles

| Archivo | Descripción | Cuándo Usar |
|---------|-------------|-------------|
| `tutoria_SIN_USUARIOS.sql` | ✅ **RECOMENDADO** - Sin tabla usuarios | Instalación normal con migrations |
| `tutoria_COMPLETO_ACTUALIZADO.sql` | Completo con usuarios | Instalación completa en un solo paso |
| `tutoria_nuevo.sql` | Versión antigua | No usar |

---

## 🔐 Credenciales de Acceso

### Administrador
- **URL:** http://localhost/Tutoria/public/index.php/login
- **Usuario:** `admin22`
- **Contraseña:** `password`

---

## 📊 Datos Incluidos

- ✅ 1 Persona Admin
- ✅ 1 Usuario Admin
- ✅ 4 Imágenes de carrusel
- ✅ 1 Calendarización 2025
- ✅ 22 Grupos escolares (Primaria: 1A-6B, Secundaria: 1A-5B)
- ✅ 3 Personas de ejemplo (docente, estudiante, apoderado)
- ✅ 4 Vistas SQL optimizadas
- ✅ 1 Trigger automático (código QR)

---

## 🆘 Ayuda Adicional

Si después de seguir estos pasos sigues teniendo problemas:

1. Verifica que Laragon esté ejecutándose
2. Verifica conexión a MySQL en HeidiSQL
3. Revisa el archivo `.env` o `app/Config/Database.php`
4. Borra completamente la BD y empieza desde cero

---

**Última actualización:** 2025-11-05
**Versión:** 2.0 - Instalación con Migrations
