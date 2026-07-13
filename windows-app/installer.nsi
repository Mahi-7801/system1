; Enterprise HRMS - Windows Installer
; Simply creates a desktop shortcut to the live web app
; Download NSIS from https://nsis.sourceforge.io to compile

!define PRODUCT_NAME "Enterprise HRMS"
!define PRODUCT_VERSION "2.0"
!define APP_URL "https://system1-9hqw.onrender.com"
!define ICON_URL "https://system1-9hqw.onrender.com/favicon.ico"

Name "${PRODUCT_NAME}"
OutFile "EnterpriseHRMS-Setup-${PRODUCT_VERSION}.exe"
InstallDir "$PROGRAMFILES\EnterpriseHRMS"
RequestExecutionLevel admin

; Modern UI
!include "MUI2.nsh"
!insertmacro MUI_PAGE_WELCOME
!insertmacro MUI_PAGE_DIRECTORY
!insertmacro MUI_PAGE_INSTFILES
!insertmacro MUI_PAGE_FINISH
!insertmacro MUI_LANGUAGE "English"

Section "Install Application"
    SetOutPath "$INSTDIR"

    ; Create desktop shortcut that opens the live URL
    WriteINIStr "$DESKTOP\Enterprise HRMS.url" "InternetShortcut" "URL" "${APP_URL}"
    WriteINIStr "$DESKTOP\Enterprise HRMS.url" "InternetShortcut" "IconFile" "${ICON_URL}"
    WriteINIStr "$DESKTOP\Enterprise HRMS.url" "InternetShortcut" "IconIndex" "0"

    ; Create start menu
    CreateDirectory "$SMPROGRAMS\Enterprise HRMS"
    WriteINIStr "$SMPROGRAMS\Enterprise HRMS\Enterprise HRMS.url" "InternetShortcut" "URL" "${APP_URL}"
    WriteINIStr "$SMPROGRAMS\Enterprise HRMS\Admin Panel.url" "InternetShortcut" "URL" "${APP_URL}/admin/"
    WriteINIStr "$SMPROGRAMS\Enterprise HRMS\Employee Dashboard.url" "InternetShortcut" "URL" "${APP_URL}/employee/"

    ; Write uninstaller
    WriteUninstaller "$INSTDIR\Uninstall.exe"
    WriteRegStr HKLM "Software\Microsoft\Windows\CurrentVersion\Uninstall\${PRODUCT_NAME}" "DisplayName" "${PRODUCT_NAME}"
    WriteRegStr HKLM "Software\Microsoft\Windows\CurrentVersion\Uninstall\${PRODUCT_NAME}" "UninstallString" "$INSTDIR\Uninstall.exe"
SectionEnd

Section "Uninstall"
    Delete "$DESKTOP\Enterprise HRMS.url"
    RMDir /r "$SMPROGRAMS\Enterprise HRMS"
    RMDir /r "$INSTDIR"
    DeleteRegKey HKLM "Software\Microsoft\Windows\CurrentVersion\Uninstall\${PRODUCT_NAME}"
SectionEnd
