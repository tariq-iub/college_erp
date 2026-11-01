# ROLE

Act as a **Principal Laravel 12 Software Architect and Senior Full-Stack Engineer**.

Design and implement a **production-ready, secure, modular, maintainable Laravel 12 application foundation** providing:

- Authentication
- User Management
- Custom Role-Based Access Control (RBAC)
- Dynamic Menu Management
- Role → Menu authorization
- User → Role assignment
- Route-level authorization
- Middleware enforcement
- Dynamic sidebar generation
- Activity/Audit Logging
- Debugging/development tooling
- Administrative UI
- Security controls
- Automated testing

The solution must be suitable as the foundation for a large institutional/ERP-style Laravel application.

---

# 1. IMPORTANT CONSTRAINT

## DO NOT USE SPATIE LARAVEL-PERMISSION

Do **not** install or use:

```text
spatie/laravel-permission

```

Users, Roles, Menus, relationships, authorization logic, middleware, policies/helpers, caching, and database schema must be implemented manually using native Laravel 12 facilities.

Using Spatie packages for unrelated functionality such as activity logging is acceptable where appropriate.

---

# 2. TECHNOLOGY STACK

Use:

```text
PHP 8.3+
Laravel 12
MySQL 8+ / MariaDB
Blade
Bootstrap 5
Vite
Laravel authentication
Eloquent ORM
Laravel Middleware
Laravel Policies / Gates where appropriate
Laravel Events & Listeners
Laravel Cache
Laravel Validation
Laravel Form Requests
PHPUnit/Pest

```

Use Laravel 12 conventions throughout.

Do not use deprecated Laravel APIs.

---

# 3. DEVELOPMENT / DEBUGGING TOOLING

Install and configure an actively maintained Laravel-compatible Debugbar package for the development environment.

Requirements:

- enabled only in local/development environments;
- disabled in production;
- never expose SQL queries, environment variables, request data, or sensitive information publicly;
- document installation and configuration.

Also configure Laravel logging appropriately for:

```text
local
staging
production

```

---

# 4. ACTIVITY / AUDIT LOGGING

Install and configure a mature Laravel-compatible Activity Log package, preferably:

```text
spatie/laravel-activitylog

```

This restriction does NOT violate the earlier requirement because only:

```text
spatie/laravel-permission

```

is prohibited.

Activity logging must capture important administrative/security actions including:

```text
User Created
User Updated
User Deleted
User Activated
User Deactivated

Role Created
Role Updated
Role Deleted

Role Assigned to User
Role Removed from User

Menu Created
Menu Updated
Menu Deleted

Menu Assigned to Role
Menu Removed from Role

Login
Logout
Failed authorization attempts

```

Where appropriate record:

```text
causer/user
event
subject type
subject ID
description
old values
new values
timestamp
IP address
request URL
HTTP method
user agent

```

Never store:

```text
passwords
password confirmation
authentication tokens
session secrets
API secrets

```

in activity logs.

---

# 5. CORE AUTHORIZATION MODEL

Implement the authorization hierarchy:

```text
User
  │
  └── belongsToMany
        │
        ▼
      Role
        │
        └── belongsToMany
              │
              ▼
             Menu

```

Therefore:

```text
USER → ROLE → MENU

```

A user may have multiple roles.

A role may belong to multiple users.

A role may have multiple menus.

A menu may belong to multiple roles.

A user's effective menu authorization is the **union of menus assigned to all active roles attached to that user**.

Example:

```text
User: Ahmed

Roles:
- Finance Officer
- Audit Viewer

Finance Officer:
- Dashboard
- Payment Vouchers
- Journal Vouchers

Audit Viewer:
- Audit Reports
- Activity Logs

```

Ahmed's effective authorization becomes:

```text
Dashboard
Payment Vouchers
Journal Vouchers
Audit Reports
Activity Logs

```

Duplicate permissions must automatically collapse.

---

# 6. DATABASE DESIGN

Create production-quality migrations for at least:

```text
users
roles
menus
role_user
menu_role
activity_log

```

Use proper:

