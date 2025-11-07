# 📚 Sistema de Matrículas - Guía de Uso

## 🎯 Descripción del Sistema

El sistema ha sido reestructurado para centralizar la gestión de estudiantes a través del módulo de **Matrículas**, eliminando el módulo independiente de "Estudiantes".

---

## 📋 Flujo Completo de Trabajo

### **1. Gestionar Personas** 
📍 `/admin/personas`

Este es el módulo base donde se registran TODAS las personas del sistema (estudiantes, apoderados, docentes).

#### Acciones disponibles:
- ✅ **Crear persona**: Registrar datos básicos (DNI, nombres, apellidos, teléfono, etc.)
- 👁️ **Ver persona**: Visualizar información completa y roles asignados
- ✏️ **Editar persona**: Modificar datos personales
- 🗑️ **Eliminar persona**: Solo si no está vinculada como estudiante/apoderado/docente

---

### **2. Matricular Estudiante**
📍 `/admin/matriculas/crear`

Este módulo reemplaza completamente al antiguo módulo de "Estudiantes".

#### ¿Qué hace el proceso de matrícula?

1. **Seleccionar o crear persona**
   - Opción A: Buscar persona existente en la base de datos
   - Opción B: Crear nueva persona (DNI, nombres, apellidos, etc.)

2. **Generar usuario automáticamente**
   - Usuario: `nombre.apellido` (ejemplo: `juan.garcia`)
   - Contraseña: DNI del estudiante (puede cambiarse después)
   - Nivel: `ESTUDIANTE`

3. **Crear registro de estudiante**
   - Vincula la persona al rol de estudiante

4. **Asignar a grupo/aula**
   - Seleccionar año lectivo, nivel, grado y sección
   - Fecha de matrícula

5. **Generar código QR automáticamente** 🔐
   - Se crea con trigger de base de datos
   - Formato: `DNI-IDGRUPO-TIMESTAMP`
   - Usado para registro de asistencias

6. **Asignar apoderado(s)** 👨‍👩‍👧
   - Seleccionar personas existentes como apoderados
   - Definir relación: Padre, Madre, Tutor, Abuelo, Tío, etc.
   - Marcar apoderado principal
   - Se pueden asignar múltiples apoderados
   - Se genera usuario automático para cada apoderado

---

## 📱 Funcionalidades del Módulo de Matrículas

### **Lista de Matrículas** (`/admin/matriculas`)
- Ver todos los estudiantes matriculados
- Búsqueda en tiempo real
- Información: DNI, grupo, año lectivo, número de apoderados, código QR
- Acciones rápidas por estudiante

### **Ver Detalle** (`/admin/matriculas/ver/:id`)
- Información completa del estudiante
- Datos de la matrícula
- Lista de apoderados asignados con contactos
- Código QR interactivo (visualización y descarga)
- Acceso rápido al carnet digital

### **Editar Matrícula** (`/admin/matriculas/editar/:id`)
- Cambiar de grupo/aula
- Modificar fecha de matrícula
- Cambiar estado: ACTIVO, RETIRADO, TRASLADADO
- Agregar observaciones

### **Generar Carnet Digital** (`/admin/matriculas/carnet/:id`)
- Carnet imprimible con código QR
- Información del estudiante
- Grupo y año lectivo
- Listo para imprimir o descargar

---

## 🔄 Diferencias con el Sistema Anterior

| Característica | Sistema Anterior | Sistema Nuevo |
|----------------|------------------|---------------|
| **Módulo principal** | Estudiantes | Matrículas |
| **Creación de persona** | Integrado en Estudiantes | Módulo separado (Personas) |
| **Asignación de apoderado** | Solo nombre y teléfono (texto) | Vinculación real con persona + usuario |
| **Generación de QR** | Manual o en registro | Automático con trigger BD |
| **Usuario del estudiante** | Manual | Automático (nombre.apellido) |
| **Usuario del apoderado** | No se creaba | Automático al asignar |
| **Múltiples apoderados** | No soportado | ✅ Soportado |
| **Relación con apoderado** | No definida | Padre, Madre, Tutor, etc. |

---

## 🚀 Guía Paso a Paso: Primera Matrícula

