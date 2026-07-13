; Enterprise HRMS - Windows Installer (NSIS)
; For use with NSIS: https://nsis.sourceforge.io/

!define PRODUCT_NAME "Enterprise HRMS Desktop Agent"
!define PRODUCT_VERSION "2.0.0"
!define PRODUCT_PUBLISHER "Enterprise HRMS"
!define PRODUCT_WEB_SITE "https://enterprisehrms.com"

Name "${PRODUCT_NAME} ${PRODUCT_VERSION}"
OutFile "EnterpriseHRMS-Setup-${PRODUCT_VERSION}.exe"
InstallDir "$PROGRAMFILES\EnterpriseHRMS"
InstallDirRegKey HKLM "Software\${PRODUCT_NAME}" ""
RequestExecutionLevel admin

; Pages
Page components
Page directory
Page instfiles

; Sections
Section "Desktop Agent (Required)"
    SectionIn RO
    SetOutPath "$INSTDIR"
    File "..\DesktopAgent\bin\Release\*.*"
    CreateDirectory "$SMPROGRAMS\Enterprise HRMS"
    CreateShortCut "$SMPROGRAMS\Enterprise HRMS\Desktop Agent.lnk" "$INSTDIR\DesktopAgent.exe"
    CreateShortCut "$DESKTOP\Enterprise HRMS.lnk" "$INSTDIR\DesktopAgent.exe"
    WriteUninstaller "$INSTDIR\Uninstall.exe"
SectionEnd

Section "Start with Windows"
    WriteRegStr HKCU "Software\Microsoft\Windows\CurrentVersion\Run" "EnterpriseHRMS" "$INSTDIR\DesktopAgent.exe"
SectionEnd

Section "Desktop Shortcut"
    CreateShortCut "$DESKTOP\Enterprise HRMS.lnk" "$INSTDIR\DesktopAgent.exe"
SectionEnd

; Uninstall
Section "Uninstall"
    Delete "$INSTDIR\*.*"
    RMDir "$INSTDIR"
    Delete "$SMPROGRAMS\Enterprise HRMS\*.*"
    RMDir "$SMPROGRAMS\Enterprise HRMS"
    Delete "$DESKTOP\Enterprise HRMS.lnk"
    DeleteRegKey HKCU "Software\Microsoft\Windows\CurrentVersion\Run" "EnterpriseHRMS"
SectionEnd
