# Deployment

Recommended: Ubuntu LTS + Nginx + PHP-FPM + MySQL/MariaDB + Redis.

Production checklist:
- `APP_ENV=production`
- `APP_DEBUG=false`
- `NEWDEBUGBAR_ENABLED=false`
- HTTPS enforced
- secure cookie settings
- `composer install --no-dev --optimize-autoloader`
- `npm ci && npm run build`
- `php artisan migrate --force`
- `php artisan config:cache`
- `php artisan route:cache`
- `php artisan view:cache`
- queue worker supervised
- scheduler configured
- backups tested
- log retention/rotation configured
- `/public` is the web root, never repository root
