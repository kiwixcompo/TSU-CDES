@echo off
setlocal enabledelayedexpansion
cd /d "%~dp0"

set "REPO_URL=https://github.com/kiwixcompo/TSU-CDES.git"
set "BRANCH=main"
REM Optional: Paste your cPanel Git Webhook URL below if you want this script to trigger cPanel pull/deploy directly.
REM (If you already set up a GitHub Webhook -> cPanel, GitHub will trigger cPanel automatically on push.)
set "CPANEL_WEBHOOK_URL="

echo ==================================================
echo   TSU CDES - Build, Git Push ^& cPanel Deploy
echo ==================================================
echo.

where git >nul 2>&1
if errorlevel 1 (
    echo [ERROR] Git is not installed or not in PATH.
    pause
    exit /b 1
)

where npm >nul 2>&1
if errorlevel 1 (
    echo [ERROR] npm is not installed or not in PATH.
    pause
    exit /b 1
)

echo [1/4] Building static site for cPanel (no Node needed on server)...
call npm run build:cpanel
if errorlevel 1 (
    echo.
    echo [ERROR] Static build failed. Aborting push.
    pause
    exit /b 1
)

echo.
echo [2/4] Checking Git repository...
if not exist ".git" (
    echo Initializing Git repository...
    git init
    git branch -M %BRANCH%
    git remote add origin %REPO_URL%
) else (
    git remote get-url origin >nul 2>&1
    if errorlevel 1 (
        git remote add origin %REPO_URL%
    ) else (
        git remote set-url origin %REPO_URL%
    )
    git checkout -B %BRANCH% >nul 2>&1
)

echo.
echo [3/4] Staging and committing changes...
git add -A

git diff --cached --quiet
if %errorlevel%==0 (
    echo No new changes to commit.
) else (
    set "COMMIT_MSG="
    set /p "COMMIT_MSG=Enter commit message (or press Enter for auto message): "
    if "!COMMIT_MSG!"=="" (
        for /f "delims=" %%t in ('powershell -NoProfile -Command "Get-Date -Format 'yyyy-MM-dd HH:mm'"') do set "TIMESTAMP=%%t"
        set "COMMIT_MSG=Update TSU CDES site (!TIMESTAMP!)"
    )
    git commit -m "!COMMIT_MSG!"
    if errorlevel 1 (
        echo [ERROR] Git commit failed. Check git user.name / user.email config.
        pause
        exit /b 1
    )
)

echo.
echo [4/4] Pushing to %REPO_URL% (%BRANCH%)...
git push -u origin %BRANCH%
if errorlevel 1 (
    echo.
    echo [WARNING] Normal push was rejected (remote has commits not in local repo).
    set /p "FORCE_CONFIRM=Force push local build to %BRANCH%? (y/N): "
    if /i "!FORCE_CONFIRM!"=="y" (
        git push -u origin %BRANCH% --force
        if errorlevel 1 (
            echo [ERROR] Force push failed.
            pause
            exit /b 1
        )
    ) else (
        echo Push cancelled.
        pause
        exit /b 1
    )
)

if not "%CPANEL_WEBHOOK_URL%"=="" (
    echo.
    echo Triggering cPanel webhook...
    curl -s -X POST "%CPANEL_WEBHOOK_URL%"
    echo.
)

echo.
echo ==================================================
echo   DONE! Pushed to GitHub (%BRANCH%).
echo   cPanel will deploy from .cpanel.yml when synced.
echo ==================================================
pause
