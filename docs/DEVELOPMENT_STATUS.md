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
- Next: restore MySQL connectivity, inspect migration status and plan migration/seed deployment; design and obtain approval for AffiliationPrograms as the next module.

## AffiliationPrograms phase — 2026-11-05

- Implemented affiliations tied to institutions, programs tied to affiliations and numbered draft/published template versions. Published version edits/deletes are blocked through the UI and Eloquent model; direct query-builder or database writes bypass that guard. Future consumers must reference published version IDs and enforce published status.
- Enabled module, added three additive tables with restricted foreign keys, seven protected `affiliation-programs.*` routes, an idempotent menu seeder without role grants, Bootstrap views and transactional auditing. Affiliation/program edit/deactivation, detailed curriculum, institution scoping and consumer integration remain unimplemented.
- `composer validate --no-check-publish` and route inspection succeeded. Full suite passed 18 tests / 73 assertions against in-memory SQLite with isolated config/route/event cache paths. The first non-isolated run failed because existing cached routes and configuration were stale. Cleared the stale route cache; cached configuration remains. MySQL migration state remains unverified; no persistent migrations or seed were run.
- Next: inspect MySQL migration status and plan deployment; obtain approval and design AcademicStructure, including an explicit published-version link.

## Semester curriculum extension — 2026-11-05

- Added version-owned semesters, courses, assessment components and grade thresholds, plus draft editor and published read-only display. Draft saves replace curriculum children in a transaction; child IDs are stable only after publication. Publishing checks contiguous semesters, course presence, assessment presence, total credits and a 0% grade threshold. No existing published data was modified.
- Added `affiliation-programs.curriculum.show` and `.update` under the existing `affiliation-programs.*` menu, with web/auth/active.user/menu.access. Curriculum changes and audit records share a transaction. Concurrent saves and publication lock the template version row.
- `php artisan test --no-ansi` with isolated config/route/event/view caches passed 22 tests / 103 assertions on in-memory SQLite; route middleware inspection passed. Configured MySQL remains unverified and no persistent migration was run. The first run found a Blade compilation error, which was fixed before the passing run.
- Legacy published versions may have no curriculum; create a new draft to define one. Future enrollment, teaching and results must reference published IDs and decide assessment weighting, rounding, electives, prerequisites, attempts and result policies. Direct SQL/query-builder changes bypass application protection; no enrollment or results calculation is included.

## AcademicStructure phase — 2026-11-05

- Implemented academic years, cohorts referencing published complete curriculum versions, and scheduled curriculum semesters with editable dates. Cross-institution/cross-version selections, incomplete templates, dates outside an academic year and duplicate cohort-semester schedules are rejected. Create/update operations are audited transactionally.
- Enabled AcademicStructure with six routes under `academic-structure.*`, protected by web/auth/active.user/menu.access. The idempotent menu seeder does not grant roles. Added a root migration with restricted foreign keys; no persistent migrations or seeders were run in this phase.
- Full suite `php artisan test --no-ansi` passed 27 tests / 142 assertions on in-memory SQLite with isolated caches. Route middleware inspection and `composer validate --no-check-publish` succeeded. One intermediate test used an incompatible SQLite date-storage assertion; corrected and reran successfully.
- Outside the sandbox, `php artisan migrate:status --no-ansi` connected to configured MySQL: Institution and initial AffiliationPrograms migrations ran; curriculum `000300` and AcademicStructure `000400` remain pending. Inspect backups and deploy both in order before enabling this workflow; then seed and assign its menu.
- Limitations: no year/cohort edit or delete, schedule delete, calendar overlap enforcement, sections, individual course offerings, enrollment, teaching or results; menu access is global. MySQL migration execution has not been tested.

## Academics master data — partial implementation

Added an Academics menu seeder with University Listing, university affiliation CRUD, an additive migration for program levels, faculties, programs, fee heads, fee templates and fee-template heads, and an idempotent program-level seeder. Existing university affiliations and published program references remain in place. University routes use `auth`, `active.user` and `menu.access`, with `universities.*` mapped by the new menu seeder. Existing installations must run the seeder and grant the menu to appropriate roles after applying migrations through their deployment process.

The program catalog, fee-head and fee-template management screens, Manage Programs submenu, examples seed data and integration from the new program catalog to existing affiliation programs are still outstanding. No persistent migration or seeder was run. The additive migration rollback drops all six new master tables and their data. The suite passed 29 tests / 150 assertions on isolated SQLite; MySQL migration execution remains unverified.

## Academics master data — prior approach

The AffiliationPrograms module now provides University Listing and separate Manage Programs menus for catalog programs, program levels, faculties, fee heads, fee templates, and the existing affiliation/curriculum workflow. Catalog programs can optionally be linked to existing affiliation programs without changing their IDs or published template references. Fee templates support ordered master fee heads, decimal amounts, optional and refundable flags. Changes are validated and audited. The example fee data is provided as an explicit `ExampleFeeTemplateSeeder`; it creates an inactive example template and is not run by the default seeder.

The additive `2026_11_11_000110_link_affiliation_program_catalog` migration depends on the academic master migration and preserves existing rows with a nullable catalog link. The Academics seeder reparents existing affiliation and AcademicStructure menu records while retaining their IDs, route patterns and role assignments. New menus require role assignment. Routes use the existing auth, active-user and menu-access middleware.

Full suite passed 35 tests / 197 assertions using isolated SQLite and Laravel caches. Route inspection verified middleware on the new `academics.*` routes. No persistent migrations or seeders were run and MySQL execution was not verified. The migration rollback removes the catalog link, while rolling back the earlier master migration deletes the new master tables and their data.

## Standalone Academics redesign

University Listing now manages standalone university records. The directory stores university name, optional code, website, contact details, location and status. Manage Programs uses the standalone program, level, faculty and fee tables. The full SQLite suite passed 34 tests with 199 assertions.
