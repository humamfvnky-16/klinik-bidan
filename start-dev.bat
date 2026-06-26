@echo off
REM Quick start script for Windows

title Klinik Bidan - Development Server

REM Start PHP server in one terminal
start cmd /k "cd %~dp0 && C:\laragon\bin\php\php-8.3.26-Win32-vs16-x64\php.exe artisan serve --host=127.0.0.1 --port=8000"

REM Wait a moment, then start Vite dev server
timeout /t 2 /nobreak
start cmd /k "cd %~dp0 && npm run dev"

REM Open browser
timeout /t 3 /nobreak
start http://localhost:8000

echo.
echo ======================================
echo Klinik Bidan - Development Started
echo ======================================
echo Server: http://localhost:8000
echo Vite: http://localhost:5173 (auto-reload)
echo.
echo Demo Credentials:
echo   Super Admin: superadmin@klinikbidan.id / password123
echo   Admin: admin@klinikbidan.id / password123
echo   Patient: pasien@klinikbidan.id / password123
echo.
