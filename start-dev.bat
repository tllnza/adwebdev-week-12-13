@echo off
echo Starting CodeIgniter 4 Development Server...
echo Opening Google Chrome at http://localhost:8080

REM Get the path to Google Chrome
for /f "tokens=2*" %%a in ('reg query "HKEY_LOCAL_MACHINE\SOFTWARE\Microsoft\Windows\CurrentVersion\App Paths\chrome.exe" /ve 2^>nul') do (
    set CHROME_PATH=%%b
)

REM If not found in HKLM, try HKCU
if not defined CHROME_PATH (
    for /f "tokens=2*" %%a in ('reg query "HKEY_CURRENT_USER\SOFTWARE\Microsoft\Windows\CurrentVersion\App Paths\chrome.exe" /ve 2^>nul') do (
        set CHROME_PATH=%%b
    )
)

REM If Chrome is found, open it
if defined CHROME_PATH (
    start "" "%CHROME_PATH%" "http://localhost:8080"
) else (
    echo Chrome not found in registry. Please open http://localhost:8080 manually in your browser.
)

REM Start the development server
php spark serve
