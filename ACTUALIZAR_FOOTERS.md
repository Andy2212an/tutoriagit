# Script para Actualizar Footers

## Archivos a actualizar

Reemplazar en todos los archivos index.php:

```
    </div>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        
        menuToggle?.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
        });
        
        sidebarOverlay?.addEventListener('click', function() {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
        });
    </script>
</body>
</html>
```

POR:

```
    </div>

<?php include(APPPATH . 'Views/admin/includes/footer.php'); ?>
```

## Lista de archivos:
- personas/index.php
- docentes/index.php
- grupos/index.php
- calendarizaciones/index.php
- matriculas/index.php
- asistencias/index.php
- horarios/index.php
- reportes/index.php
- estudiantes/index.php
