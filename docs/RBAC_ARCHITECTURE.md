# RBAC Architecture

## Relationship
```mermaid
erDiagram
 USER }o--o{ ROLE : role_user
 ROLE }o--o{ MENU : menu_role
 MENU o|--o{ MENU : parent_id
 USER ||--o{ ACTIVITY_LOG : causer
```

## One authoritative decision service
All access decisions converge on `App\Services\AuthorizationService`:
- `getEffectiveRoleSlugs`
- `getEffectiveMenuIds`
- `getEffectiveMenus`
- `canAccessMenu`
- `canAccessRoute`
- `isSuperAdmin`

The model convenience methods delegate to this service.

## Route matching
Each menu may store:
- `route_name`: navigation target.
- `route_pattern`: authorization pattern, e.g. `admin.users.*`.

Matching uses Laravel's wildcard-capable string matching (`Str::is` via fluent `str()->is()`), not unsafe substring matching.

## Active / visible semantics
- `is_active=false`: excluded from authorization and sidebar.
- `is_visible=false`, `is_active=true`: can still authorize a direct route but is omitted from navigation.

## Super Admin
The configured `super-admin` slug is checked centrally. CRUD guards prevent deactivation/deletion of that role through the application UI.
