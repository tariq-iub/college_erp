# COLLEGE MANAGEMENT ERP — CONSOLIDATED DEVELOPMENT CONTRACT

## Primary specification
The College Management ERP master requirements from the conversation are authoritative and must be retained: affiliation/university-specific program templates, admissions, student lifecycle, academic assessment and LMS-lite, HR, payroll, double-entry finance, expenses, banking/reconciliation, dashboards, animated interactive workflow visualization, RBAC, auditing and reporting. Do not substitute the unrelated IUB Affiliation Portal specification.

## Mandatory continuation rules
1. This repository is an EXISTING Laravel 12 project, not a greenfield application. Inspect it before any change.
2. The custom `User → Role → Menu` RBAC and `EnsureMenuAccess` middleware already exist. Preserve and extend them. Do not introduce Spatie Permission or a parallel RBAC system.
3. Use `nwidart/laravel-modules` for each new domain module. `IdentityAccess` has been prepared as the initial migrated module. Planned modules are disabled until implemented.
4. At the start of EVERY session, read `docs/DEVELOPMENT_STATUS.md`, `docs/MIGRATION_NOTES.md`, git status/diff, Composer dependencies, module status, route list, migrations, tests, and relevant existing source. Verify actual code over documentation.
5. Do not duplicate implemented features. First identify completed, incomplete, broken and missing work. Resume from the first unfinished checkpoint.
6. Implement only ONE approved module/phase at a time. Explain requirements, data model, integration contracts, route/menu registration, authorization, UI and tests before writing code.
7. Preserve route names and existing role/menu assignments. Every new protected route must use existing `auth`, `active.user`, `menu.access` middleware and appropriate scoped authorization. Never expose protected routes merely by adding sidebar entries.
8. Use additive migrations, foreign keys, transactions, idempotency and audit trails. Do not reset existing database or mutate production data without explicit permission.
9. Centralize double-entry posting and financial reconciliation; no independent ledgers per module. Version academic templates to protect historical enrollments.
10. The animated system flow must be functional, scenario-driven and privacy-aware, not merely a static chart.
11. After each phase update `docs/DEVELOPMENT_STATUS.md`, `docs/MODULE_ROADMAP.md`, `docs/MODULE_DEPENDENCIES.md`, and `docs/DEVELOPMENT_HANDOVER.md` with verified results, changed files, tests, open issues and next steps.
12. Never claim tests passed unless executed. Never install packages or make architectural replacements silently.

## Required immediate action
First install compatible Nwidart dependencies and validate the RBAC modularization. Run regression tests, inspect route names and middleware, verify migrations, and repair any issues. Produce an existing-system analysis and a dependency-ordered module roadmap. STOP for approval before implementing the first business module.

## Business module inventory (planning only)
Institution; AffiliationPrograms; AcademicStructure; Admissions; Students; FacultyHR; AcademicsAssessment; Payroll; FinanceAccounting; Expenses; BankReconciliation; ReportsAnalytics; WorkflowVisualization. Refine boundaries after inspecting the repository and requirements.

## Handover checklist after EVERY phase
- Exact modules and files changed; commands executed; tests actually run and outcomes.
- Database migrations and rollback notes.
- New route names and corresponding existing RBAC menu mappings.
- Contract changes and dependencies; unresolved defects and risks.
- First actionable next step for another LLM agent.

## Initial instruction to the coding agent
Analyze the repository as it exists NOW, not as described in an old prompt. Confirm the modular RBAC migration is runnable and tested. Do not start a new Laravel project, do not recreate Users/Roles/Menus, and do not build the whole ERP in one pass.
