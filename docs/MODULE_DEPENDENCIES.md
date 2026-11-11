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

AffiliationPrograms now provides `affiliations.id` (institution link), `affiliation_programs.id` (affiliation link), and `program_template_versions.id` (program and immutable published snapshot). AcademicStructure must explicitly validate that a referenced version is published; no consumer or enrollment relationship exists yet. Eloquent guards do not protect against raw SQL or query-builder updates.

The curriculum extension provides stable-after-publication IDs for `curriculum_semesters`, `curriculum_courses`, `curriculum_assessments`, and `curriculum_grade_bands`. Draft IDs are replaced during each save. Future enrollment must link to published curriculum courses/semesters; marks entry to assessment IDs; results to published grade bands, with restrictive foreign keys and explicit version/published-state validation. These links and university-specific calculation policies are not implemented.

AcademicStructure now provides `academic_years.id`, `academic_cohorts.id` linked to a published template version and starting year, and `academic_semester_schedules.id` linked to a specific curriculum semester and academic year. Future Admissions/Students must select valid cohort/schedule IDs and enforce consistency with their published curriculum; future teaching and assessment modules must reference appropriate curriculum course and assessment IDs. These downstream links and institution-scoped authorization remain unimplemented.

Academics master-data work is partial. The new `programs` table is currently independent of the existing `affiliation_programs` and published curriculum chain. The missing integration must preserve existing version and cohort references. Fee templates are master data only and have no accounting posting integration.

The completed Academics catalog links `affiliation_programs.catalog_program_id` to `programs.id` optionally. Existing affiliation IDs and published template/cohort foreign keys remain unchanged. Program-level, faculty and fee-template master data belong to AffiliationPrograms. Fee heads and templates are configuration only; future accounting and admissions modules must define how fees are assessed and posted to the centralized ledger.

## Standalone Academics redesign

University Listing uses the universities table directly. Basic program CRUD depends on program levels and can reference a faculty and fee template. Both workflows operate independently of institution affiliations.
