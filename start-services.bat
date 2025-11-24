@echo off
echo ========================================
echo   LifeTag Development Server Starter
echo ========================================
echo.

REM Check if already running
tasklist /FI "IMAGENAME eq php.exe" 2>NUL | find /I /N "php.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo Warning: PHP processes are already running.
    echo.
)

echo Starting services...
echo.

REM Start Laravel server
echo [1/3] Starting Laravel web server on http://localhost:8000
start "LifeTag Web Server" cmd /k "php artisan serve"
timeout /t 2 /nobreak >nul

REM Start Queue Worker
echo [2/3] Starting Queue Worker for emails and jobs
start "LifeTag Queue Worker" cmd /k "php artisan queue:work --tries=3"
timeout /t 2 /nobreak >nul

REM Start Scheduler
echo [3/3] Starting Task Scheduler for automated notifications
start "LifeTag Scheduler" cmd /k "php artisan schedule:work"
timeout /t 2 /nobreak >nul

echo.
echo ========================================
echo   All services started successfully!
echo ========================================
echo.
echo Services running:
echo   - Web Server:    http://localhost:8000
echo   - Queue Worker:  Processing emails and jobs
echo   - Scheduler:     Running at 9 AM and 2 PM daily
echo.
echo Press any key to view the web server log...
echo (Close terminal windows to stop services)
pause >nul
