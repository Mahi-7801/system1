============================================
  Enterprise HRMS - Windows Desktop Edition
  Version 2.0.0
============================================

HOW TO RUN:

Option 1: Double-click "run.bat"
Option 2: Open command prompt and type: php launcher.php

The app will start at:
  http://127.0.0.1:8080/admin/

Login: admin / admin123

REQUIREMENTS:
- Windows 10 or 11
- PHP 8.1+ (download from https://windows.php.net/download)
- PostgreSQL extension enabled in PHP

FILES INCLUDED:
- run.bat        : Launch the application
- launcher.php   : Alternative launcher
- config/        : PHP configuration
- www/           : Web application files
- installer.nsi  : Windows installer script

TO BUILD INSTALLER:
1. Download NSIS from https://nsis.sourceforge.io
2. Open installer.nsi in NSIS
3. Compile to create EnterpriseHRMS-Setup.exe

NOTE: The app connects to the cloud database via Supabase.
No local database setup needed.

============================================
