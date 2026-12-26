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

## Upgrading to private uploads

1. Back up the database and `storage/app`.
2. Deploy the code and run `php artisan migrate`. Sensitive uploads fail until the `media.disk` column exists.
3. If configuration or routes are cached, rebuild both caches so that the `media_private` disk and new routes are available.
4. Run `php artisan media:secure --dry-run`, then `php artisan media:secure`. Each file is copied and verified before its public copy is deleted. The command can be repeated safely.
5. Include `storage/app/private` in file backups.
