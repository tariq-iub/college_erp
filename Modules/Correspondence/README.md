# Official Correspondence

Administration → Settings → Letter Format controls the A4 template, placeholders, margins, reference prefix, and footer. The registry and sanitizer are in `LetterTemplateService`. The four core placeholders are required. Template CSS is restricted and external resources are disabled in previews and PDFs.

Administration → Official Correspondence provides searchable letters, private enclosures, print/PDF, and user-initiated email dispatch with audit history. Reference numbers are allocated transactionally per year; an editable reference may also be entered. Enclosures use the project's private local storage rather than its public media disk.

Create Letter writes a template-rendered body. Attach Letter records the same correspondence metadata but stores a single private PDF or image with no typed body. The attached file is separate from optional enclosures and can be replaced on edit. Preview, print, and download serve the original file only to users with correspondence access; email dispatch attaches that original file automatically. The project uses its existing custom `HasMedia` implementation, so private correspondence files remain in the dedicated `official_letter_attachments` storage instead of public Spatie media.
