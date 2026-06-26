# Setup script for Windows (PowerShell)
# Usage: Open PowerShell as Administrator and run: .\scripts\setup-windows.ps1

# Laragon paths (auto-detect or use these defaults)
$phpPath = "C:\laragon\bin\php\php-8.3.0-nts-Win32-vs16-x64\php.exe"
$composerPath = "C:\laragon\bin\composer\composer.phar"
$npmCmd = "npm"

if (-not (Test-Path $phpPath)){
    Write-Host "PHP not found. Looking for alternative..." -ForegroundColor Yellow
    $phpPath = (Get-ChildItem "C:\laragon\bin\php" -Recurse -Filter "php.exe" | Select-Object -First 1).FullName
    if (-not $phpPath) {
        Write-Host "PHP not found in Laragon. Please ensure Laragon is installed." -ForegroundColor Red
        exit 1
    }
}

if (-not (Test-Path $composerPath)){
    Write-Host "Composer PHAR not found at $composerPath" -ForegroundColor Yellow
    $composerPath = (Get-ChildItem "C:\laragon\bin\composer" -Recurse -Filter "composer.phar" | Select-Object -First 1).FullName
    if (-not $composerPath) {
        Write-Host "Composer not found. Please install Composer in Laragon." -ForegroundColor Red
        exit 1
    }
}


Write-Host "Running project setup..." -ForegroundColor Cyan
Write-Host "PHP: $phpPath" -ForegroundColor Gray
Write-Host "Composer: $composerPath" -ForegroundColor Gray

# Ensure .env exists
if (-not (Test-Path -Path .env)){
    if (Test-Path -Path .env.example){
        Copy-Item .env.example .env
        Write-Host "Created .env from .env.example" -ForegroundColor Green
    }
}

# Ensure sqlite file exists if using sqlite
$envFile = Get-Content .env -ErrorAction SilentlyContinue
if ($envFile -match "DB_CONNECTION=sqlite"){
    $dbPath = "database/database.sqlite"
    if (-not (Test-Path -Path $dbPath)){
        New-Item -ItemType File -Path $dbPath | Out-Null
        Write-Host "Created database/database.sqlite" -ForegroundColor Green
    }
}

# Run composer install
Write-Host "Running composer install..." -ForegroundColor Cyan
& $phpPath $composerPath install --no-interaction

# Generate app key
Write-Host "Generating app key..." -ForegroundColor Cyan
& $phpPath artisan key:generate --ansi

# Run migrations
Write-Host "Running migrations..." -ForegroundColor Cyan
& $phpPath artisan migrate --force --no-interaction

# Install npm and build assets
Write-Host "Installing npm packages and building assets..." -ForegroundColor Cyan
& npm install
& npm run build

Write-Host "Setup completed. You can start the server with: & php artisan serve" -ForegroundColor Green