### **Paso 1: Crear Personas Necesarias**
1. Ir a `/admin/personas`
2. Crear persona del estudiante (con DNI único)
3. Crear persona(s) del/los apoderado(s)

### **Paso 2: Realizar Matrícula**
1. Ir a `/admin/matriculas`
2. Clic en "Nueva Matrícula"
3. Seleccionar estudiante existente o crear nuevo
4. Seleccionar grupo/aula
5. Agregar apoderado(s):
   - Buscar persona en la lista
   - Seleccionar relación (Padre, Madre, etc.)
   - Marcar como principal (opcional)
   - Agregar más apoderados si es necesario
6. Clic en "Guardar Matrícula"

### **Paso 3: Verificar**
1. El sistema redirige a vista de detalle
2. Verificar que el código QR se generó automáticamente
3. Ver carnet digital
4. Confirmar que los apoderados están asignados

---

## 🔐 Códigos QR

### ¿Cómo se generan?
- **Automáticamente** al crear la matrícula
- Usa un **trigger de base de datos**
- Formato: `DNI-IDGRUPO-TIMESTAMP`
- Ejemplo: `12345678-5-1699123456`

### ¿Para qué sirven?
- Registro de asistencias con escáner QR
- Identificación única del estudiante
- Incluido en el carnet digital
- Vinculado al grupo/aula

---

## 👥 Gestión de Apoderados

### Características:
- ✅ Un estudiante puede tener **múltiples apoderados**
- ✅ Un apoderado puede tener **múltiples estudiantes**
- ✅ Se define la **relación** (Padre, Madre, Tutor, Abuelo, Tío, Hermano, Otro)
- ✅ Se puede marcar un **apoderado principal**
- ✅ Cada apoderado recibe su **usuario y contraseña**

### Tipos de relación disponibles:
- PADRE
- MADRE
- TUTOR
- ABUELO/A
- TÍO/A
- HERMANO/A
- OTRO

---

## 📊 Estados de Matrícula

| Estado | Descripción |
|--------|-------------|
| **ACTIVO** | Estudiante matriculado y asistiendo |
| **RETIRADO** | Estudiante retirado del colegio |
| **TRASLADADO** | Estudiante trasladado a otra institución |

---

## 🎨 Navegación del Sistema

```
Dashboard Admin
│
├── Gestionar Personas
│   ├── Lista de personas
│   ├── Nueva persona
│   ├── Ver detalle
│   └── Editar persona
│
├── Matrículas
│   ├── Lista de matrículas
│   ├── Nueva matrícula
│   │   ├── Seleccionar/Crear estudiante
│   │   ├── Asignar grupo
│   │   └── Asignar apoderado(s)
│   ├── Ver detalle (con QR)
│   ├── Editar matrícula
│   └── Generar carnet
│
└── Docentes
    └── (Sin cambios)
```

---

## ⚠️ Notas Importantes

1. **No eliminar personas con roles activos**: Una persona vinculada como estudiante, apoderado o docente no puede eliminarse.

2. **DNI único**: Cada persona debe tener un DNI único en el sistema.

3. **Usuarios automáticos**: 
   - Estudiantes: `nombre.apellido`
   - Apoderados: `nombre.apellido`
   - Contraseña por defecto: DNI de la persona

4. **Códigos QR únicos**: Se generan automáticamente y no deben editarse manualmente.

5. **Módulo Estudiantes descontinuado**: Ya no se usa, toda gestión es por Matrículas.

---

## 🐛 Solución de Problemas

### "No se generó el código QR"
- Verificar que el trigger de BD esté activo
- El QR se genera al insertar en tabla `matriculas`
- Revisar logs de la base de datos

### "No aparece el apoderado en la lista"
- Verificar que la persona exista en `/admin/personas`
- La persona no debe ser un estudiante activo
- Actualizar página y volver a intentar

### "Usuario ya existe"
- El sistema detecta usuarios duplicados
- Se reutiliza el usuario existente
- No genera error, continúa el proceso

---

## 📞 Soporte

Para más información o reportar problemas, contactar al administrador del sistema.

---

**Fecha de actualización**: Noviembre 2025  
**Versión del sistema**: 2.0 - Módulo de Matrículas Integrado