- foreign keys,
- indexes,
- unique constraints,
- cascade/restrict rules,
- timestamps.

---

# 7. ROLES TABLE

Suggested structure:

```text
id
name
slug
description
is_active
created_at
updated_at

```

Requirements:

```text
name unique
slug unique

```

Example:

```text
Administrator
Finance Officer
Accounts Officer
Auditor
HR Manager
Report Viewer

```

Use stable machine-readable slugs for authorization logic.

---

# 8. USER ↔ ROLE PIVOT

Create:

```text
role_user

```

Suggested fields:

```text
id
user_id
role_id
created_at
updated_at

```

Add:

```text
UNIQUE(user_id, role_id)

```

and appropriate indexes.

---

# 9. MENUS TABLE

Menus are not merely cosmetic sidebar records.

Each menu represents a navigable authorization resource.

Suggested schema:

```text
id

parent_id

name
slug

route_name
route_parameters

icon

sort_order

is_active
is_visible

created_at
updated_at

```

Support hierarchical menus.

Example:

```text
Finance
 ├── Budget
 ├── Journal Vouchers
 ├── Payment Vouchers
 └── Reports

Administration
 ├── Users
 ├── Roles
 ├── Menus
 └── Activity Logs

```

Use:

```text
parent_id

```

for nested menus.

A parent menu may be a visual grouping and therefore may optionally have no route.

---

# 10. ROLE ↔ MENU PIVOT

Create:

```text
menu_role

```

with:

```text
id
menu_id
role_id
created_at
updated_at

```

Add:

```text
UNIQUE(menu_id, role_id)

```

A menu can therefore be accessible through multiple roles.

---

# 11. ELOQUENT MODELS

Create:

```text
User
Role
Menu

```

Implement appropriate relationships.

Example conceptual relationships:

```php
User::roles()

Role::users()
Role::menus()

Menu::roles()
Menu::parent()
Menu::children()

```

Use eager loading where appropriate to avoid N+1 queries.

---

# 12. USER MODEL AUTHORIZATION API

Implement clean reusable methods such as:

```php
$user->roles();

$user->hasRole('finance-officer');

$user->hasAnyRole([
    'finance-officer',
    'accounts-officer'
]);

$user->hasAllRoles([...]);

$user->accessibleMenus();

$user->canAccessMenu('payment-vouchers');

$user->canAccessRoute('finance.payment-vouchers.index');

```

These methods must not generate unnecessary queries repeatedly during a request.

---

# 13. ROLE MANAGEMENT MODULE

Create complete CRUD:

```text
/admin/roles

```

Functions:

```text
List Roles
Create Role
View Role
Edit Role
Activate/Deactivate Role
Delete Role
Assign Menus
View Assigned Users

```

Role form:

```text
Role Name
Slug
Description
Active

```

---

# 14. USER MANAGEMENT MODULE

Create:

```text
/admin/users

```

Functions:

```text
List
Search
Create
Edit
View
Activate/Deactivate
Assign Roles
Remove Roles

```

User form should contain a multi-select or checkbox interface:

```text
Roles

☑ Finance Officer
☐ HR Manager
☑ Audit Viewer
☐ Administrator

```

Use:

```php
sync()

```

or an appropriately safe equivalent for role assignment.

Validate all submitted role IDs server-side.

---

# 15. MENU MANAGEMENT MODULE

Create:

```text
/admin/menus

```

Administrator must be able to:

```text
Create Menu
Edit Menu
Delete Menu
Enable/Disable Menu
Show/Hide Menu
Choose Parent
Choose Route
Choose Icon
Change Display Order

```

Display menus as a hierarchical tree.

Prefer drag/drop ordering if it can be implemented cleanly.

Otherwise provide explicit:

```text
sort_order

```

management.

---

# 16. ROLE → MENU ASSIGNMENT UI

Create:

```text
/admin/roles/{role}/menus

```

Display hierarchical menu tree.

Example:

```text
☑ Dashboard

☑ Finance
   ☑ Budget
   ☑ Journal Vouchers
   ☐ Salary
   ☑ Reports

☐ HR
   ☐ Employees
   ☐ Payroll

☑ Administration
   ☑ Activity Log

```

