# Migration notes — RBAC foundation to Nwidart modules

## Actual changes
- Preserved existing `App\Models\User`, auth controllers, `EnsureMenuAccess`, `EnsureActiveUser`, `config/rbac.php`, route names, role/menu pivot tables, and all existing migration files.
- Moved existing RBAC admin controllers, RBAC services, Role and Menu models into `Modules/IdentityAccess/app/` with updated namespaces.
- Moved admin route definitions from `routes/web.php` to `Modules/IdentityAccess/routes/web.php` and registered through `IdentityAccessServiceProvider`.
- Existing Blade templates remain under `resources/views/admin` to preserve layout and include paths; these can be migrated later with regression tests.
- Added `nwidart/laravel-modules` requirement and module status configuration; added planned **disabled** domain module folders.

## Important deployment steps
1. Back up database and project before upgrading.
2. Run `composer update nwidart/laravel-modules --with-all-dependencies` (or `composer install` after a lockfile is generated and committed).
3. Run `composer dump-autoload`.
4. Run `php artisan module:list` and `php artisan route:list` to check module registration.
5. Run `php artisan test`; verify all login, RBAC, role/menu CRUD, sidebar and unauthorized direct URL tests.
6. Run `php artisan migrate:status` before attempting any migrations; **do not reset or refresh a populated database**.

## Caveats
- Package installation and test execution were not possible in this environment because Composer/dependencies were not available. This ZIP is a **migration candidate, not a verified production deployment**.
- Composer lockfile, if present, must be regenerated to match the newly added package requirement.
- Existing migrations intentionally remain in root `database/migrations` so their execution history is preserved and fresh-install order remains stable.
- Existing placeholder Finance and Reports routes are not completed ERP modules.
- Review module compatibility and provider route registration against the installed Nwidart release before deployment.
