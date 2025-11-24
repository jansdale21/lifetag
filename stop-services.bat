@echo off
echo ========================================
echo   Stopping LifeTag Services
echo ========================================
echo.

REM Kill all PHP processes
taskkill /F /IM php.exe >nul 2>&1

if "%ERRORLEVEL%"=="0" (
    echo All LifeTag services stopped successfully!
) else (
    echo No LifeTag services were running.
)

echo.
pause