Allow administrator to assign/revoke menus from roles.

Use database transactions.

---

# 17. HIERARCHICAL MENU RULES

Handle parent/child relationships correctly.

Example:

If user can access:

```text
Finance
   └── Payment Vouchers

```

then the sidebar must show:

```text
Finance
   Payment Vouchers

```

even if the parent exists only as a menu heading.

Do not show an empty parent menu.

If none of its children are authorized, hide the parent.

Recursive menus should support at least:

```text
Level 1
Level 2
Level 3

```

but preferably arbitrary depth without infinite recursion.

Prevent cyclic parent relationships.

---

# 18. DYNAMIC SIDEBAR

Never hard-code authorization-specific sidebar entries in Blade.

Create a service such as:

```text
MenuService

```

or:

```text
NavigationService

```

which retrieves the authenticated user's effective menu tree.

Conceptually:

```php
$menus = app(MenuService::class)
    ->forUser(auth()->user());

```

Sidebar Blade should only render the returned authorized hierarchy.

---

# 19. SIDEBAR AUTHORIZATION RULE

If user has:

```text
Role A
Role B
Role C

```

retrieve:

```text
Menus(Role A)
UNION
Menus(Role B)
UNION
Menus(Role C)

```

Then:

```text
remove duplicates
remove inactive menus
remove inaccessible children
remove empty parents
sort by sort_order
construct tree

```

Only this resulting tree may be rendered.

---

# 20. IMPORTANT SECURITY PRINCIPLE

Hiding a sidebar link is **NOT authorization**.

A malicious or curious user may manually enter:

```text
/admin/users

```

even when Users is not visible in their sidebar.

Therefore every protected route must also be authorized on the server.

Implement mandatory backend middleware.

---

# 21. MENU AUTHORIZATION MIDDLEWARE

Create custom middleware:

```text
EnsureMenuAccess

```

or:

```text
CheckMenuPermission

```

The middleware must:

1. Require authenticated user.
2. Determine current named route.
3. Determine which Menu authorizes that route.
4. Resolve user's effective roles.
5. Resolve menus assigned to those roles.
6. Verify route/menu authorization.
7. Allow request when authorized.
8. Otherwise return HTTP:

```text
403 Forbidden

```

Never redirect unauthorized requests to another privileged page.

---

# 22. ROUTE-NAME BASED AUTHORIZATION

Authorization should primarily use **named Laravel routes**, not raw URLs.

Example:

```php
Route::get('/users', ...)
    ->name('admin.users.index');

```

Menu:

```text
name       = Users
route_name = admin.users.index

```

Middleware compares:

```text
Route::currentRouteName()

```

against authorized route patterns.

---

# 23. ROUTE GROUP / WILDCARD SUPPORT

A single menu may represent multiple related routes.

For example:

```text
admin.users.index
admin.users.create
admin.users.store
admin.users.show
admin.users.edit
admin.users.update
admin.users.destroy

```

Do not require six duplicate menu records.

Implement an authorization concept supporting:

```text
admin.users.*

```

Therefore authorization of:

```text
admin.users

```

can cover the complete resource controller when configured.

Use secure route-name pattern matching.

Do not perform unsafe substring matching.

---

# 24. ROUTE ORGANIZATION

Use route groups:

```php
Route::middleware([
    'auth',
    'menu.access'
])->group(function () {

    // protected application routes

});

```

Administrative routes should use appropriate:

```text
prefix
name prefix
middleware

```

Example conceptual organization:

```text
/admin/users/*
/admin/roles/*
/admin/menus/*
/admin/activity-logs/*

```

---

# 25. SUPER ADMINISTRATOR

Implement a carefully controlled Super Administrator mechanism.

Example role:

```text
super-admin

```

A Super Administrator may bypass normal menu authorization.

However:

- bypass logic must exist in one centralized location;
- it must not be scattered throughout controllers;
- assignment/removal of this role must be activity logged;
- accidental deletion of the last super administrator should be prevented.

---

