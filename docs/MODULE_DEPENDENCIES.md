# Module dependencies

- IdentityAccess supplies user accounts and the menu authorization used by Data Library, Academics, Admissions, and FacultyHR routes.
- Data Library owns institutions, universities, program levels, faculties, fee heads, fee templates, designations, and student document types. Academics catalog programs refer to program levels, faculties, and optional fee templates; FacultyHR employees reference designations, and Admissions uses the document types for student checklists.
- Academics owns programs, academic sessions, and session programs. Session programs reference catalog programs and universities, and can store an affiliation or renewal letter through shared media.
- Admissions owns student records, qualifications, addresses, emergency contacts, and admission-test records. Academic sessions and session programs are used by admission-test entry.
- FinanceAccounting enrollments reference students and session programs. A program's fee template supplies initial fee-head values for student fee packages. Installments, challans, and payments depend on those packages and enrollments.
- Student directory and registration routes, controllers, and views belong to Admissions. Fee-package routes, controllers, and views belong to FinanceAccounting; the modules share enrollment and fee models through Eloquent relationships.
- FinanceAccounting manages Banks independently of its student fee workflows; bank records are not yet linked to payments or reconciliation.
- FacultyHR owns employees.
- FinanceAccounting currently implements student fee transactions. A shared general ledger, payroll accounting, and bank reconciliation remain separate future work.
