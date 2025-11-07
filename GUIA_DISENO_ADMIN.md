# 🎨 Guía de Diseño - Panel de Administración

## ✅ Sistema de Diseño Unificado

Se ha creado un sistema de diseño consistente para todo el panel de administración.

---

## 📁 Estructura de Archivos

### Archivos de Includes (Nuevos)

```
app/Views/admin/includes/
├── header.php           ← Encabezado HTML + CSS
├── sidebar.php          ← Menú lateral
├── main_styles.php      ← Estilos principales unificados
└── footer.php           ← Scripts + cierre HTML
```

### Archivos Deprecados

❌ **NO USAR MÁS:**
- `app/Views/admin/includes/styles.php` (obsoleto)
- `app/Views/admin/includes/responsive_styles.php` (obsoleto)

---

## 🔧 Cómo Usar en Nuevas Páginas

### Plantilla Estándar para Vistas de Admin

```php
<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>

<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

<div class="main-content">
    <!-- Header de la página -->
    <div class="header">
        <div class="header-left">
            <button class="menu-toggle" id="menuToggle">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <h4>Título de la Página</h4>
                <p><?= date('l, d F Y') ?></p>
            </div>
        </div>
        <div class="header-right">
            <div class="user-profile">
                <div class="user-avatar">
                    <?= strtoupper(substr(session('usuario_nombre'), 0, 1)) ?>
                </div>
                <div class="user-info">
                    <h6><?= session('usuario_nombre') ?></h6>
                    <span>Administrador</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenido principal -->
    <div class="dashboard-content">
        <!-- Título de sección -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-icon me-2"></i>Título Sección</h2>
            <a href="#" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Nuevo
            </a>
        </div>

        <!-- Alertas flash -->
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Tu contenido aquí -->
        <div class="card">
            <div class="card-body">
                <!-- Contenido de la card -->
            </div>
        </div>
    </div>
</div>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
```

---

## 🎨 Componentes Disponibles

### 1. Cards

```html
<div class="card">
    <div class="card-header">
        <h5>Título de Card</h5>
    </div>
    <div class="card-body">
        <!-- Contenido -->
    </div>
</div>
```

### 2. Tablas

```html
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Columna 1</th>
                <th>Columna 2</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Dato 1</td>
                <td>Dato 2</td>
            </tr>
        </tbody>
    </table>
</div>
```

### 3. Botones

```html
<!-- Botón primario -->
<button class="btn btn-primary">
    <i class="bi bi-icon me-2"></i>Texto
</button>

<!-- Botón secundario -->
<button class="btn btn-secondary">Texto</button>

<!-- Botón pequeño -->
<button class="btn btn-primary btn-sm">Pequeño</button>
```

### 4. Badges

```html
<span class="badge bg-success">ACTIVO</span>
<span class="badge bg-danger">INACTIVO</span>
<span class="badge bg-warning">PENDIENTE</span>
<span class="badge bg-info">INFO</span>
```

### 5. Alerts

```html
<div class="alert alert-success">
    <i class="bi bi-check-circle-fill me-2"></i>
    Mensaje de éxito
</div>

<div class="alert alert-danger">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    Mensaje de error
</div>
```

### 6. Formularios

```html
<div class="mb-3">
    <label class="form-label">Etiqueta</label>
    <input type="text" class="form-control" placeholder="...">
</div>

<div class="mb-3">
    <label class="form-label">Select</label>
    <select class="form-select">
        <option>Opción 1</option>
        <option>Opción 2</option>
    </select>
</div>
```

---

## 🎯 Variables CSS Disponibles

```css
--primary-color: #991B1B;
--primary-dark: #7C1111;
--secondary-color: #DC2626;
--sidebar-width: 260px;
--header-height: 70px;
```

---

## 📱 Responsividad

El diseño es totalmente responsive con breakpoints en:

- **Móviles:** ≤ 576px
- **Tablets:** 577px - 768px
- **Tablets grandes:** 769px - 992px
- **Desktop pequeño:** 993px - 1200px
- **Desktop grande:** ≥ 1201px

### Características responsive:

✅ Sidebar colapsable en móvil  
✅ Botón hamburguesa automático  
✅ Overlay de fondo  
✅ Tablas con scroll horizontal  
✅ Botones adaptables  
✅ Cards responsive  

---

## 🔄 Migración de Páginas Antiguas

### Paso 1: Cambiar los includes

**Antes:**
```php
<?php include(APPPATH . 'Views/admin/includes/responsive_styles.php'); ?>
```

**Después:**
```php
<?php include(APPPATH . 'Views/admin/includes/header.php'); ?>
```

### Paso 2: Agregar sidebar y footer

```php
<?php include(APPPATH . 'Views/admin/includes/sidebar.php'); ?>

<!-- Tu contenido -->

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
```

### Paso 3: Eliminar DOCTYPE y tags HTML

Ya vienen en `header.php` y `footer.php`, elimínalos de tu vista.

---

## ✨ Mejoras Implementadas

1. **Diseño unificado** - Todas las páginas lucen consistentes
2. **Responsive completo** - Funciona perfectamente en móvil
3. **Sidebar mejorado** - Mejor organización y navegación
4. **Cards modernas** - Diseño más limpio y profesional
5. **Tablas optimizadas** - Mejor lectura de datos
6. **Animaciones suaves** - Transiciones elegantes
7. **Menu móvil funcional** - Hamburguesa con overlay
8. **Auto-dismiss alerts** - Las alertas se cierran automáticamente
9. **Scrollbar personalizado** - Sidebar con scroll estilizado
10. **User profile mejorado** - Avatar y datos del usuario

---

## 📝 Ejemplo Completo

Ver el archivo: `app/Views/admin/usuarios/index.php` como referencia de implementación correcta.

---

## 🆘 Problemas Comunes

### El sidebar no se ve

**Solución:** Verifica que estés incluyendo `sidebar.php`

### El menú móvil no funciona

**Solución:** Asegúrate de incluir `footer.php` al final

### Los estilos se ven raros

**Solución:** Usa `header.php` en lugar de includes antiguos

### Las alertas no se cierran

**Solución:** Incluye `footer.php` que tiene el script de auto-dismiss

---

## 🎓 Buenas Prácticas

1. **Siempre** usar los includes en este orden:
   - header.php
   - sidebar.php
   - Tu contenido
   - footer.php

2. **Nunca** mezclar archivos de estilos antiguos con nuevos

3. **Usar** clases de Bootstrap cuando sea posible

4. **Mantener** consistencia en los iconos de Bootstrap Icons

5. **Evitar** estilos inline, usar las clases CSS disponibles

---

## 📞 Soporte

Si encuentras problemas o necesitas nuevos componentes, revisa este documento o consulta los archivos de ejemplo en `app/Views/admin/usuarios/`.