# 26. AUTHORIZATION SERVICE

Avoid placing authorization logic everywhere.

Create:

```text
AuthorizationService

```

with functionality such as:

```php
hasRole()

getEffectiveRoles()

getEffectiveMenus()

canAccessMenu()

canAccessRoute()

```

Middleware, controllers, sidebar service, and Blade helpers should reuse this service.

There must be **one authoritative implementation** of access decisions.

---

# 27. BLADE HELPERS / DIRECTIVES

Optionally create useful directives:

```text
@role
@endrole

@menuAccess
@endmenuAccess

```

Example:

```php
@menuAccess('payment-vouchers')
    ...
@endmenuAccess

```

These are convenience/UI helpers only.

They must never replace backend middleware authorization.

---

# 28. CACHING

Because every request could otherwise query:

```text
User
→ Roles
→ Menus

```

implement authorization caching.

Example cache key:

```text
rbac:user:{user_id}:menus

```

Cache:

```text
effective role IDs
effective menu IDs
menu tree
route authorization map

```

Cache must be invalidated whenever:

```text
User role changes
Role changes
Role menu assignment changes
Menu changes
Menu is activated/deactivated
Menu hierarchy/order changes

```

Do not rely solely on TTL.

Implement explicit invalidation.

---

# 29. ACTIVITY LOG ADMIN UI

Create:

```text
/admin/activity-logs

```

Support filters:

```text
User
Event
Subject Type
Date From
Date To
IP Address

```

Display:

```text
Date/Time
User
Action
Subject
Old Values
New Values
IP
URL

```

Provide a detailed activity view.

Sensitive values must be masked.

---

# 30. LOGIN / LOGOUT AUDIT

Capture authentication events.

Log successful:

```text
login
logout

```

Where practical, separately log security-relevant failures without storing passwords.

---

# 31. UNAUTHORIZED ACCESS LOGGING

When `EnsureMenuAccess` rejects a request, record:

```text
User ID
Username
Route
URL
Method
IP
Timestamp

```

with event:

```text
unauthorized_access_attempt

```

This should be visible in the audit interface.

Rate-limit or design logging appropriately so malicious repeated requests cannot trivially exhaust database storage.

---

# 32. CONTROLLERS

Use resource-oriented controllers such as:

```text
UserController
RoleController
MenuController
RoleMenuController
UserRoleController
ActivityLogController

```

Keep controllers thin.

Move complex business logic into:

```text
Services
Actions
Form Requests

```

---

# 33. FORM REQUESTS

Create dedicated validation classes:

```text
StoreUserRequest
UpdateUserRequest

StoreRoleRequest
UpdateRoleRequest

StoreMenuRequest
UpdateMenuRequest

SyncUserRolesRequest
SyncRoleMenusRequest

```

Never trust IDs received from the browser.

---

# 34. DATABASE TRANSACTIONS

Use:

```php
DB::transaction(...)

```

for multi-step operations such as:

```text
Create User + Assign Roles

Update User + Sync Roles

Update Role + Sync Menus

Delete Role + Cleanup Relationships

```

---

# 35. SOFT DELETE STRATEGY

Decide explicitly which entities should use:

```text
SoftDeletes

```

Prefer soft deletion for administrative master records where historical auditability matters.

Do not accidentally allow a soft-deleted role/menu to grant authorization.

---

# 36. DATABASE SEEDERS

Provide:

```text
RoleSeeder
MenuSeeder
AdminUserSeeder
RoleMenuSeeder

```

Seed initial roles:

```text
Super Administrator
Administrator

```

Seed menus:

```text
Dashboard

Administration
    Users
    Roles
    Menus
    Activity Logs

```

Create a development-only initial administrator safely.

Never hard-code a production password in source control.

---

# 37. ADMIN DASHBOARD

Create a dashboard containing useful counts:

```text
Total Users
Active Users
Roles
Menus
Recent Activities
Unauthorized Attempts

```

Do not expose sensitive audit information to unauthorized users.

---

# 38. UI / UX

Build clean Bootstrap 5 administrative pages.

Provide:

