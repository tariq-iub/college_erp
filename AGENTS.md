# Project Guidance

Use Title Case for UI titles, headings, button labels, and navigation labels. Write labels such as **Add Record**, **University Listing**, and **Back to Programs**. Capitalize the first and last words and other major words. Keep short articles, conjunctions, and prepositions lowercase within a label where appropriate. Preserve acronyms and user-entered names as written. Use sentence case for explanatory text and validation messages.

Use the Roles directory as the standard for data tables. Render directory and list tables with `<x-directory-table>`, place any search or header actions in its `tools` slot, and pass a paginator as `records` for record totals and pagination. Use Title Case column headings with `scope="col"`, right-aligned Actions with the existing `action-group` and `action-btn` classes, `<x-status-badge>` for record status, and `<x-directory-empty>` with the correct column count for empty results.

Follow the Fee Template detail view for card layout. Use `card-header` for section headings, `card-body` for content, and `card-footer` for card-wide actions or pagination. Use the shared theme for typography, padding, borders, and backgrounds. Keep submit buttons associated with their original form when placing them in a footer.

When adding a single-select Select2 field, match the standard Bootstrap form-select appearance using the shared styles in `college-erp.css`. Add `erp-select2` to the select and initialize Select2 with `selectionCssClass: 'form-select erp-select2-selection'`, `dropdownCssClass: 'erp-select2-dropdown'`, and `width: '100%'`. Load the project's bundled Select2 CSS and JavaScript on the page. Preserve labels, validation feedback, search, and any existing selection behavior.
