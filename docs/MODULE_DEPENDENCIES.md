# Module dependencies

- IdentityAccess protects Academics and Students routes with authentication, active-user checks, and role menu grants.
- Data Library owns institution, university, fee head, and fee template reference data.
- Academics owns the catalog, program levels, faculties, academic sessions, and session program assignments. Assignments reference catalog programs.
- Students owns student identity, qualifications, addresses, and emergency contacts. The city lookup comes from the seeded MIS city directory. Student registration currently has no enrollment link.
- Future Admissions and AcademicsAssessment workflows can reference Academics offerings. FinanceAccounting owns future fee posting, ledger, and reconciliation contracts.