```text
Sidebar
Top Navbar
Breadcrumbs
Alerts
Validation Messages
Pagination
Search
Filters
Confirmation Modals
Empty States

```

Sidebar should highlight the current menu based on:

```text
Route::currentRouteName()

```

Parent menu should remain expanded when a child route is active.

---

# 39. SECURITY

Implement protection against:

```text
CSRF
Mass assignment
SQL injection
ID tampering
Privilege escalation
Unauthorized direct URLs
Inactive role access
Inactive menu access
Deleted-role access
Route spoofing
Open redirects

```

Never trust authorization information sent from JavaScript.

Every decision must be recalculated/verified server-side.

---

# 40. USER STATUS

Support:

```text
Active
Inactive

```

Inactive users must not retain application access.

Create appropriate middleware or authentication checks.

---

# 41. ROLE STATUS

Roles support:

```text
is_active

```

Inactive roles must contribute **zero effective permissions**.

Example:

```text
User
 ├── Finance Officer [ACTIVE]
 └── Auditor [INACTIVE]

```

Only Finance Officer menus are effective.

---

# 42. MENU STATUS

Support separately:

```text
is_active
is_visible

```

Meaning:

```text
is_active = false
→ route authorization disabled

is_visible = false
→ hidden from sidebar

```

Define whether an active but hidden menu remains directly accessible.

Recommended behavior:

```text
active=true, visible=false

```

can authorize a non-navigation route while keeping it out of the sidebar.

Document this distinction.

---

# 43. TESTING — CRITICAL

Create comprehensive automated tests.

## User/Role tests

Test:

```text
User with one role
User with multiple roles
Duplicate role assignment
Inactive role
Deleted role
No roles

```

## Menu tests

Test:

```text
Root menu
Child menu
Nested menu
Inactive menu
Hidden menu
Empty parent
Menu ordering

```

## Authorization tests

Verify:

```text
authorized route → 200
unauthorized route → 403
guest → authentication redirect/401 as appropriate
super admin → allowed
inactive user → denied
inactive role → denied
inactive menu → denied

```

## Multi-role union

Example:

```text
Role A → Menus 1,2,3
Role B → Menus 3,4,5

```

Expected:

```text
1,2,3,4,5

```

No duplicates.

---

# 44. DIRECT-URL SECURITY TEST

Explicitly test:

User sidebar contains only:

```text
Dashboard
Reports

```

User manually requests:

```text
/admin/users

```

Expected:

```text
403 Forbidden

```

This test is mandatory.

---

# 45. CACHE TESTS

Verify cache invalidation after:

```text
role attached
role detached
role deactivated
menu attached
menu detached
menu deactivated
menu route changed

```

Authorization must change immediately after administrative modifications.

---

# 46. AUDIT TESTS

Verify that:

```text
Role assignment
Role removal
Menu assignment
Menu removal
Unauthorized access

```

produce appropriate audit entries.

Verify passwords and secrets are never included.

---

# 47. PERFORMANCE REQUIREMENTS

Prevent:

```text
N+1 queries
role/menu query on every sidebar node
recursive database calls
full menu table retrieval where unnecessary

```

Use:

```text
eager loading
cache
collection transformations
database indexes

```

Provide query-count/performance observations in development documentation.

---

# 48. DOCUMENTATION

Generate:

```text
README.md
INSTALLATION.md
RBAC_ARCHITECTURE.md
DATABASE_SCHEMA.md
MENU_AUTHORIZATION.md
ACTIVITY_LOGGING.md
SECURITY.md
TESTING.md
DEPLOYMENT.md

```

Documentation must explain both installation and architectural reasoning.

---

# 49. DATABASE ERD

Provide an ERD representing:

```text
users
   │
   │ M:N
   ▼
roles
   │
   │ M:N
   ▼
menus
   │
   └── self-reference(parent_id)

users / models
   │
   ▼
activity_log

```

Include foreign keys and cardinalities.

---

# 50. AUTHORIZATION FLOW DOCUMENTATION

Document this request flow:

