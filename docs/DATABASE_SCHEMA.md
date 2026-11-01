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
