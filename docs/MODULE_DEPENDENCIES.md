# Module dependencies

- Every business module integrates with the existing IdentityAccess authorization and audit foundation.
- Institution supplies organizational identity to affiliation programs, academic structure and HR.
- AffiliationPrograms owns versioned university/program templates; AcademicStructure uses specific versions for offerings and periods.
- FinanceAccounting owns the shared balanced ledger and posting contracts; Admissions consumes fee/accounting contracts. Students depends on Admissions and AcademicStructure.
- FacultyHR supplies employees and faculty; AcademicsAssessment depends on Students, AcademicStructure and FacultyHR. Payroll depends on FacultyHR and FinanceAccounting.
- Expenses and BankReconciliation use FinanceAccounting; neither maintains an independent ledger.
- ReportsAnalytics consumes authorized domain data; WorkflowVisualization consumes privacy-aware workflow projections, not unrestricted sensitive records.

These are planning dependencies, not implemented integration contracts. Confirm ownership and exact interfaces during each module's design.

Institution now exposes a stable `institutions.id`, name, unique code, contact fields and active flag. This is a global directory, not a tenant boundary. There are no cross-module foreign keys yet; future modules must define their own links, historical behavior and scoped authorization.
