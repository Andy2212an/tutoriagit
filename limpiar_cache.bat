@echo off
echo ============================================
echo Limpiando cache de CodeIgniter...
echo ============================================
echo.

REM Eliminar caché
rmdir /s /q "writable\cache" 2>nul
mkdir "writable\cache"

REM Eliminar logs antiguos
del /q "writable\logs\*.log" 2>nul
del /q "writable\logs\*.php" 2>nul

REM Eliminar sesiones
del /q "writable\session\*" 2>nul

echo.
echo ============================================
echo Cache limpiada exitosamente!
echo ============================================
echo.
echo Ahora abre el navegador y presiona Ctrl+Shift+R
echo para recargar la pagina sin cache.
echo.
pause
