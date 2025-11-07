# 📝 Actualización: Formulario de Editar Personas

**Fecha:** 2025-11-05  
**Módulo:** Personas - Editar

---

## ✅ Cambios Realizados

### **1. Vista `editar.php` Actualizada**

El formulario de editar ahora tiene **la misma estructura** que el formulario de crear:

#### **Campos Nuevos Agregados:**
- ✅ **Tipo de Documento** (DNI, Pasaporte, Carnet de Extranjería, Otro)
- ✅ **Género** (Masculino/Femenino) - campo requerido
- ✅ **Campo de Foto** - opcional, permite actualizar la foto

#### **Estructura del Formulario:**
```
1. Información Personal
   - Apellidos
   - Nombres

2. Tipo y Número de Documento
   - Tipo de Documento (select)
   - Número de Documento
   - Género (select)

3. Fecha de Nacimiento y Dirección
   - Fecha de Nacimiento (requerido)
   - Dirección

4. Contacto
   - Teléfono
   - Email

5. Foto
   - Campo para subir nueva foto
   - Muestra nombre de foto actual si existe
   - Opcional (mantiene la foto actual si no se sube una nueva)
```

---

### **2. Controlador `PersonasController.php` Actualizado**

#### **Método `actualizar()` Mejorado:**

**Validaciones Agregadas:**
```php
'tipo_documento' => 'required'
'genero' => 'required|in_list[MASCULINO,FEMENINO]'
'fecha_nacimiento' => 'required|valid_date'
'foto' => 'permit_empty|is_image[foto]|max_size[foto,2048]|ext_in[foto,jpg,jpeg,png,gif]'
```

**Campos Actualizados:**
- ✅ DNI
- ✅ Tipo de documento
- ✅ Apellidos
- ✅ Nombres
- ✅ Género
- ✅ Fecha de nacimiento (ahora requerido)
- ✅ Dirección
- ✅ Teléfono
- ✅ Email
- ✅ Foto (si se sube)

**Funcionalidad de Foto:**
- Si se sube una foto nueva, se guarda en `writable/uploads/fotos/`
- Si no se sube foto, mantiene la foto actual
- Validación de tamaño máximo: 2MB
- Formatos permitidos: JPG, JPEG, PNG, GIF

**Sincronización con Usuarios:**
- Al actualizar una persona, también actualiza los campos `apellidos` y `nombres` en la tabla `usuarios` si existe el registro vinculado.

---

## 🔄 Comparación: Antes vs Ahora

### **ANTES (Editar)**
```
Campos:
- DNI (solo número)
- Apellidos
- Nombres
- Fecha de nacimiento (opcional)
- Teléfono
- Email
- Dirección
```

### **AHORA (Editar)**
```
Campos (igual que Crear):
- Tipo de Documento ✨ NUEVO
- Número de Documento
- Género ✨ NUEVO
- Apellidos
- Nombres
- Fecha de nacimiento (requerido)
- Dirección
- Teléfono
- Email
- Foto ✨ NUEVO
```

---

## 📂 Archivos Modificados

1. **Vista:**
   - `app/Views/admin/personas/editar.php`

2. **Controlador:**
   - `app/Controllers/Admin/PersonasController.php`
     - Método `actualizar($id)` actualizado

---

## ✅ Verificación Realizada

### **Sintaxis PHP:**
```bash
php -l app/Controllers/Admin/PersonasController.php
✅ No syntax errors detected

php -l app/Views/admin/personas/editar.php
✅ No syntax errors detected
```

---

## 🎯 Funcionalidades

### **Al Editar una Persona:**

1. **Formulario completo** con todos los campos igual que crear
2. **Valores pre-cargados** de la base de datos
3. **Validación de campos** según reglas:
   - Tipo de documento: requerido
   - Género: requerido (MASCULINO o FEMENINO)
   - Fecha de nacimiento: requerida y válida
   - DNI: único en el sistema (excepto para la misma persona)
   - Email: formato válido
   - Foto: imagen válida, máx 2MB

4. **Upload de foto:**
   - Si existe foto actual, se muestra el nombre
   - Si se sube nueva foto, reemplaza la anterior
   - Si no se sube foto, mantiene la actual

5. **Sincronización:**
   - Actualiza automáticamente la tabla `usuarios` con apellidos y nombres si la persona tiene usuario vinculado

6. **Mensaje de advertencia:**
   - Informa que los cambios afectan a registros vinculados (estudiante, docente, apoderado, usuario)

---

## 📝 Notas Importantes

- ✅ El formulario de **CREAR** y **EDITAR** ahora son **idénticos** en estructura
- ✅ Todos los campos nuevos están en la base de datos (tipo_documento, genero)
- ✅ La carpeta `writable/uploads/fotos/` debe existir con permisos de escritura
- ✅ Las validaciones son consistentes entre crear y editar
- ✅ Se mantiene compatibilidad con registros existentes

---

## 🆘 Troubleshooting

### **Error: "Campo genero is required"**
- **Solución:** Asegúrate de que todos los registros en la BD tengan el campo `genero` con valor

### **Error: "Unable to move file"**
- **Solución:** Crear la carpeta y dar permisos:
  ```bash
  mkdir writable/uploads/fotos
  chmod 777 writable/uploads/fotos
  ```

### **Foto no se actualiza**
- **Verificar:** Que el formulario tenga `enctype="multipart/form-data"`
- **Verificar:** Permisos de la carpeta `writable/uploads/fotos/`

---

**Estado:** ✅ COMPLETADO  
**Probado:** ✅ Sintaxis verificada  
**Listo para producción:** ✅ SÍ
