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

Next: check MySQL availability and migration status, review/apply the new migration and seed according to deployment procedures, then obtain approval and design AffiliationPrograms with versioned templates.

## AffiliationPrograms phase handover — 2026-11-05

Added the `modules/AffiliationPrograms` provider, models, controller, routes, views, module metadata and README; registered PSR-4 in `composer.json` and enabled module in `modules_statuses.json`. Added root migration `2026_11_05_000200_create_affiliation_programs_tables.php`, `AffiliationProgramsMenuSeeder`, the fresh `DatabaseSeeder` invocation, and `tests/Feature/AffiliationProgramsTest.php`.

Routes are `affiliation-programs.index`, `.affiliations.store`, `.programs.store`, `.versions.store`, `.versions.edit`, `.versions.update`, `.versions.publish`; all use web/auth/active.user/menu.access and the `affiliation-programs.*` menu mapping. Seeder creates the menu without changing role grants. No persistent migration or seed was executed. Rollback drops all three new tables and data; future dependent foreign keys must be removed first. Institution must be migrated beforehand.

Ran `composer dump-autoload --no-scripts --no-interaction` with optimization temporarily disabled, restored original configuration; `composer validate --no-check-publish`; `php artisan route:list -v --path=affiliation-programs` with isolated caches; `php artisan test --no-ansi` with isolated `APP_CONFIG_CACHE`, `APP_ROUTES_CACHE`, and `APP_EVENTS_CACHE` paths; and `php artisan route:clear`, then verified live route list. Initial test run failed due to pre-existing cached configuration/routes; isolated full suite passed 18 tests / 73 assertions with SQLite. Route cache was cleared for discovery; cached configuration was preserved. MySQL migration history remains unavailable/unverified.

Limitations: template content is basic, no course-level schema; published immutability applies through HTTP and Eloquent model events but raw database/query-builder writes bypass it. Affiliation/program edit/deactivation, scoped authorization, and future academic references to published versions are not implemented. Next: verify MySQL migration status, plan migrations and menu seed, then obtain approval and design AcademicStructure.

## Semester curriculum extension — 2026-11-05

Added `database/migrations/2026_11_05_000300_create_curriculum_tables.php`; curriculum models and `CurriculumService`; `CurriculumController`, routes and editor/read-only view under `modules/AffiliationPrograms`; extended version relationships and publication validation; updated `AffiliationProgramsTest` and added `CurriculumTest`. No package changes or persistent database mutations. Migration rollback drops all four new tables and data; later dependent foreign keys must be rolled back first.

Routes `affiliation-programs.curriculum.show` and `.update` use existing `affiliation-programs.*` menu and web/auth/active.user/menu.access; no role/menu grants changed. Curriculum save and publication lock the parent version and saves audit old/new values. Draft saves replace rows, so only published IDs are stable. Formerly published versions remain untouched and may lack curriculum. There is no copy-forward workflow; create a new draft and populate it manually.

Ran full `php artisan test --no-ansi` with isolated APP_CONFIG_CACHE, APP_ROUTES_CACHE, APP_EVENTS_CACHE and VIEW_COMPILED_PATH; final result 22 tests / 103 assertions on SQLite. Also inspected `php artisan route:list -v --path=affiliation-programs/versions`; both curriculum routes have required middleware. Initial test run failed on Blade compilation; fixed and reran successfully. No browser interaction test or MySQL migration execution was performed. The editor depends on JavaScript. Existing Laravel route caches must be rebuilt or cleared during deployment if present.

Open policies for subsequent module design: elective groups and prerequisite rules, assessment weights/rounding, attempts and resits, grade calculation and result approval; enrollment, teachers, marks and results are not implemented. Raw database or query-builder operations bypass published immutability protections. Next: inspect MySQL migration status and plan deployment, then design AcademicStructure and its links to published curriculum versions.

## AcademicStructure phase handover — 2026-11-05

Added `modules/AcademicStructure` provider, models, controller, routes, views, module metadata and README; registered PSR-4 in `composer.json` and enabled module in `modules_statuses.json`. Added `database/migrations/2026_11_05_000400_create_academic_structure_tables.php`, `database/seeders/AcademicStructureMenuSeeder.php`, its `DatabaseSeeder` invocation after existing role grants, and `tests/Feature/AcademicStructureTest.php`.

Routes `academic-structure.index`, `.years.store`, `.cohorts.store`, `.cohorts.show`, `.semesters.store`, `.semesters.update` use web/auth/active.user/menu.access and the `academic-structure.*` menu. Menu seeding does not assign roles. Cohorts require active institution/program/affiliation and a complete published curriculum from the year’s institution. Schedules must use the cohort's template semester and an academic year in that institution, with dates within the year. The unique cohort/semester constraint and cohort lock guard duplicate schedules. Schedules may overlap; dates/year can be changed, but year/cohort editing, schedule deletion and per-institution access scopes are not implemented.

