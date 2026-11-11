# Project Guidance

Use Title Case for UI titles, headings, button labels, and navigation labels. Write labels such as **Add Record**, **University Listing**, and **Back to Programs**. Capitalize the first and last words and other major words. Keep short articles, conjunctions, and prepositions lowercase within a label where appropriate. Preserve acronyms and user-entered names as written. Use sentence case for explanatory text and validation messages.

Use the Roles directory as the standard for data tables. Render directory and list tables with `<x-directory-table>`, place any search or header actions in its `tools` slot, and pass a paginator as `records` for record totals and pagination. Use Title Case column headings with `scope="col"`, right-aligned Actions with the existing `action-group` and `action-btn` classes, `<x-status-badge>` for record status, and `<x-directory-empty>` with the correct column count for empty results.

Follow the Fee Template detail view for card layout. Use `card-header` for section headings, `card-body` for content, and `card-footer` for card-wide actions or pagination. Use the shared theme for typography, padding, borders, and backgrounds. Keep submit buttons associated with their original form when placing them in a footer.
