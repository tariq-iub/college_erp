# Development handover — 2026-11-05

## Phase outcome

Read the documentation and inspected the existing foundation. No application code, routes, menus, schema or module statuses changed. Updated `DEVELOPMENT_STATUS.md`, `MODULE_ROADMAP.md`, `MODULE_DEPENDENCIES.md` and this handover. Nwidart v12.0.5 was already installed; IdentityAccess is enabled and all planned business modules are disabled.

Commands: `git status --short`, `git diff`, `composer show nwidart/laravel-modules`, `composer validate --no-check-publish`, `php artisan module:list`, `php artisan route:list`, `php artisan route:list -v --path=admin`, `php artisan migrate:status`, and `php artisan test --no-ansi`. Route inspection found 27 IdentityAccess admin routes with web/auth/active-user/menu-access middleware and preserved `admin.*` names. No new routes or menu mappings were added.

Regression result: 10 tests, 20 assertions passed outside the sandbox against in-memory SQLite. Inside the sandbox PHP reported the existing `vendor/autoload.php` unreadable, preventing PHPUnit startup. The configured MySQL service refused the connection even outside the sandbox, so migration status could not be checked. No migration was applied to the configured database; no rollback is required. SQLite test migrations are temporary and do not establish MySQL compatibility.

Open issues: configured MySQL availability and migration history; incomplete coverage of CRUD, sidebar behavior, and last-super-admin safeguards; placeholder Finance/Reports routes; historical documentation may be stale. The available source prompt describes the RBAC foundation in detail but does not contain a detailed business-domain specification; confirm domain decisions during module design.

## First actionable next step

Check access to the intended MySQL service, then run `php artisan migrate:status` read-only. Before business development, obtain approval for Institution as required by `CONSOLIDATED_MASTER_AGENT_PROMPT.md`, and describe requirements, model, integration contracts, routes/menu mappings, authorization, UI and tests. Preserve existing route names and role/menu assignments.

## Institution phase handover — 2026-11-05

Implemented Institution: `modules/Institution/module.json`, `README.md`, `app/Providers`, `app/Models`, `app/Http`, `routes/web.php`, and `resources/views`; registered its PSR-4 namespace in `composer.json` and enabled it in `modules_statuses.json`. Added `database/migrations/2026_11_05_000100_create_institutions_table.php`, `database/seeders/InstitutionMenuSeeder.php`, invocation after existing role grants in `DatabaseSeeder.php`, and `tests/Feature/InstitutionTest.php`.

The five `institutions.*` routes map to the `institutions` menu; all require web/auth/active.user/menu.access. Seeder does not assign roles, modify existing menus or restore soft-deleted menus. Run it explicitly on existing installations only after migration review, then use role-menu administration to grant access. Global access is intentional for this phase; per-institution scoping and domain relationships remain future work.

Commands: `composer dump-autoload --no-scripts --no-interaction` (optimization temporarily disabled for generation, then restored in composer.json), `composer validate --no-check-publish`, `php artisan module:list`, `php artisan route:list -v --path=institutions`, `php artisan test --no-ansi`. Full suite passed 14 tests / 42 assertions against SQLite. No package was installed. Configured MySQL was unavailable in the prior foundation check; no persistent migration or seeding was performed. The migration's `down` drops the institutions table and its data; do not roll it back on a populated deployment without a data plan. Future foreign keys must be rolled back first.


## Academics and Students

On an existing installation, back up the database before running migrations. The upgrade drops the retired year, cohort, and semester schedule tables and removes their menu grants. Recovery of those records requires the backup. The upgrade updates renamed route patterns and historical audit model references while retaining IDs for existing academic menu grants.

Regenerate Composer autoload files, clear Laravel's configuration, route, and view caches, and then run:

~~~sh
composer dump-autoload
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan migrate
php artisan db:seed --class=AcademicsMenuSeeder
php artisan db:seed --class=StudentSeeder
php artisan db:seed --class=MisCitiesSeeder
~~~

Grant newly added menus to the appropriate roles through Administration. On a fresh installation, use the standard migration and seed command. The default seeder installs the Academics and Admissions → Students menus, city choices, and baseline role grants.

The Academics sidebar lists **Sessions**, **Programs**, and **Affiliated Programs** in that order. The menu migration and `MenuSeeder` update existing entries while retaining their IDs and role grants.

