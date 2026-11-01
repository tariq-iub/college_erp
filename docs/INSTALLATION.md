# Installation

## Requirements
- PHP 8.3+
- Composer 2.x
- Node.js 20+
- MySQL 8+ or supported MariaDB
- PHP extensions required by Laravel

## Fresh installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Create the database, then configure `DB_*`.

For local development only, set:

```dotenv
INITIAL_ADMIN_EMAIL=admin@example.test
INITIAL_ADMIN_PASSWORD="Change-This-Strong-Password!"
NEWDEBUGBAR_ENABLED=true
```

Run:

```bash
php artisan migrate --seed
npm install
npm run build
php artisan optimize:clear
php artisan test
php artisan serve
```

## Package notes

The project declares:
- `spatie/laravel-activitylog` for audit events only.
- `newdebugbar/newdebugbar` as a **dev dependency**. It is restricted to the package's allowed environments (local by default) and can be overridden with `NEWDEBUGBAR_ENABLED`.

There is deliberately no `spatie/laravel-permission`.

## Production

Never set an initial admin password in source control. Create the production super administrator through a controlled deployment procedure or one-time secure command/process, then remove any temporary secret from the environment.

Use:
```bash
composer install --no-dev --prefer-dist --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Ensure `APP_ENV=production`, `APP_DEBUG=false`, `NEWDEBUGBAR_ENABLED=false`, HTTPS cookies, queue workers, backups, and log rotation.
