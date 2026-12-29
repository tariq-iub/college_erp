# Settings

Administration → Settings manages the current institution, application branding, and display preferences. Historical institution records are retained to preserve existing foreign keys. The current institution is resolved through `SettingsService::institution()`.

Use `setting()`, `format_currency()`, `format_date()`, and `format_time()` in application code. Use `setting('rows_per_page', 15)` for paginated listings. Changing settings invalidates the shared cache. Email Settings controls the Laravel mailer, SMTP connection, and sender identity. The optional password is encrypted at rest; leaving it blank retains the current password. Unset values fall back to `.env` configuration. The Institution tab manages the optional document logo in the existing HasMedia `logo` collection. PNG, JPG, WebP, and a restricted, validated subset of SVG are accepted. Replacing a logo preserves media in other collections. The sidebar and top bar retain the local College ERP logo. The institution code is optional and existing values are retained.

## Campus Location & Attendance Geofencing

The Institution tab also stores the campus coordinates, the allowed radius (5 to 5000 meters, 15 by default), and whether to enforce it. Other modules check a position through `Contracts\AttendanceGeofence`, which never exposes the institution model. Nothing is enforced until both coordinates are saved. Browsers share location only over HTTPS or on localhost, so serve the site over HTTPS before saving coordinates.
