# Project Guidance

## Module Boundaries

This is a live modular codebase. Preserve all existing functionality in every change, and keep each module independent so different developers can work on separate modules in parallel.

- Keep every file for a feature inside the module that owns it, under `Modules/<Module>`: controllers, requests, models, services, providers, migrations, routes, views, and tests (`Modules/<Module>/tests`). Do not add module code to `app/`, `routes/`, `resources/`, or `database/`. Those folders hold only the shared core, such as users, media, support tickets, and the layouts.
- Modules communicate only through each other's published interfaces. Put an interface in `Modules/<Module>/app/Contracts`, bind it in that module's service provider, and have other modules type-hint the interface. Accept and return plain values (IDs, strings, arrays, or simple objects), not Eloquent models.
- Do not query another module's tables, use its models, or call its internal classes from new or modified code. If the interface you need does not exist, add a method to the owning module's contract.
- Some existing code still crosses these boundaries. Do not extend it. Replace the crossing with a contract when a change touches that code and it can be done without altering behavior.
- The shared core must not name module classes in new code. Let modules opt in by implementing an `App\Contracts` interface.

## Interface and Behavior Standards

Support Light and Dark mode on every screen. The theme is `data-theme` on `<html>`, set before first paint by `partials/theme-head` and changed by `theme.js` (saved in `localStorage` as `campusone-theme`). Take every color from the `--erp-*` tokens in `erp-theme-tokens.css`; never hardcode a color in a view or stylesheet. Bootstrap classes such as `bg-light`, `bg-white`, `text-secondary`, and `alert-*` already follow the tokens. Use the status tokens in matching pairs (`--erp-success-text` on `--erp-success-soft`). Dark tokens apply to screens only, so pages always print light, and standalone print and PDF views must not load the theme.

Headings use Plus Jakarta Sans (`--erp-font-display`) and all other text uses Inter (`--erp-font`). Keep animations short and limited to color, opacity, and transform.

Use Title Case for UI titles, headings, button labels, and navigation labels. Write labels such as **Add Record**, **University Listing**, and **Back to Programs**. Capitalize the first and last words and other major words. Keep short articles, conjunctions, and prepositions lowercase within a label where appropriate. Preserve acronyms and user-entered names as written. Use sentence case for explanatory text and validation messages.

Use the Roles directory as the standard for data tables. Render directory and list tables with `<x-directory-table>`, place any search or header actions in its `tools` slot, and pass a paginator as `records` for record totals and pagination. Use Title Case column headings with `scope="col"`, right-aligned Actions with the existing `action-group` and `action-btn` classes, `<x-status-badge>` for record status, and `<x-directory-empty>` with the correct column count for empty results.

Always show the shared pagination footer on paginated listings, including empty and single-page results. Use `<x-table-pagination-footer>` for listings that do not use `<x-directory-table>`, and preserve filter query strings in pagination links.

Render directory table headings in uppercase using the shared directory-table styling, while retaining Title Case in the underlying labels.

For directory pages, put a plus icon on the create/add action and align search and filter controls to the right. Do not show count pills in headers of paginated cards: the pagination footer already reports the total. Non-paginated cards may show a right-aligned count pill with a Title Case singular or plural label. Include a search icon on search buttons. When a directory supports viewing deleted records, use the `show-deleted` option of `<x-page-header>` to place a highlighted/dimmed Show Deleted toggle immediately after Collapse Header. Preserve existing filters when toggling and preserve the toggle state when searching or paginating. Implement the filter and deleted-record handling on the server; never present a toggle that does not work.

Do not place search icons inside listing search inputs. Keep search icons on search buttons.

Follow the Fee Template detail view for card layout. Use `card-header` for section headings, `card-body` for content, and `card-footer` for card-wide actions or pagination. Use the shared theme for typography, padding, borders, and backgrounds. Keep submit buttons associated with their original form when placing them in a footer.

When adding a single-select Select2 field, match the standard Bootstrap form-select appearance using the shared styles in `college-erp.css`. Add `erp-select2` to the select and initialize Select2 with `selectionCssClass: 'form-select erp-select2-selection'`, `dropdownCssClass: 'erp-select2-dropdown'`, and `width: '100%'`. Load the project's bundled Select2 CSS and JavaScript on the page. Preserve labels, validation feedback, search, and any existing selection behavior.

For file uploads, use a native `<input type="file">` with the shared styling in `college-erp.css` so new and dynamically added fields inherit the same appearance automatically. Provide an associated label, describe accepted formats and size limits where applicable, and preserve native keyboard access, selected filenames, validation feedback, and existing previews. Do not replace the input with an inaccessible custom control.

Use `type="tel"` for phone and mobile inputs and the shared phone-field styling in `college-erp.css`. Keep ordinary input padding when no phone icon or country selector is present; do not reserve empty icon space. In listing tables, place the Created column immediately before Actions and align its heading and values to the right.

