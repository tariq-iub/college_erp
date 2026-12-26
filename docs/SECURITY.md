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
- New Debug Bar is a development-only dependency, restricted to the `local` environment by default and disabled in production with `NEWDEBUGBAR_ENABLED=false`. Its profiles can contain diagnostic request and query data, so do not expose it in shared or production environments.

Operational recommendations:
- Enforce MFA/SSO for privileged institutional accounts.
- HTTPS only.
- Secure, HttpOnly, SameSite cookies.
- Centralized secrets manager.
- WAF/reverse proxy rate limiting.
- Database backups and tested restore.
- Alerting on repeated unauthorized events.

## Private uploads

Affiliation letters, marksheets, admission-test result cards, and support-ticket attachments are stored on the `media_private` disk, outside the web root. A model opts in by implementing `App\Contracts\HasPrivateMedia`, and its owning module serves the file through an authorized route. Student photos, avatars, the institution logo, and announcement attachments stay on the public `media` disk.
