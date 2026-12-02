# Data Library

Data Library manages Institutions, University Listing, Program Levels, Faculties, Fee Heads, Fee Templates, and Designations. These entries are grouped under Data Library in the sidebar. Designations retain their existing URLs, route names, and menu grants; employees reference the Data Library designation model.

Student Documents manages the document types shown on each student's document checklist. The initial types are CNIC Front, CNIC Back, Domicile, Affidavit, and NOC. Types can be searched, edited, soft-deleted, and restored; existing uploaded files remain available when their type is inactive or deleted. Grant the Student Documents menu to roles that should manage these types.

Institution records support an optional website and logo (JPG, PNG or WebP, maximum 2 MB). Logos use the shared `media` disk and can be replaced from the edit screen. The server enforces `INSTITUTION_MAX_COUNT` from `.env`, which defaults to `1`; the Create Institution action is hidden when the limit is reached, and direct creation requests are also rejected. The count includes soft-deleted records so the limit cannot be bypassed by deleting one. Existing records are not removed if their count exceeds the configured limit, and remain editable. The demo seeder respects the same limit. After changing the setting, clear or rebuild Laravel's configuration cache.
