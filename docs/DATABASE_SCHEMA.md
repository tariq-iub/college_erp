# Database Schema

## Tables
- `users`: soft deletable, active flag.
- `roles`: unique name/slug, active flag, soft deletes.
- `menus`: hierarchical self-FK, route target/pattern, active/visible flags, soft deletes.
- `role_user`: unique `(user_id, role_id)`.
- `menu_role`: unique `(menu_id, role_id)`.
- `activity_log`: Spatie-compatible audit storage.
- Laravel `cache`, `cache_locks`, `jobs`, `failed_jobs`, `job_batches`, `sessions`.

## ERD
```mermaid
erDiagram
 USERS ||--o{ ROLE_USER : has
 ROLES ||--o{ ROLE_USER : assigned
 ROLES ||--o{ MENU_ROLE : grants
 MENUS ||--o{ MENU_ROLE : authorized_by
 MENUS o|--o{ MENUS : parent
 USERS ||--o{ ACTIVITY_LOG : causes
```

Foreign keys use database constraints; pivots enforce uniqueness.

## Academic and Student Finance Tables

- institutions, universities, program_levels, faculties, programs, academic_sessions, and session_programs hold master and session data.
- fee_heads, fee_templates, and fee_template_heads define fee templates. programs.fee_template_id may select one.
- courses stores course catalog credits and prerequisites. session_program_courses maps each course once to an existing session_program, with semester, category, order, and optional private outline metadata.
- expense_heads stores categorized, soft-deletable expense definitions. Each head owns a unique linked expense-type ledger_accounts record; journal history stays with that account when the head changes or is deleted.
- vendors owns liability accounts. expenses records expense accruals and payment_vouchers records full or partial settlements; both reference immutable journal entries. Cancellations add adjustment entries rather than changing posted lines.
- students, student_academics, and addresses store student registration data. media stores polymorphic file references on the public media disk.
- student_admission_tests records a student's test marks for an academic session and optional session program. Its module migration is not automatically loaded by the current Students provider.
- program_enrollments links a student to a session program and stores registration, roll number, and status.
- Historical student_fee_packages, student_fee_package_items, and fee_installments are retained because existing installment challans and payments depend on them. Fee-package management is no longer exposed.
- fee_challans and fee_challan_items include historical installment challans and student-ledger challans. Existing installations may retain the retired fee_payments table as historical data; fresh installations do not create it.

The FinanceAccounting provider loads its module migration directory. Refer to the migrations for foreign keys, unique constraints, and soft-delete columns.
