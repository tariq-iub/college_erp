# Development status

## Foundation verification — 2026-11-05 (before Institution phase)

- Existing Laravel 12 project retained. `nwidart/laravel-modules` v12.0.5 is installed and enabled IdentityAccess is discovered; the 13 business modules remain disabled placeholders. No package installation was necessary.
- Existing User → Role → Menu authorization remains in use. IdentityAccess admin routes resolve to modular controllers; `route:list -v --path=admin` shows `web`, authentication, active-user and menu-access middleware on all 27 routes. Finance and reports routes are placeholders, not completed modules.
- `composer validate --no-check-publish` succeeded. `php artisan test --no-ansi` passed outside the sandbox: 10 tests, 20 assertions, using in-memory SQLite. This exercises root migrations on SQLite, not MySQL compatibility or the configured database's migration history.
- `php artisan migrate:status --no-ansi` could not connect to configured MySQL (connection refused), including outside the sandbox. No database migrations or data changes were performed.
- Existing tests cover authentication audit, authorization union and filtering, direct URL denial, explicit cache invalidation, and super-admin bypass. They do not establish complete CRUD, sidebar, concurrency, or last-super-admin safety coverage. Existing documentation contains historical claims that have not all been independently verified.
- Business modules have not been implemented. The master contract requires approval before the first business module.

## Foundation checkpoint (superseded by Institution phase below)

Restore access to the intended MySQL instance and inspect `php artisan migrate:status` without applying migrations. Obtain approval for the Institution module and present its requirements, schema, integration, RBAC, routes, UI and test plan before implementation.

## Institution phase — 2026-11-05

- Implemented and enabled the Institution directory: create, list, edit and deactivate records; no delete route. Fields are unique code, name, optional email, phone and address, and active status. Future integrations reference the stable ID; no tenant isolation is claimed.
- Added an additive root migration for `institutions`, an idempotent menu seeder, module provider, routes, model, validation, views and transactional audit logging. No existing role assignments are changed by the new seeder. Fresh installations invoke it after the existing role-menu seeder; existing installations must explicitly run it and assign the menu.
- `institutions.index/create/store/edit/update` all use web/auth/active.user/menu.access. The `institutions` menu maps `institutions.*`; no existing routes or mappings were changed.
- Full regression: `php artisan test --no-ansi` outside sandbox, 14 tests and 42 assertions passed on in-memory SQLite. `composer validate --no-check-publish`, `php artisan module:list`, and `php artisan route:list -v --path=institutions` succeeded. MySQL migration status and MySQL execution remain unverified because the configured server refused connections. No persistent migration or seed was run.

## Academics and Students

- Academics provides Sessions, Programs, and Affiliated Programs; universities, program levels, faculties, fee heads, and fee templates are managed under Master Data.
- Admissions provides Students at /students and the wizard at /students/create. The wizard saves personal information, qualifications, addresses, and emergency contact details. Only the user who started a draft in the current session can continue it.
- Automated coverage verifies registration access, validation, qualification replacement, calculated percentages, finalization, retry behavior, and academic session program assignment and deletion.
- The full suite passed 34 tests with 249 assertions. A browser run completed all three registration steps and persisted an active student with two qualifications and both addresses in an isolated database.
- The configured database reported no migration history table. Application changes were verified against isolated SQLite.

## Current Code Review — 2026-11-27

The earlier entries are historical. IdentityAccess, DataLibrary, Academics, Admissions, FacultyHR, and FinanceAccounting are enabled in modules_statuses.json.

FinanceAccounting includes student ledgers, challans, payments, banks, and print views. Historical installment records remain available for challan and payment reconciliation. Admissions includes student registrations, admission-test marks entry, and result-card uploads. FacultyHR provides employee routes; Data Library provides designation routes. See the module READMEs for route details and known implementation boundaries.

FinanceAccounting routes currently use auth and active-user middleware without menu-access middleware. Admissions loads its module migration directory, including the admission-test table migration. Earlier test counts above describe older revisions.
