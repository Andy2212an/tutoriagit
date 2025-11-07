# 📋 GUÍA RÁPIDA: Importación Masiva de Estudiantes

## 🎯 ¿Qué hace este módulo?

Permite registrar **múltiples estudiantes de una sola vez** desde un archivo Excel (CSV), incluyendo:

✅ Datos personales del estudiante  
✅ Matrícula en grupo/aula  
✅ Hasta 2 apoderados por estudiante  
✅ Creación automática de usuarios (DNI@gmail.com / 123456)  
✅ Generación de códigos QR para asistencias  

---

## 🚀 Pasos para Importar

### 1️⃣ Descargar Plantilla

1. Ingresar al sistema como **Administrador**
2. Ir a: **Gestionar Matrículas** → Botón **"Importar desde Excel"**
3. Descargar los archivos:
   - `PLANTILLA_IMPORTAR_ESTUDIANTES.csv` (plantilla vacía)
   - `INSTRUCCIONES_IMPORTACION.txt` (instrucciones detalladas)

### 2️⃣ Llenar Datos en Excel

Abrir la plantilla CSV en Excel y completar los datos:

#### **📝 Columnas OBLIGATORIAS:**

| Columna | Formato | Ejemplo |
|---------|---------|---------|
| DNI | 8 dígitos | 12345678 |
| TIPO_DOCUMENTO | DNI, PASAPORTE, etc. | DNI |
| APELLIDOS | Texto en MAYÚSCULAS | PÉREZ GARCÍA |
| NOMBRES | Texto en MAYÚSCULAS | JUAN CARLOS |
| GENERO | MASCULINO o FEMENINO | MASCULINO |
| FECHA_NACIMIENTO | YYYY-MM-DD | 2010-05-15 |
| NIVEL | PRIMARIA o SECUNDARIA | PRIMARIA |
| GRADO | 1 a 6 (primaria) o 1 a 5 (secundaria) | 1 |
| SECCION | A, B, C, etc. | A |
| ALECTIVO | Año | 2025 |
| FECHA_MATRICULA | YYYY-MM-DD | 2025-03-01 |

#### **📝 Columnas OPCIONALES:**

| Columna | Ejemplo |
|---------|---------|
| DIRECCION | Av. Los Pinos 123 |
| TELEFONO | 987654321 |
| EMAIL | juan.perez@example.com |
| OBSERVACIONES | Necesita atención especial |

#### **👨‍👩‍👧 Apoderados (Opcional - Hasta 2):**

**Apoderado 1:**
- DNI_APODERADO1
- NOMBRES_APODERADO1
- APELLIDOS_APODERADO1
- TELEFONO_APODERADO1
- EMAIL_APODERADO1
- RELACION_APODERADO1 (PADRE, MADRE, TUTOR, etc.)

**Apoderado 2:**
- DNI_APODERADO2
- NOMBRES_APODERADO2
- etc.

### 3️⃣ Ejemplo de Registro Completo

```csv
DNI,TIPO_DOCUMENTO,APELLIDOS,NOMBRES,GENERO,FECHA_NACIMIENTO,DIRECCION,TELEFONO,EMAIL,NIVEL,GRADO,SECCION,ALECTIVO,FECHA_MATRICULA,OBSERVACIONES,DNI_APODERADO1,NOMBRES_APODERADO1,APELLIDOS_APODERADO1,TELEFONO_APODERADO1,EMAIL_APODERADO1,RELACION_APODERADO1,DNI_APODERADO2,NOMBRES_APODERADO2,APELLIDOS_APODERADO2,TELEFONO_APODERADO2,EMAIL_APODERADO2,RELACION_APODERADO2
12345678,DNI,PÉREZ GARCÍA,JUAN CARLOS,MASCULINO,2010-05-15,Av. Los Pinos 123,987654321,juan@example.com,PRIMARIA,1,A,2025,2025-03-01,Ninguna,87654321,MARÍA,PÉREZ LÓPEZ,987654322,maria@example.com,MADRE,11223344,CARLOS,PÉREZ LÓPEZ,987654323,carlos@example.com,PADRE
```

### 4️⃣ Guardar como CSV

1. En Excel: **Archivo** → **Guardar como**
2. Tipo: **CSV (delimitado por comas) (*.csv)**
3. Codificación: **UTF-8** (importante para caracteres especiales)
4. Nombre sugerido: `estudiantes_2025_primaria_1a.csv`

⚠️ **NO usar formatos XLS o XLSX**

### 5️⃣ Importar en el Sistema