Ran `composer dump-autoload --no-scripts --no-interaction` with optimization temporarily disabled and restored; `composer validate --no-check-publish`; `php artisan route:list -v --path=academic-structure` with isolated cache paths; `php artisan test --no-ansi` with isolated config/route/event/view caches; and `php artisan migrate:status --no-ansi` outside sandbox. Final test result 27 passed / 142 assertions against SQLite. Initial correction-path test failed due to SQLite date representation; its date assertion was fixed and suite rerun. No browser interaction test or MySQL migration execution was performed.

MySQL migration status is now accessible: `000100` Institution and `000200` AffiliationPrograms are ran, while `000300` curriculum and `000400` AcademicStructure are pending. No persistent migrations or seeders were run during this phase. Review/backup database, deploy `000300` then `000400`, and seed `Database\Seeders\AcademicStructureMenuSeeder`; assign authorized roles. Rollback drops schedule, cohort and year data, and downstream foreign keys must be removed first. Next, obtain approval for the next roadmap module and design integration with published curriculum, finance and admissions as appropriate.

## Academics master data — partial handover

Added migration `2026_11_11_000100_create_academic_master_tables.php`, `ProgramLevelSeeder`, `AcademicsMenuSeeder`, UniversityController, university Blade views and resource routes in AffiliationPrograms, plus `UniversityManagementTest`. Updated `DatabaseSeeder`. University CRUD uses existing affiliation records and prevents deletion when programs exist. Existing role assignments are not changed. `universities.*` uses the new University Listing menu and existing protected middleware.

Executed PHP lint and `php artisan test --no-ansi` using isolated caches and SQLite. Result: 29 tests / 150 assertions passed. No persistent migration or seeder was executed. Rollback drops the new master tables and their contents. MySQL execution was not verified.

Outstanding: build Manage Programs menus and full program-level, program, faculty, fee-head, fee-template and fee-template-head management, example fee data where appropriate, and integration with existing affiliation program templates. The new programs table is not yet linked to existing affiliation programs. Review role assignment and permission mappings. Next step: implement those screens and integrations, then test against the complete requirements.

## Academics master data — prior approach

Added catalog, level, faculty, fee-head and fee-template Eloquent models and protected CRUD controllers and Blade views in `modules/AffiliationPrograms`; added fee-template head management; added migration `2026_11_11_000110_link_affiliation_program_catalog.php`, optional catalog association in the existing affiliation program workflow, `ExampleFeeTemplateSeeder`, and `AcademicMasterTest`. Extended AcademicsMenuSeeder with Manage Programs submenus and reparented existing affiliation and AcademicStructure menu records by ID. Existing role grants remain intact; new menus require assignment. `academics.levels.*`, `academics.faculties.*`, `academics.programs.*`, `academics.fee-heads.*` and `academics.fee-templates.*` each map to their corresponding menu; `affiliation-programs.programs.catalog.update` maps to the existing `affiliation-programs.*` menu. University routes use `universities.*`.

Ran full `php artisan test --no-ansi` with isolated SQLite and config/route/event/view caches: 35 passed / 197 assertions. Inspected `php artisan route:list -v --path=academics`, confirming web/auth/active.user/menu.access. No browser interaction or MySQL migration run was performed. No persistent migrations or seeders were executed. On deployment, inspect migration status and apply the existing prerequisites, `2026_11_11_000100_create_academic_master_tables` and then `2026_11_11_000110_link_affiliation_program_catalog`. Seed `ProgramLevelSeeder` and `AcademicsMenuSeeder`, and assign new menus to appropriate roles. `ExampleFeeTemplateSeeder` is optional and creates an inactive example; it is not part of `DatabaseSeeder`. The two new migrations' rollbacks respectively drop the link and the master tables, including data. Existing affiliation program catalog links remain null until explicitly set.

Next: verify deployment on the intended MySQL environment and continue the approved roadmap. Fee assessment and accounting integration require a later finance/admissions design and should use the centralized ledger.

## Standalone Academics redesign

The Academics redesign supersedes the earlier catalog-link approach. Apply the academic master and universities migrations, then run ProgramLevelSeeder and AcademicsMenuSeeder. ExampleFeeTemplateSeeder remains optional. Assign the University Listing and Manage Programs permissions to the intended roles. The 000110 catalog-link migration from the previous draft was removed. If it was already applied elsewhere, review the existing foreign key and its data before removing it. No configured database migration or seed was run. The SQLite suite passed 34 tests with 199 assertions.
