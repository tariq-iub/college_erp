# Activity Logging

`spatie/laravel-activitylog` is used only for auditing, never RBAC.

`AuditService` adds request metadata:
- IP
- full URL
- HTTP method
- user agent

It recursively redacts password/token/secret keys.

Administrative actions recorded include user, role, menu, assignment changes, login/logout, and denied route access. Denied-access logging is rate-limited to reduce storage-amplification abuse.
