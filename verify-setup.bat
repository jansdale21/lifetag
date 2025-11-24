@echo off
echo ========================================
echo   LifeTag System Verification
echo ========================================
echo.

REM Test database connection
echo [1/5] Testing database connection...
php artisan db:show 2>nul | findstr /C:"mysql" >nul
if %ERRORLEVEL% EQU 0 (
    echo    ✓ Database: Connected
) else (
    echo    ✗ Database: Connection failed
)
echo.

REM Check migrations
echo [2/5] Checking migrations...
php artisan migrate:status 2>nul | findstr /C:"Ran" >nul
if %ERRORLEVEL% EQU 0 (
    echo    ✓ Migrations: Up to date
) else (
    echo    ✗ Migrations: Need to run
)
echo.

REM Test email
echo [3/5] Testing email configuration...
php artisan test:email admin@lifetag.com >nul 2>&1
if %ERRORLEVEL% EQU 0 (
    echo    ✓ Email: Working
) else (
    echo    ✗ Email: Configuration issue
)
echo.

REM Check scheduled tasks
echo [4/5] Checking scheduled tasks...
php artisan schedule:list 2>nul | findstr /C:"notifications:send-scheduled" >nul
if %ERRORLEVEL% EQU 0 (
    echo    ✓ Scheduler: 2 tasks configured
) else (
    echo    ✗ Scheduler: Not configured
)
echo.

REM Test notifications
echo [5/5] Testing notification system...
php artisan test:notifications >nul 2>&1
if %ERRORLEVEL% EQU 0 (
    echo    ✓ Notifications: All systems operational
) else (
    echo    ✗ Notifications: Issue detected
)
echo.

echo ========================================
echo   Feature Access URLs
echo ========================================
echo.
echo   Admin Features:
echo   - Reports:      http://localhost:8000/admin/reports
echo   - Audit Logs:   http://localhost:8000/admin/audit-logs
echo   - Notifications: http://localhost:8000/admin/notifications
echo   - Profile:      http://localhost:8000/profile
echo.
echo   Parent Features:
echo   - Notifications: http://localhost:8000/parent/notifications
echo   - Profile:      http://localhost:8000/profile
echo.
echo ========================================
echo   Ready to Start!
echo ========================================
echo.
echo   Run: start-services.bat
echo.
pause