The automated tests use SQLite. Confirm the target database before deployment. The configured database reported that its migration history table was missing, and no migrations or seeders were applied to it.

## Review Notes — 2026-11-27

The module source and route declarations were inspected for this documentation update. Laravel route-list verification could not start because the generated Composer autoloader does not currently resolve FinanceAccountingServiceProvider. The namespace is declared in composer.json. Regenerate the autoloader after updating dependencies and verify module discovery before using the application.

Admissions loads the student admission-test migration from its module migration directory. FinanceAccounting also loads its migration directory. Review migration status before applying changes to an existing database.

The session-program admission-test lookup returns program IDs where the stored field is named session_program_id. FinanceAccounting routes currently have no menu-access middleware. See the Admissions and FinanceAccounting READMEs for additional current behavior and limitations.

## Consolidated Menu Seeding — 2026-12-01

`DatabaseSeeder` calls `MenuSeeder` once before `RoleMenuSeeder`. The consolidated seeder creates the current default menu hierarchy, including Faculty and HR and student-finance entries. For an existing installation, `php artisan db:seed --class=MenuSeeder` adds missing entries without assigning roles or replacing existing menu IDs, names, active/visible flags, or soft-deleted state. Existing Data Library and Academics placement corrections and the legacy Students directory route upgrade are retained. Historical module-specific menu seeders remain available because existing migrations and callers reference them; they are no longer separately invoked by `DatabaseSeeder`.

Grant newly added menus to existing roles through Administration. The baseline `RoleMenuSeeder` adds its configured grants without removing other existing grants. FinanceAccounting routes still lack menu-access middleware; a sidebar grant does not restrict direct access. Installments are linked from enrollment records and have no global menu entry because their route requires a package ID.

The city seeder now inserts city IDs before updating their self-referencing district and division links, allowing the default seeder to run with foreign-key checks enabled. The consolidated and default seeders were checked twice using SQLite.

## Directory Search and Pagination — 2026-12-01

Institution, university, academic master, fee-template, student, and role directories provide server-side search and retain query parameters in pagination links. Existing employee, designation, session, enrollment, challan, payment, user, and activity filters also retain their parameters. The menu hierarchy paginates top-level groups while retaining their descendants, and its search remains debounced. Finance and HR directories use the shared directory table. Student-name searches in finance support first and last names. The installment screen edits a complete fee plan and is not paginated, since saving a partial page would replace the full plan.

Directory cards place the record count beside their heading and align search controls to the right; shared search buttons include a search icon. Create actions use a plus icon. Directories with implemented deleted-record filtering use `<x-page-header :show-deleted="true">` to place the highlighted Show Deleted toggle after Collapse Header, preserving search and filter parameters. Institutions, universities, and fee templates now use soft deletes and audited restoration. Run the new migration before using these directories. Deleted enrollment, challan, and payment entries are visible but do not offer restoration; financial restoration still needs balance and installment reconciliation. The requirement is also recorded in `AGENTS.md` for future directory development.

Paginated directories always display the shared pagination footer, including for empty and single-page results. The footer shows the record range and pagination controls while retaining active query parameters. `<x-directory-table>` includes it automatically; other paginated listings use `<x-table-pagination-footer>` directly.

Native file inputs use the shared `college-erp.css` styling across Students, Faculty and HR, and Session Programs, including dynamically added qualification rows. Native file selection, validation, and previews remain in place. Future upload controls inherit this styling; see `AGENTS.md` for labeling and accessibility requirements.

Success flash notifications use the shared `partials.success-alert` component in the application and authentication layouts. SweetAlert2 11.26.26 is served locally from `public/assets/plugins/sweetalert2`; its MIT license is included there. Controllers should flash `success` and should not render a separate success banner. Authentication password-reset `status` messages use the same component. Error and validation messages continue to use their existing UI. See `AGENTS.md` for the mandatory convention for future notifications.

Delete and restore forms use `data-confirm-delete` and `data-confirm-restore`, respectively, with the shared `public/assets/js/confirm-delete.js` handler, which shows SweetAlert2 before submitting the existing form. Permanent session deletion has a distinct warning. The student registration wizard uses the deletion confirmation helper when removing a qualification. If SweetAlert2 cannot load, the handler falls back to browser confirmation so the action still requires confirmation.