```text
HTTP Request
      │
      ▼
Authentication
      │
      ▼
Active User Check
      │
      ▼
Named Route
      │
      ▼
Menu Authorization Middleware
      │
      ▼
User Roles
      │
      ▼
Active Roles
      │
      ▼
Role → Menu Mapping
      │
      ▼
Active Authorized Menu/Route?
      │
   ┌──┴───┐
   │      │
  YES     NO
   │      │
   ▼      ▼
Controller 403
           │
           ▼
      Audit Log

```

---

# 51. SIDEBAR FLOW

Document:

```text
Authenticated User
       │
       ▼
Active Roles
       │
       ▼
Menus for all Roles
       │
       ▼
UNION
       │
       ▼
Remove Duplicates
       │
       ▼
Active + Visible
       │
       ▼
Build Parent/Child Tree
       │
       ▼
Remove Empty Parents
       │
       ▼
Sort
       │
       ▼
Cache
       │
       ▼
Render Sidebar

```

---

# 52. DELIVERABLE EXPECTATION

Generate a complete, runnable Laravel 12 implementation.

Do not provide pseudo-code where working Laravel code can reasonably be produced.

For every file provide:

```text
File path
Complete file contents
Explanation where necessary

```

Include:

```text
composer commands
artisan commands
migrations
models
controllers
middleware
services
requests
events/listeners
routes
Blade views
seeders
factories
tests
configuration
documentation

```

---

# 53. INSTALLATION COMMANDS

Provide exact commands from a fresh Laravel 12 application through completion.

For example, cover:

```text
composer installation
npm installation
environment configuration
package installation
package publishing
migrations
seeders
Vite build
tests
development server

```

Do not assume undocumented manual steps.

---

# 54. FINAL VALIDATION

Before considering implementation complete, demonstrate these scenarios:

### Scenario A

```text
User A
Role: Finance Officer

Allowed:
Dashboard
Finance
Payment Vouchers

Denied:
Users
Roles
Activity Logs

```

### Scenario B

```text
User B
Roles:
Finance Officer
Auditor

```

Sidebar must contain the union of both roles' menus.

### Scenario C

User B manually enters a URL belonging to an unauthorized menu.

Expected:

```text
403
+
unauthorized attempt activity log

```

### Scenario D

Administrator removes `Payment Vouchers` from Finance Officer.

Without requiring the affected user to log out:

```text
sidebar entry disappears
direct URL becomes 403

```

### Scenario E

Administrator deactivates a role.

All permissions inherited exclusively through that role become unavailable immediately.

---

# 55. ARCHITECTURAL PRINCIPLE

The final implementation must enforce:

```text
VISIBILITY ≠ AUTHORIZATION

```

Sidebar visibility is only a representation of permissions.

The actual security boundary is:

```text
Authentication
        +
Active User
        +
Active Role
        +
Role/Menu Mapping
        +
Named Route Authorization
        +
Backend Middleware

```

Never depend on Blade, JavaScript, disabled buttons, hidden links, or sidebar visibility for security.

---

# FINAL OUTPUT

Produce the implementation **phase-by-phase** in the following order:

```text
Phase 1  — Project setup and packages
Phase 2  — Database schema and ERD
Phase 3  — Models and relationships
Phase 4  — Custom RBAC authorization engine
Phase 5  — Authorization middleware
Phase 6  — Dynamic menu/navigation service
Phase 7  — Users CRUD
Phase 8  — Roles CRUD
Phase 9  — Menus CRUD and hierarchy
Phase 10 — User ↔ Role management
Phase 11 — Role ↔ Menu management
Phase 12 — Activity/Audit logging
Phase 13 — Caching and invalidation
Phase 14 — Administrative frontend
Phase 15 — Seeders and initial setup
Phase 16 — Automated security/RBAC tests
Phase 17 — Performance optimization
Phase 18 — Production hardening
Phase 19 — Documentation
Phase 20 — Final end-to-end validation

```

At the end, provide the complete directory tree and verify that the application can be installed from scratch using the documented commands.

The result must be a **production-ready reusable Laravel 12 RBAC foundation**, not a tutorial or simplified demonstration.