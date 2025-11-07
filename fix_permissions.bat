@echo off
echo Arreglando permisos...
icacls "c:\laragon\www\Tutoria\writable" /grant Everyone:(OI)(CI)F /T
icacls "c:\laragon\www\Tutoria\public" /grant Everyone:(OI)(CI)R /T
echo.
echo Listo! Presiona una tecla para cerrar...
pause > nul
