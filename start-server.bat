@echo off
echo 🚀 Iniciando BarberCaps - PANTALLA DE INICIO
echo =============================================
title BarberCaps - inicio.html

REM Live Server - ABRIR inicio.html AUTOMÁTICO
live-server --port=8080 --host=localhost --open=inicio.html

REM Si no funciona Python:
REM python -m http.server 8080 -d inicio.html

pause