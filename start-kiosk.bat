@echo off
echo ===================================
echo LifeTag System Startup
echo ===================================
echo.

REM Start Laravel in a new window
echo [1/3] Starting Laravel server...
start "Laravel Server" cmd /k "cd /d %~dp0 && php artisan serve"
timeout /t 2 /nobreak >nul

REM Start WebSocket Server in a new window
echo [2/3] Starting WebSocket server...
start "WebSocket Server" cmd /k "cd /d %~dp0nfc-tools && npm run server"
timeout /t 2 /nobreak >nul

REM Start NFC Scanner in a new window  
echo [3/3] Starting NFC scanner...
start "NFC Scanner" cmd /k "cd /d %~dp0nfc-tools && npm start"
timeout /t 1 /nobreak >nul

echo.
echo ===================================
echo All services started!
echo ===================================
echo.
echo Laravel: http://localhost:8000
echo Kiosk:   http://localhost:8000/admin/kiosk
echo.
echo Press any key to exit this window...
pause >nul
