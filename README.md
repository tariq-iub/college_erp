# College ERP

College ERP is an **in-progress, modular college enterprise resource planning and management system** built on Laravel 12. The current repository provides an Identity and Access Management foundation based on custom **User → Role → Menu** authorization; it does **not** yet contain a complete college ERP implementation.

> [!WARNING]
> This snapshot is a migration candidate. See the enabled modules and validation status below.

## What is implemented

- Session authentication: login, logout, forgot-password, and password-reset routes.
- User, role, and hierarchical menu administration.
- Multiple roles per user and multiple menus per role.
- Named-route and wildcard route-pattern authorization.
- Active-user, active-role, and active-menu enforcement.
- Per-user RBAC caching with explicit invalidation after RBAC changes.
- A centralized Super Administrator bypass and guards against removing the last active super administrator.
- Menu-driven Bootstrap sidebar generation.
- Auditing through `spatie/laravel-activitylog`, including login events, RBAC changes, and throttled denied-route events.
- Security headers, CSRF protection, Form Request validation, soft deletes, and sensitive audit-value redaction.
- Dashboard statistics and demonstration-only Finance, Payment Voucher, and Reports pages.

`spatie/laravel-permission` is intentionally **not** used. Spatie Activitylog is used only for audit records.

## Module status

Module enablement is controlled by [`modules_statuses.json`](modules_statuses.json) and discovered through `nwidart/laravel-modules`.

| Module | Status | Scope in this repository |
|---|---|---|
| `IdentityAccess` | Enabled | RBAC models, services, admin controllers, and admin routes |
| DataLibrary | Enabled | Institutions, universities, program levels, faculties, fee heads and fee templates |
| Academics | Enabled | Catalog programs, academic sessions and session programs |
| `Admissions` | Disabled / planned | Manifest and placeholder README only |
| Students | Enabled | Student directory, registration and admission-test marks |
| FacultyHR | Enabled | Employees and designations |
| `AcademicsAssessment` | Disabled / planned | Manifest and placeholder README only |
| `Payroll` | Disabled / planned | Manifest and placeholder README only |
| FinanceAccounting | Enabled | Enrollments, fee packages, installments, challans and payments |
| `Expenses` | Disabled / planned | Manifest and placeholder README only |
| `BankReconciliation` | Disabled / planned | Manifest and placeholder README only |
| `ReportsAnalytics` | Disabled / planned | Manifest and placeholder README only |
| `WorkflowVisualization` | Disabled / planned | Manifest and placeholder README only |

The `/finance`, `/finance/payment-vouchers`, and `/reports` routes are authorization demonstrations in the core application. The student finance workflows use separate enrollment, challan, and payment routes.

See [Module roadmap](docs/MODULE_ROADMAP.md) and [Module dependencies](docs/MODULE_DEPENDENCIES.md) before implementing another domain module.

## Authorization model

Every protected request passes through:

```text
Authentication
  → active user check
  → named route lookup
  → active roles
  → union of active menus assigned to those roles
  → route-name/pattern match
  → controller or HTTP 403
```

Important behavior:

- A user's effective access is the de-duplicated union of menus assigned to all active roles.
- `route_name` is the navigation target; `route_pattern` is the authorization pattern (for example, `admin.users.*`).
- Protected routes must be named. `EnsureMenuAccess` rejects unnamed protected routes.
- `is_active=false` revokes menu authorization and removes the menu from navigation.
- `is_visible=false` removes an active menu from navigation but does **not** revoke its route access.
- Sidebar visibility is not a security boundary; backend middleware makes the access decision.
- Denied direct URL attempts return HTTP 403 and are written to the activity log with rate limiting.
- The configured `super-admin` role bypasses menu checks centrally through `AuthorizationService`.

Configuration is in [`config/rbac.php`](config/rbac.php). The implementation is under [`Modules/IdentityAccess`](Modules/IdentityAccess).

The default `DatabaseSeeder` calls `MenuSeeder` before assigning baseline role grants. To install or update the default menu records separately, run `php artisan db:seed --class=MenuSeeder`. It creates missing Data Library, Academics, Students, Faculty and HR, Finance, Reports, and Administration entries without replacing existing IDs or grants. Existing custom names, visibility, active status, and deleted state are retained. The seeder also corrects the documented Data Library and Academics placements and updates the legacy Students directory route. New menu entries must be assigned to existing roles in Administration; running `MenuSeeder` alone does not grant access.