1. Ir a: **Admin** → **Gestionar Matrículas** → **Importar desde Excel**
2. Arrastrar archivo CSV o hacer clic en **"Seleccionar Archivo"**
3. Clic en **"Importar Estudiantes"**
4. Esperar a que termine el proceso
5. Revisar resultados:
   - ✅ Estudiantes importados exitosamente
   - ❌ Errores encontrados (con detalle de cada uno)

---

## ⚠️ Requisitos Previos

Antes de importar, asegúrese de:

1. **Los grupos/aulas existen en el sistema**
   - Ejemplo: PRIMARIA 1 A del año 2025
   - Crear en: **Admin** → **Gestionar Grupos**

2. **Los DNI son únicos**
   - No puede haber 2 estudiantes con el mismo DNI
   - Verificar que no estén ya registrados

3. **Las fechas están en formato correcto**
   - Formato: YYYY-MM-DD
   - Correcto: 2010-05-15
   - Incorrecto: 15/05/2010

---

## ❌ Errores Comunes

### Error: "DNI duplicado"
**Causa:** El estudiante ya existe en el sistema  
**Solución:** Eliminar esa fila o usar otro DNI

### Error: "Grupo no encontrado"
**Causa:** El grupo/aula no existe en el sistema  
**Solución:** Crear el grupo primero en **Gestionar Grupos**

### Error: "Formato de fecha inválido"
**Causa:** Fecha no está en formato YYYY-MM-DD  
**Solución:** Cambiar formato (ej: 2010-05-15)

### Error: "Género inválido"
**Causa:** Valor diferente a MASCULINO o FEMENINO  
**Solución:** Usar solo MASCULINO o FEMENINO (en mayúsculas)

### Error: "Nivel inválido"
**Causa:** Valor diferente a PRIMARIA o SECUNDARIA  
**Solución:** Usar solo PRIMARIA o SECUNDARIA (en mayúsculas)

### Error: "Columna faltante"
**Causa:** Se modificaron los encabezados  
**Solución:** Usar la plantilla original sin modificar encabezados

---

## ✅ Resultados de la Importación

Al finalizar, el sistema crea automáticamente:

1. **PERSONAS** → Registro de estudiantes y apoderados
2. **ESTUDIANTES** → Registro en tabla estudiantes
3. **USUARIOS** → Usuario para cada estudiante
   - Usuario: `DNI@gmail.com`
   - Contraseña: `123456`
4. **MATRÍCULAS** → Matrícula en el grupo especificado
5. **APODERADOS** → Vinculación con apoderados
6. **CÓDIGOS QR** → Generación automática

---

## 💡 Consejos

✅ **Probar primero con 2-3 estudiantes** antes de importar grandes cantidades  
✅ **Revisar bien los DNI** (8 dígitos, únicos)  
✅ **Crear los grupos** antes de importar  
✅ **Usar MAYÚSCULAS** para nombres y apellidos  
✅ **Hacer respaldo** del archivo CSV antes de importar  
✅ **Verificar fechas** (formato YYYY-MM-DD)  
✅ **Apoderados se reutilizan** si tienen el mismo DNI  

---

## 📊 Ejemplo de Caso de Uso

### Situación:
Necesito matricular 30 estudiantes de PRIMARIA 1° A para el año 2025

### Pasos:

1. **Preparar sistema:**
   - Crear grupo: PRIMARIA 1 A 2025
   - Descargar plantilla CSV

2. **Llenar Excel:**
   - Copiar 30 filas con datos de estudiantes
   - Incluir DNI, nombres, apellidos, etc.
   - Agregar datos de apoderados (opcionales)

3. **Guardar CSV:**
   - Nombre: `primaria_1a_2025.csv`
   - Formato: CSV UTF-8

4. **Importar:**
   - Subir archivo
   - Clic en "Importar"
   - Esperar resultado

5. **Verificar:**
   - Ver lista de matrículas
   - Confirmar 30 estudiantes importados
   - Probar login con algún estudiante

---

## 🔐 Acceso de Estudiantes

Después de la importación, los estudiantes pueden ingresar con:

- **Usuario:** `DNI@gmail.com` (Ejemplo: 12345678@gmail.com)
- **Contraseña:** `123456`
- **URL:** `https://tutoria.test/index.php/login?rol=ESTUDIANTE`

Se recomienda que cambien su contraseña en el primer inicio de sesión.

---

## 📞 Soporte

Si tiene problemas:

1. Revisar archivo de errores mostrado después de importar
2. Verificar que el CSV esté bien formado
3. Probar con archivo pequeño (2-3 estudiantes) primero
4. Revisar que los grupos existan antes de importar
5. Verificar formato de fechas (YYYY-MM-DD)

---

**✨ ¡Listo! Ahora puede importar estudiantes masivamente de forma rápida y eficiente.**
