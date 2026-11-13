# Module dependencies

- IdentityAccess protects Academics and Students routes with authentication, active-user checks, and role menu grants.
- Institution provides the institution identity used by existing affiliation records. University Listing and the program catalog operate independently of those records.
- Academics owns the catalog, program levels, faculties, fee heads, fee templates, academic sessions, and session program assignments. Assignments reference catalog programs.
- Students owns student identity, qualifications, addresses, and emergency contacts. The city lookup comes from the seeded MIS city directory. Student registration currently has no enrollment link.
- Future Admissions and AcademicsAssessment workflows can reference Academics offerings. FinanceAccounting owns future fee posting, ledger, and reconciliation contracts.
