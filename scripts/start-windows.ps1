# Start script for Windows (PowerShell)
# Usage: run in project root: php 

Start-Process -NoNewWindow -FilePath pwsh -ArgumentList "-NoExit","-Command","php artisan serve --host=127.0.0.1 --port=8000" 
Start-Sleep -Milliseconds 500
Start-Process -NoNewWindow -FilePath pwsh -ArgumentList "-NoExit","-Command","npm run dev"

Write-Host "Started artisan server and vite (npm run dev)." -ForegroundColor Green
