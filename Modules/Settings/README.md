# Settings

Administration → Settings manages the current institution, application branding, and display preferences. Historical institution records are retained to preserve existing foreign keys. The current institution is resolved through `SettingsService::institution()`.

Use `setting()`, `format_currency()`, `format_date()`, and `format_time()` in application code. Use `setting('rows_per_page', 15)` for paginated listings. Changing settings invalidates the shared cache. An optional SMTP password is encrypted at rest and applied when the mail manager is resolved; leaving it blank preserves its previous value. The Institution tab manages the optional logo in the existing HasMedia `logo` collection. PNG, JPG, WebP, and a restricted, validated subset of SVG are accepted. Replacing a logo preserves media in other collections. The institution code is optional and existing values are retained.