Use the shared `input-masks.js` for dedicated CNIC and Pakistani phone/mobile inputs: add `data-mask="cnic"` (15 characters, numeric input mode, `00000-0000000-0` placeholder) or `data-mask="phone"` (12 characters, numeric input mode, `0300-1234567` placeholder). Do not apply these masks to general search fields or mixed identifiers such as NTN / CNIC. Preserve existing international and other legacy values until the user edits them.

When a listing includes a Created column, show the creation date with the time beneath it, using the existing Program Levels directory presentation and a dash when the timestamp is unavailable.

All success notifications must use SweetAlert2. For redirect-based successes, flash the message as `success` and rely on the shared layout's `partials.success-alert` implementation; do not add inline Bootstrap success alerts or duplicate SweetAlert calls. Authentication status messages use the same shared notification through the authentication layout. For asynchronous success notifications, use SweetAlert2 and pass user-controlled content as text, never HTML. Preserve existing error and validation feedback unless the task explicitly changes it.

Use the shared SweetAlert2 confirmation for delete forms: add `data-confirm-delete` with a clear message, retaining CSRF and method spoofing. For permanent deletion, also use `data-confirm-title` and `data-confirm-button` to distinguish the irreversible action. Do not use inline native `confirm()` for deletion.

Use the shared SweetAlert2 confirmation for restore forms: add `data-confirm-restore` with a clear message and retain the existing CSRF protection. Do not use inline native `confirm()` for restoration.

Use a single current institution, resolved through `Modules\Settings\Services\SettingsService::institution()`. Do not add multi-institution CRUD or selectors. Keep historical institution records and their foreign keys intact.

Manage the institution logo from Settings → Institution using the project's existing `HasMedia` `logo` collection. Use it on official documents, vouchers, letters, and print views. Sidebar, top bar, sign-in, and error pages always show the CampusOne product logo through `<x-brand-logo>` (`full`, `mark`, or `wordmark`), with the current institution name as a compact subtitle in the sidebar and top bar. Sign-in, forgot-password, and reset-password pages use `partials/auth-lockup`, which shows the institution name under CampusOne and never the uploaded institution logo. The single standard for the application logo is `public/assets/img/logo.webp`, rendered only through `<x-brand-logo>`; use `assets/img/logo.png` only where WebP is unsupported, such as email clients, DomPDF, and the Apple touch icon. Its white parts need a dark surface, so the component adds an indigo tile (`--brand-tile`) on light ones. The single favicon is `public/favicon.ico`, loaded through `partials/favicon` in every layout and standalone view, but not in PDFs. Official documents show the uploaded institution logo or none, never the application logo. Validate SVGs with `InstitutionLogoService` before storage. The institution code is optional; retain existing values.

Administration → Settings owns Institution, Email Settings, and System & Display preferences. The Institution record owns the business name and contact details. Email Settings stores Laravel mail transport, host, port, encryption, username, encrypted password, and sender identity; apply them through `MailSettingsService` with `.env` fallback for unset values. Use `setting($key, $default)`, `format_currency($amount)`, `format_date($date)`, and `format_time($time)` for shared values and presentation. Use `setting('rows_per_page', 15)` for listing page sizes and preserve query strings. Use the centralized institution name, document logo, currency position, date/time formats, and footer text instead of hardcoded display values. Keep machine-readable date values in the format required by their inputs and APIs.

Administration → Settings also provides the Letter Format tab. Define correspondence placeholders in `Modules\Correspondence\Services\LetterTemplateService`; validate required `{{to}}`, `{{subject}}`, `{{content}}`, and `{{from}}` tokens, escape text, sanitize HTML, and keep preview and PDF rendering isolated from external resources.

Official Correspondence belongs to the Correspondence module under Administration. Created letters render with the saved HTML template; attached letters contain a single private PDF or image and have no required typed body. Keep the attached letter separate from optional enclosures, replace its file safely, and authorize preview and download by letter. Email an attached letter's original file automatically; generate a PDF only for created letters. Protect all actions with existing menu authorization and CSRF rules, store files on the private local disk, and scope attachment access to its letter. Generate yearly reference numbers under a database lock and audit email dispatches without storing secrets. Never dispatch email without an explicit user action.

## Migration Conventions

Keep one authoritative anonymous creation migration per table in the owning migration path. Order filenames globally across modules so parents precede dependents. Declare the primary key, relational IDs, domain fields, flags and lifecycle metadata before timestamps. Preserve custom timestamp definitions. Place soft deletes last when used, followed only by table-level indexes and constraints. Drop the same table in down(). Keep starter data and permissions reproducible. See docs/MIGRATION_CONSOLIDATION.md for the fresh-install baseline. Never apply rewritten history as an incremental upgrade to an existing database.
