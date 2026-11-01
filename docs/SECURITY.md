# Security

Controls implemented:
- CSRF on state-changing web forms.
- Server-side Form Requests.
- Eloquent parameter binding.
- `$fillable` allowlists.
- Backend menu-access middleware.
- Active-user middleware.
- Active-role and active-menu filtering.
- Named-route wildcard authorization.
- Rate-limited unauthorized-attempt auditing.
- Cache invalidation after RBAC changes.
- Cycle prevention in menu parent updates.
- Last privileged role protection at role-level by preventing super-admin role deletion/deactivation.
- Security response headers.
- Development-only Debugbar config with auth/session/config collectors disabled.

Operational recommendations:
- Enforce MFA/SSO for privileged institutional accounts.
- HTTPS only.
- Secure, HttpOnly, SameSite cookies.
- Centralized secrets manager.
- WAF/reverse proxy rate limiting.
- Database backups and tested restore.
- Alerting on repeated unauthorized events.
