@echo off
setlocal enabledelayedexpansion
:: TSU CDES - Git Auto-Sync & Deploy Tool
cd /d "%~dp0"

echo ==============================================
echo   TSU CDES - Git Backup ^& Server Deploy Tool
echo ==============================================
echo.

:: Check if git is installed
where git >nul 2>nul
if %errorlevel% neq 0 (
    echo [ERROR] Git is not installed or not in PATH. Please install Git first.
    pause
    exit /b 1
)

:: Build static site for cPanel (no Node needed on server)
echo [INFO] Building static site for cPanel...
call npm run build:cpanel
if %errorlevel% neq 0 (
    echo [ERROR] Static build failed. Aborting push.
    pause
    exit /b 1
)
echo.

:: Check if repository directory is initialized
if not exist ".git" (
    echo [INFO] Git repository not initialized. Initializing now...
    git init
    git branch -M main
    echo.
)

:: Check remote origin configuration
git remote get-url origin >nul 2>nul
if %errorlevel% neq 0 (
    echo [INFO] GitHub Remote URL is not configured. Setting to TSU-CDES repo...
    git remote add origin https://github.com/kiwixcompo/TSU-CDES.git
    echo.
)

:: Backup and push changes
echo [INFO] Adding all changes to commit stage...
git add .

echo [INFO] Creating backup commit...
git commit -m "Auto backup & deploy: %date% %time%"

echo [INFO] Pushing changes to main branch on GitHub...
git push -u origin main

if %errorlevel% equ 0 (
    echo.
    echo ==============================================
    echo [SUCCESS] Your work has been pushed to GitHub successfully!
    echo ==============================================
    echo.
    echo [INFO] Now click "Update from Remote" and "Deploy HEAD Commit" in cPanel Git Version Control.
) else (
    echo.
    echo [WARNING] Normal push was rejected ^(remote has older commits^).
    set /p "FORCE_CONFIRM=Force push local build to main? (y/N): "
    if /i "!FORCE_CONFIRM!"=="y" (
        git push -u origin main --force
        if %errorlevel% equ 0 (
            echo.
            echo ==============================================
            echo [SUCCESS] Force pushed to GitHub successfully!
            echo ==============================================
            echo.
            echo [INFO] Now click "Update from Remote" and "Deploy HEAD Commit" in cPanel Git Version Control.
        ) else (
            echo [ERROR] Force push failed. Check internet access and GitHub authorization.
        )
    ) else (
        echo [WARNING] Push cancelled.
    )
)
echo.
pause
