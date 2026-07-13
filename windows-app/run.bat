@echo off
title Enterprise HRMS - Desktop Edition
color 0B

echo ============================================
echo   Enterprise HRMS - Desktop Edition v2.0
echo ============================================
echo.
echo [*] Starting application...
echo.

:: Check if PHP is installed
where php >nul 2>nul
if %errorlevel% neq 0 (
    echo [ERROR] PHP not found!
    echo.
    echo Please install PHP 8.1+ from:
    echo https://windows.php.net/download
    echo.
    echo Make sure to add PHP to your PATH.
    pause
    exit /b 1
)

:: Start PHP server in background
start /B php -S 127.0.0.1:8080 -t "%~dp0www" -c "%~dp0config\php.ini" > server.log 2>&1

:: Wait for server to start
echo [*] Starting server on http://127.0.0.1:8080
timeout /t 2 /nobreak >nul

:: Open browser
echo [*] Opening application in your browser...
start http://127.0.0.1:8080/admin/

echo.
echo ============================================
echo   App is running at: http://127.0.0.1:8080
echo   Login: admin / admin123
echo.
echo   Close this window to stop the server
echo ============================================
echo.

:: Wait for user to close
pause

:: Kill PHP server when window closes
taskkill /f /im php.exe >nul 2>nul
echo [*] Server stopped.
exit