The enrollment, challan, and payment routes currently use authentication and active-user middleware but not menu-access middleware; assigning their menu entries controls sidebar visibility, not direct-route authorization. The installment page is reached from an enrollment because it requires a fee package.

## Technology stack

| Area | Technology |
|---|---|
| Backend | PHP 8.3+, Laravel 12 |
| Modules | `nwidart/laravel-modules` 12 |
| Database | MySQL 8+ or compatible MariaDB; SQLite in tests |
| Audit log | `spatie/laravel-activitylog` 4 |
| Frontend | Blade, Bootstrap 5, Bootstrap Icons, Sass, Axios |
| Assets | Vite 7 |
| Testing | PHPUnit 11 / Laravel test runner |
| Local diagnostics | [`newdebugbar/newdebugbar`](https://github.com/newdebugbar/newdebugbar) (development dependency) |

The example environment uses database-backed cache, sessions, and queues.

## Project structure

```text
app/
├── Http/                    # Core auth controllers, middleware, and requests
├── Listeners/               # Authentication audit listeners
├── Models/User.php          # Authenticatable user model
├── Observers/               # RBAC cache invalidation hooks
└── Providers/               # Service bindings, observers, gates, Blade directives

Modules/
├── IdentityAccess/
│   ├── app/Http/Controllers/Admin/
│   ├── app/Models/          # Role and Menu
│   ├── app/Services/        # Authorization, menu, cache, audit, safety services
│   ├── app/Providers/
│   └── routes/web.php       # /admin users, roles, menus, and activity logs
└── <planned modules>/       # Disabled manifests and status READMEs only

database/
├── migrations/              # Core, RBAC, pivot, session, queue, cache, and audit tables
└── seeders/                 # Roles, menus, mappings, and optional local administrator

resources/
├── js/ and scss/            # Vite entry points and Bootstrap theme
└── views/                   # Auth, dashboard, shared layout, and RBAC admin views

routes/web.php               # Auth, dashboard, and demonstration routes
tests/Feature/               # RBAC authorization and security scenarios
docs/                        # Architecture, security, setup, roadmap, and operations docs
deployment/                  # Example Nginx and Supervisor configuration
```

RBAC views and migrations remain in the root `resources` and `database` directories for backward compatibility with the pre-module application. See [Migration notes](docs/MIGRATION_NOTES.md).

## Requirements

- PHP `^8.3` with the extensions required by Laravel and the selected database driver
- Composer 2
- Node.js 20.19+ (or a newer supported LTS release) and npm
- MySQL 8+ or compatible MariaDB for the default local configuration

## Intended local setup

Review [Validation status](#validation-status) before treating this setup as a verified installation path.

1. Ensure Laravel's writable runtime directories exist, especially `bootstrap/cache` and the directories below `storage/framework`.
2. Install backend dependencies and create the environment file:

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

   On Windows Command Prompt, use `copy .env.example .env` instead of `cp`.

3. Create a database and update the `DB_*` values in `.env`. During development, configure the optional seeded administrator:

   ```dotenv
   APP_NAME="College ERP"
   NEWDEBUGBAR_ENABLED=true

   INITIAL_ADMIN_NAME="Development Administrator"
   INITIAL_ADMIN_EMAIL=admin@example.test
   INITIAL_ADMIN_PASSWORD="Change-This-Strong-Password!"
   ```

   No administrator password is committed. `AdminUserSeeder` creates this account only in the `local` or `testing` environment and skips creation when the password is empty.

4. Initialize the backend and frontend:

   ```bash
   php artisan migrate --seed
   npm install
   npm run build
   php artisan optimize:clear
   php artisan serve
   ```

5. Open `http://localhost:8000` and sign in with the values configured above.

There is currently no `package-lock.json`, so use `npm install` until a lockfile is generated and committed. After dependencies and migrations are ready, `composer run dev` starts the HTTP server, queue listener, Pail log viewer, and Vite dev server together.

### Seeded authorization data

The seeders create these roles:

- Super Administrator
- Administrator
- Finance Officer
- Auditor
- Report Viewer

They also create menu resources for Dashboard, Finance, Payment Vouchers, Reports, Users, Roles, Menus, and Activity Logs, then assign role-specific menu sets.

## Configuration

| Variable | Purpose | Example/default |
|---|---|---|
| `RBAC_SUPER_ADMIN_SLUG` | Role slug with centralized bypass | `super-admin` |
| `RBAC_CACHE_STORE` | Optional cache store override | application default |
| `RBAC_CACHE_TTL` | Per-user authorization cache lifetime | `3600` seconds |
| `RBAC_UNAUTHORIZED_LOG_THROTTLE_SECONDS` | Denied-route audit throttle | `10` seconds |
| `ACTIVITY_LOGGER_ENABLED` | Enable activity logging | `true` |
| `NEWDEBUGBAR_ENABLED` | Override New Debug Bar activation in allowed environments | `true` locally; `false` in production |
| `INITIAL_ADMIN_*` | Development seed account | no default password |

Never commit `.env` or any real credentials.

## Routes and administration

Core route groups include:

| Area | Routes |
|---|---|
| Authentication | `/login`, `/logout`, `/forgot-password`, `/reset-password/{token}` |
| Dashboard | `/` |
| Demonstration workspaces | `/finance`, `/finance/payment-vouchers`, `/reports` |
| User administration | `/admin/users/*`, including role assignment |
| Role administration | `/admin/roles/*`, including menu assignment |
| Menu administration | `/admin/menus/*` |
| Audit viewer | `/admin/activity-logs/*` |
| Health check | `/up` |

Except for guest authentication routes, application pages are protected by `auth`, `active.user`, and `menu.access` as appropriate.

## Testing

The repository contains feature scenarios for:

- multi-role menu union and de-duplication;
- inactive role and inactive menu behavior;
- hidden-but-active menu behavior;
- authorized and unauthorized direct URLs;
- denied-access activity logging;
- authorization cache invalidation; and
- Super Administrator bypass.

The intended commands are:

```bash
php artisan module:list
php artisan route:list --except-vendor
php artisan test
```

The current verified baseline is recorded below.

## Validation status

Current local verification found the following state:

- PHP source files pass syntax linting.
- Package discovery registers `newdebugbar/newdebugbar`; the legacy `fruitcake/laravel-debugbar` package and its configuration file are absent.
- New Debug Bar renders on local HTTP requests when `NEWDEBUGBAR_ENABLED=true`.
- IdentityAccess, DataLibrary, Academics, Students, FacultyHR, and FinanceAccounting are enabled.
- The enabled module route definitions are present. Route discovery requires the generated Composer autoloader to be up to date.
- The PHPUnit suite covers all three Students registration steps and academic session program assignments.

The Students wizard is available at /students/create. See the [development handover](docs/DEVELOPMENT_HANDOVER.md) for upgrade steps.

## Documentation

| Document | Purpose |
|---|---|
| [Installation](docs/INSTALLATION.md) | Intended local and production commands |
| [Development status](docs/DEVELOPMENT_STATUS.md) | Migration progress and implementation state |
| [Migration notes](docs/MIGRATION_NOTES.md) | Move from the original RBAC layout to modules |
| [RBAC architecture](docs/RBAC_ARCHITECTURE.md) | Relationships and access-decision design |
| [Menu authorization](docs/MENU_AUTHORIZATION.md) | Request and sidebar authorization flows |
| [Database schema](docs/DATABASE_SCHEMA.md) | Core tables and relationships |
| [Activity logging](docs/ACTIVITY_LOGGING.md) | Audit events and sensitive-value handling |
| [Security](docs/SECURITY.md) | Implemented controls and operational guidance |
| [Performance](docs/PERFORMANCE.md) | Cache behavior and menu-tree considerations |
| [Testing](docs/TESTING.md) | Intended regression coverage |
| [Deployment](docs/DEPLOYMENT.md) | Production checklist and example topology |

Some migration-era documents still reference the pre-module `App\Services` layout. The current implementation lives under `Modules\IdentityAccess`, as shown in this README and in [Migration notes](docs/MIGRATION_NOTES.md).

## Production note

Do not deploy the current snapshot until the planned production scope and deployment validation are complete. For a future production deployment, serve only `public/`, set `APP_DEBUG=false` and `NEWDEBUGBAR_ENABLED=false`, enforce HTTPS and secure cookies, use a managed secrets process, supervise queue workers, configure the scheduler, and maintain tested database backups. Example Nginx and Supervisor files are available in [`deployment/`](deployment/).
