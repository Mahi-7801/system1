@echo off
title Enterprise HRMS - Setup Shortcuts
color 0B

echo ============================================
echo   Enterprise HRMS - Desktop Shortcut Setup
echo ============================================
echo.

set URL=https://system1-9hqw.onrender.com

:: Create Desktop Shortcut
echo [*] Creating Desktop shortcut...
mshta vbscript:CreateObject("WScript.Shell").CreateShortcut("%USERPROFILE%\Desktop\Enterprise HRMS.lnk").TargetPath:="%URL%":Close
>> "%USERPROFILE%\Desktop\Enterprise HRMS.url" (
echo [InternetShortcut]
echo URL=%URL%
)

:: Create Start Menu Shortcuts
echo [*] Creating Start Menu shortcuts...
if not exist "%APPDATA%\Microsoft\Windows\Start Menu\Programs\Enterprise HRMS" mkdir "%APPDATA%\Microsoft\Windows\Start Menu\Programs\Enterprise HRMS"

>> "%APPDATA%\Microsoft\Windows\Start Menu\Programs\Enterprise HRMS\Enterprise HRMS.url" (
echo [InternetShortcut]
echo URL=%URL%
)

>> "%APPDATA%\Microsoft\Windows\Start Menu\Programs\Enterprise HRMS\Admin Panel.url" (
echo [InternetShortcut]
echo URL=%URL%/admin/
)

>> "%APPDATA%\Microsoft\Windows\Start Menu\Programs\Enterprise HRMS\Employee Dashboard.url" (
echo [InternetShortcut]
echo URL=%URL%/employee/
)

echo.
echo ============================================
echo   ✅ Installation Complete!
echo ============================================
echo.
echo   Shortcuts created:
echo   - Desktop: Enterprise HRMS
echo   - Start Menu: Enterprise HRMS folder
echo.
echo   The app is live at:
echo   %URL%
echo.
echo   Login: admin / admin123
echo.
echo ============================================
pause
