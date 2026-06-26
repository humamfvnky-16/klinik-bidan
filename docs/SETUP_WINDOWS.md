Windows setup (quick)

1. Install PHP (8.3+), Composer, Node.js
   - PHP: https://windows.php.net/download
   - Composer: https://getcomposer.org/download/
   - Node.js: https://nodejs.org/en/download/

2. Open PowerShell in project root and run one of these commands:

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File .\scripts\setup-windows.ps1
```

or from Command Prompt:

```cmd
scripts\setup-windows.bat
```

This script runs `composer install`, generates the app key, runs migrations, and builds front-end assets.

If you prefer manual steps:

```powershell
composer install
php artisan key:generate
php artisan migrate
npm install
npm run build
```

If `composer` is not recognized, install Composer or use the full path to `composer.phar`.
If you use Laragon, add its PHP directory to PATH or run Composer with `php` and the full path to `composer.phar`.

Start dev servers:

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File .\scripts\start-windows.ps1
```

or from Command Prompt:

```cmd
scripts\start-windows.bat
```

Notes:
- The project defaults to `DB_CONNECTION=mysql` if `.env` is configured for MySQL. To use SQLite, set `DB_CONNECTION=sqlite` and `DB_DATABASE=database/database.sqlite` in `.env`.
- If migrations fail, ensure database credentials in `.env` are correct or switch to SQLite for local development.
