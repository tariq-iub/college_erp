# Module roadmap

The enabled IdentityAccess foundation is the dependency for all modules. Verification on SQLite passed; configured MySQL migration status remains unknown. Institution, AffiliationPrograms and the initial AcademicStructure phase are implemented and enabled; the remaining business modules are disabled placeholders. Implement one approved phase at a time; each phase starts with a concrete design and ends with tests and handover updates.

1. **Institution (implemented)** — institutional identity and organizational master data; establish stable identifiers and ownership boundaries.
2. **AffiliationPrograms (initial phase implemented)** — universities/affiliations and versioned program templates; published versions must protect historical enrollments.
3. **AcademicStructure (initial phase implemented)** — academic periods, organizational offerings and structure tied to template versions.
4. **FinanceAccounting foundation** — shared chart of accounts and centralized, balanced double-entry posting contracts before fee or payroll transactions.
5. **Admissions** — application and admission workflows referencing offerings and fee contracts.
6. **Students** — student identity, enrollment and lifecycle referencing admissions and academic versions.
7. **FacultyHR** — employee/faculty records and employment lifecycle.
8. **AcademicsAssessment** — teaching, assessment and LMS-lite using students, academic structures and faculty.
9. **Payroll** — HR-driven payroll posting through the shared accounting service.
10. **Expenses** — expense workflows and shared accounting postings.
11. **BankReconciliation** — bank transactions and reconciliation against the central ledger.
12. **ReportsAnalytics** — authorized reporting across available domain data.
13. **WorkflowVisualization** — scenario-driven, privacy-aware interactive projections of supported workflows.

Ordering is provisional: refine contracts and dependencies as each approved module is designed. Obtain approval before each subsequent module under the master contract.

AffiliationPrograms now includes semester-level course, assessment and grade-band templates. AcademicStructure, Students and AcademicsAssessment still need to implement published-version references, course enrollment, teaching assignments, marks, attempts, grading calculations and results approval; template storage alone does not implement these workflows.

Academics master data is partially implemented. Complete Manage Programs and fee-template administration, connect the catalog to existing affiliation programs without changing historical references, and verify deployment before proceeding to further modules.

Academics management now includes catalog programs, program levels, faculties, fee heads and templates, plus optional links to existing affiliation programs. Later admissions and finance phases must establish fee assessment, historical fee snapshots and centralized accounting integration.

## Standalone Academics redesign

Standalone University Listing and basic program management are the current Academics scope. University affiliation design is deferred.
