# Data Library

Data Library manages Institutions, University Listing, Program Levels, Faculties, Fee Heads, Fee Templates, and Designations. These entries are grouped under Master Data in the sidebar (menu slug `data-library`). Designations retain their existing URLs, route names, and menu grants; employees reference the Data Library designation model.

Expense Heads provides a searchable, filterable directory with soft deletion and restoration. Each head automatically owns a distinct Finance expense ledger account; code, name, and active status stay synchronized without replacing the account or its journal history. Deleting a head deactivates its account, and restoring it restores the head's configured active status. Codes and names remain reserved after soft deletion, and existing unrelated or system ledger account codes cannot be reused. `ExpenseHeadSeeder` creates 34 standard heads after the Finance system accounts; rerunning it does not recreate deleted heads. Grant the Expense Heads menu to roles that should manage it.

Student Documents manages the document types shown on each student's document checklist. The initial types are CNIC Front, CNIC Back, Domicile, Affidavit, and NOC. Types can be searched, edited, soft-deleted, and restored; existing uploaded files remain available when their type is inactive or deleted. Grant the Student Documents menu to roles that should manage these types.

Employee Documents manages the types shown on each employee's document checklist in the same way. The initial types are CNIC Copy, CV / Resume, Academic Degrees and Transcripts, Appointment Letter, Experience Certificates, and Passport Photo. FacultyHR reads them through `Contracts\EmployeeDocumentTypes`.

Institution details and its optional single-file logo are maintained under Administration → Settings → Institution. The optional institution code is retained for existing records. Historical institution records remain available for existing references; no institution directory or configurable multi-institution limit is provided.

Other modules read fee heads and fee template amounts through `Contracts\FeeCatalog`, bound in the service provider.
