# College ERP interface theme

The Laravel layouts load the shared theme partial after the local Bootstrap 5.3.6, icon styles and existing ERP stylesheet. The new styles are served from `public/assets/css` through the existing asset helper and require no build step.

| Stylesheet | Responsibility |
| --- | --- |
| `erp-theme-tokens.css` | Palette, typography, spacing, shadows, radii, motion and shared Bootstrap variables |
| `erp-theme-layout.css` | Sidebar, mobile drawer, header, page spacing, sign-in and error layouts |
| `erp-theme-components.css` | Forms, buttons, cards, tables, pagination, status labels and Bootstrap overlays |
| `erp-theme-dashboard.css` | Dashboard summary, account breakdown and KPI grid |

Use `--erp-primary` (#4249bb) for primary actions, `--erp-nav` (#171f3b) for navigation, `--erp-canvas` (#f3f5fc) for the page and `--erp-surface` (#fff) for cards. Use `--erp-text` and `--erp-muted` for primary and secondary text. The font stack uses Inter when available, then Segoe UI and system fonts. Controls and cards use the shared radius and shadow tokens. The five KPI tones are local to the dashboard and pair darker foreground colors with lightly tinted surfaces.

The shared Blade layouts, page header, alerts and standard Bootstrap markup provide the default appearance for administration and academic modules. Keep responsive wrappers around tables. Preserve labels and IDs on fields and use text alongside semantic status colors. The mobile drawer retains the existing sidebar markup and toggle hooks. It manages focus, closes on Escape, and resets when crossing the desktop breakpoint. Reduced-motion styles are provided by the existing ERP stylesheet.

Paginated cards omit header count pills because the always-visible pagination footer reports the record range and total. The shared `x-directory-table` enforces this for paginator-backed listings. For a non-paginated card, a count pill may appear at the right of the header with a Title Case singular or plural label.

The dashboard uses the existing five counts and audit records. The active-account percentage is calculated from the same account counts and has an empty state when there are no accounts. Account links retain their existing permission checks. The theme includes styles for Bootstrap components when they are used by the application.

## Verification

- Laravel regression suite passed 27 tests with 142 assertions using in-memory SQLite and isolated caches. It covers authentication, route authorization, and module form submissions and validation.
- Headless Chrome checks used a separate seeded SQLite database. The 1440 px desktop and 390 px mobile runs verified sign-in, dashboard rendering, account dropdown, compact sidebar, nested navigation, the mobile drawer's automatic focus and Escape return, required-field validation, and navigation to users and audit logs. The mobile dashboard fit the viewport without document-level horizontal overflow.
- The initial browser runs surfaced legacy sidebar styling and focus timing conflicts. The theme now sets navigation colors at the sidebar and waits for the drawer to become focusable before retrying initial focus. The final browser run passed.
- Bootstrap component styling applies to modals, toasts, tabs and accordions where used. Browser checks covered representative pages, dropdowns and the drawer. A full WCAG audit, additional browsers, and interactions with every optional plugin were outside this verification run.
