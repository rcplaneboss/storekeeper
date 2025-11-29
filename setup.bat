@echo off
REM StoreKeeper Guard Setup Script for Windows

echo ================================
echo StoreKeeper Guard Setup
echo ================================
echo.

REM Check PHP
where php >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: PHP is not installed or not in PATH
    pause
    exit /b 1
)

for /f "tokens=*" %%i in ('php -v') do (
    echo ✓ PHP detected: %%i
    goto php_ok
)

:php_ok
REM Create required directories
echo Creating directories...
if not exist "database" mkdir database
if not exist "public\js" mkdir public\js
if not exist "public\css" mkdir public\css
if not exist "logs" mkdir logs

REM Copy .env if not exists
if not exist ".env" (
    echo Creating .env file...
    type nul > .env
    echo DB_HOST=localhost>> .env
    echo DB_USER=root>> .env
    echo DB_PASS=>> .env
    echo DB_NAME=storekeeper_guard>> .env
    echo.
    echo ⚠ Please edit .env with your database credentials
)

REM Run database setup
echo.
echo Setting up database...
php database/setup.php

echo.
echo ================================
echo ✓ Setup Complete!
echo ================================
echo.
echo Next steps:
echo 1. Edit .env file with your database credentials
echo 2. Run: php -S localhost:8000 -t public
echo 3. Visit: http://localhost:8000/views/login.html
echo.
echo Default credentials:
echo   Admin: admin / admin123
echo   Staff: staff / staff123
echo.
pause
