# Instalación y Configuración

## 📋 Requisitos Previos

### Software Necesario

#### **1. Servidor Web Local**
Opciones recomendadas:
- **XAMPP** (https://www.apachefriends.org/)
- **WAMP** (https://www.wampserver.com/)
- **Laragon** (https://laragon.org/) ✅ Recomendado
- **MAMP** (para Mac)

#### **2. PHP 8.1 o superior**
- Extensiones requeridas:
  - `intl`
  - `mbstring`
  - `json` (habilitado por defecto)
  - `mysqlnd` (para MySQL)
  - `curl`

#### **3. MySQL o MariaDB**
- MySQL 5.7+ o MariaDB 10.3+

#### **4. Composer**
- Descargar de: https://getcomposer.org/

#### **5. Git** (opcional)
- Para clonar el repositorio

---

## 🚀 Instalación Paso a Paso

### **Paso 1: Descargar el Proyecto**

#### Opción A: Con Git
```bash
cd C:\laragon\www
git clone [URL_DEL_REPOSITORIO] Tutoria
```

#### Opción B: Descarga Manual
1. Descargar el ZIP del proyecto
2. Extraer en `C:\laragon\www\Tutoria`

---

### **Paso 2: Instalar Dependencias con Composer**

```bash
cd C:\laragon\www\Tutoria
composer install
```

Esto instalará:
- CodeIgniter 4 Framework
- PhpSpreadsheet (para Excel)
- PHPUnit (para testing)
- Otras dependencias

---

### **Paso 3: Crear Base de Datos**

#### **3.1. Abrir phpMyAdmin**
- URL: http://localhost/phpmyadmin

#### **3.2. Crear base de datos**
```sql
CREATE DATABASE tutoria CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

#### **3.3. Importar esquema SQL**
- Ir a la pestaña "Importar"
- Seleccionar el archivo: `app/Database/tutoria.sql`
- Clic en "Continuar"

**¿Qué se instala?**
- ✅ Tablas del sistema (usuarios, estudiantes, grupos, etc.)
- ✅ Vistas (vista_control_diario, vista_estudiantes_grupos, etc.)
- ✅ Usuario admin por defecto
- ✅ Datos de ejemplo (grupos, estudiantes, asistencias)

---

### **Paso 4: Configurar Variables de Entorno**

#### **4.1. Copiar archivo de ejemplo**
```bash
cp env .env
```

#### **4.2. Editar archivo `.env`**

Abrir `.env` con un editor de texto y configurar:

```env
#--------------------------------------------------------------------
# ENTORNO
#--------------------------------------------------------------------
CI_ENVIRONMENT = development

#--------------------------------------------------------------------
# BASE URL
#--------------------------------------------------------------------
app.baseURL = 'http://localhost/Tutoria/'

# Si usas Laragon con virtual host:
# app.baseURL = 'http://tutoria.test/'

#--------------------------------------------------------------------
# BASE DE DATOS
#--------------------------------------------------------------------
database.default.hostname = localhost
database.default.database = tutoria
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.DBPrefix = 
database.default.port = 3306

#--------------------------------------------------------------------
# SESIONES
#--------------------------------------------------------------------
# session.driver = 'CodeIgniter\Session\Handlers\FileHandler'
# session.savePath = WRITEPATH . 'session'
```

**Valores importantes a verificar:**
- `app.baseURL`: URL base del proyecto
- `database.default.hostname`: Servidor MySQL (usualmente `localhost`)
- `database.default.database`: Nombre de la base de datos (`tutoria`)
- `database.default.username`: Usuario MySQL (usualmente `root`)
- `database.default.password`: Contraseña MySQL (vacía por defecto en XAMPP/Laragon)

---

### **Paso 5: Configurar Permisos de Carpetas**

#### En Windows (Laragon/XAMPP):
```bash
# Ejecutar desde CMD como Administrador o usar el script
fix_permissions.bat
```

#### En Linux/Mac:
```bash
chmod -R 777 writable/
chmod -R 755 public/assets/uploads/
```

**Carpetas que necesitan permisos de escritura:**
- `writable/cache/`
- `writable/logs/`
- `writable/session/`
- `writable/uploads/`
- `public/assets/uploads/`

---

### **Paso 6: Configurar Virtual Host (Opcional pero Recomendado)**

#### **Con Laragon:**

1. Clic derecho en Laragon → Apache → Sites → tutoria.test
2. Laragon creará automáticamente el virtual host
3. Acceder a: http://tutoria.test

#### **Con XAMPP (Manual):**

**1. Editar `C:\xampp\apache\conf\extra\httpd-vhosts.conf`:**

```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/Tutoria/public"
    ServerName tutoria.local
    
    <Directory "C:/xampp/htdocs/Tutoria/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

**2. Editar `C:\Windows\System32\drivers\etc\hosts` (como Administrador):**

```
127.0.0.1 tutoria.local
```

**3. Reiniciar Apache**

**4. Acceder a:** http://tutoria.local

---

### **Paso 7: Verificar Instalación**

#### **7.1. Acceder al sistema**
- URL: http://localhost/Tutoria/public
- O con virtual host: http://tutoria.test

#### **7.2. Login con usuario admin**
```
Usuario: admin22
Contraseña: password
```

#### **7.3. Verificar funcionalidades:**
- ✅ Login exitoso
- ✅ Dashboard carga correctamente
- ✅ Ver lista de estudiantes
- ✅ Ver lista de grupos
- ✅ Acceder a reportes

---

## ⚙️ Configuraciones Adicionales

### **Limpiar Caché**

```bash
# Opción 1: Script incluido
limpiar_cache.bat

# Opción 2: Manual
php spark cache:clear
```

### **Modo de Desarrollo vs Producción**

#### **Desarrollo** (mostrar errores):
```env
CI_ENVIRONMENT = development
```

#### **Producción** (ocultar errores):
```env
CI_ENVIRONMENT = production
```

---

## 🔧 Solución de Problemas

### **Error: "404 - File Not Found"**

**Causa**: Rutas incorrectas o mod_rewrite desactivado

**Solución 1**: Verificar `.htaccess` en `public/.htaccess`:
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php/$1 [L]
```

**Solución 2**: Habilitar `mod_rewrite` en Apache:
```apache
# En httpd.conf, descomentar:
LoadModule rewrite_module modules/mod_rewrite.so
```

---

### **Error: "Access Denied" en Base de Datos**

**Causa**: Credenciales incorrectas en `.env`

**Solución**: Verificar usuario y contraseña:
```env
database.default.username = root
database.default.password = 
```

---

### **Error: "Unable to connect to database"**

**Causa**: MySQL no está corriendo o puerto incorrecto

**Solución**:
1. Verificar que MySQL esté activo en Laragon/XAMPP
2. Verificar puerto en `.env`:
```env
database.default.port = 3306
```

---

### **Error: "Session: Configured save path is not writable"**

**Causa**: Carpeta `writable/session` sin permisos

**Solución**:
```bash
chmod -R 777 writable/session/
# O en Windows:
icacls writable\session /grant Everyone:F /T
```

---

### **Error: "Class not found"**

**Causa**: Composer no instaló dependencias o autoload desactualizado

**Solución**:
```bash
composer dump-autoload
composer install
```

---

### **Páginas sin estilos CSS**

**Causa**: Ruta base incorrecta

**Solución**: Verificar `app.baseURL` en `.env`:
```env
app.baseURL = 'http://localhost/Tutoria/public/'
```

---

## 🔐 Seguridad Post-Instalación

### **1. Cambiar Contraseña del Admin**
```sql
-- En phpMyAdmin:
UPDATE usuarios 
SET claveacceso = '$2y$10$NUEVO_HASH_AQUI'
WHERE nomusuario = 'admin22';
```

Para generar el hash:
```php
<?php
echo password_hash('nueva_contraseña', PASSWORD_BCRYPT);
?>
```

### **2. Cambiar a Modo Producción**
```env
CI_ENVIRONMENT = production
```

### **3. Deshabilitar Errores en Producción**
En `app/Config/Boot/production.php`:
```php
ini_set('display_errors', '0');
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT & ~E_USER_NOTICE & ~E_USER_DEPRECATED);
```

### **4. Proteger archivo `.env`**
Asegurarse que `.htaccess` bloquea acceso a `.env`:
```apache
<Files .env>
    Require all denied
</Files>
```

---

## 📊 Datos de Prueba Incluidos

La instalación incluye:

### **Usuarios:**
- **Admin**: usuario `admin22`, contraseña `password`
- **5 Estudiantes de ejemplo**

### **Grupos:**
- 12 grupos de PRIMARIA (1A, 1B, 2A, 2B, ... 6B)
- 10 grupos de SECUNDARIA (1A, 1B, ... 5B)

### **Calendarización:**
- Año Lectivo 2025 (Marzo - Diciembre)

### **Matrículas:**
- 5 matrículas de ejemplo

### **Asistencias:**
- 27 registros de asistencia de los últimos días

---

## 🎯 Verificación Final

Lista de comprobación:
- [ ] Proyecto descargado en `www/Tutoria`
- [ ] Composer install ejecutado
- [ ] Base de datos `tutoria` creada
- [ ] SQL importado correctamente
- [ ] Archivo `.env` configurado
- [ ] Permisos de carpetas configurados
- [ ] Login funciona con admin22/password
- [ ] Dashboard carga correctamente
- [ ] Estudiantes y grupos se visualizan
- [ ] Contraseña del admin cambiada

---

## 📞 Soporte

Si encuentras problemas:
1. Revisa los logs en `writable/logs/`
2. Verifica configuración de `.env`
3. Consulta documentación de CodeIgniter 4: https://codeigniter.com/user_guide/

---

**¡Instalación Completada!** 🎉

Ahora puedes explorar el sistema y comenzar a utilizarlo.

---

**Siguiente**: [23_GLOSARIO_TERMINOS.md](23_GLOSARIO_TERMINOS.md) - Términos técnicos
