# Module dependencies

All modules depend on existing IdentityAccess. Admissions depends on AffiliationPrograms, AcademicStructure, and fee/accounting contracts. Students depends on Admissions and AcademicStructure. AcademicsAssessment depends on Students and FacultyHR. Payroll depends on FacultyHR and FinanceAccounting. Expenses and BankReconciliation depend on FinanceAccounting. Visualization consumes read-only workflow projections.
