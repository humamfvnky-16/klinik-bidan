#!/bin/bash

# Quick start script for Windows (PowerShell/Bash)

PHP_PATH="C:\laragon\bin\php\php-8.3.26-Win32-vs16-x64\php.exe"

echo "Starting Klinik Bidan Development Environment..."
echo ""

# Start PHP server
echo "Starting PHP server on http://localhost:8000..."
$PHP_PATH artisan serve --host=127.0.0.1 --port=8000 &

# Start Vite
sleep 2
echo "Starting Vite dev server..."
npm run dev &

# Wait for servers to start
sleep 3

# Open browser
echo ""
echo "========================================"
echo "Klinik Bidan - Development Started"
echo "========================================"
echo "Server: http://localhost:8000"
echo "Vite: http://localhost:5173"
echo ""
echo "Demo Credentials:"
echo "  Super Admin: superadmin@klinikbidan.id / password123"
echo "  Admin: admin@klinikbidan.id / password123"
echo "  Patient: pasien@klinikbidan.id / password123"
echo ""
echo "Press Ctrl+C to stop all servers"
echo "========================================"
echo ""

wait
