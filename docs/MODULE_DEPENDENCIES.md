# Module dependencies

Modules communicate through published contracts, as described under Module Boundaries in `AGENTS.md`. Existing direct model relationships are being replaced gradually.

| Contract | Owner | Used by |
| --- | --- | --- |
| `Modules\FinanceAccounting\Contracts\RegistrationFinance` | FinanceAccounting | Academics, Admissions |
| `Modules\FinanceAccounting\Contracts\ProvisionalRegistrations` | FinanceAccounting | Admissions |
| `Modules\FinanceAccounting\Contracts\RegistrationFeePaid` (event) | FinanceAccounting | Admissions |
| `Modules\FinanceAccounting\Contracts\FeeClearance` | FinanceAccounting | Academics, Examinations, Certificates, ReportsAnalytics, Alerts |
| `Modules\FinanceAccounting\Contracts\RegistrationRoster` | FinanceAccounting | Academics, Teaching, Examinations, Certificates, ReportsAnalytics, Scholarships, Library, Alerts |
| `Modules\FinanceAccounting\Contracts\StudentCharges` | FinanceAccounting | Scholarships, Library |
| `Modules\FinanceAccounting\Contracts\PayrollLedger` | FinanceAccounting | Payroll |
| `Modules\FinanceAccounting\Contracts\BankTransactions` | FinanceAccounting | BankReconciliation, Payroll |
| `Modules\FinanceAccounting\Contracts\FinanceFigures` | FinanceAccounting | ReportsAnalytics |
| `Modules\BankReconciliation\Contracts\ReconciledTransactions` | BankReconciliation | FinanceAccounting |
| `Modules\Academics\Contracts\ProgramCatalog` | Academics | Admissions, FinanceAccounting, Teaching, Examinations, Certificates, ReportsAnalytics, Scholarships, Library, Alerts |
| `Modules\Academics\Contracts\CourseRoster` | Academics | Teaching, Examinations, ReportsAnalytics, Alerts |
| `Modules\Teaching\Contracts\TeachingRecords` | Teaching | Academics |
| `Modules\Teaching\Contracts\CourseworkMarks` | Teaching | Examinations |
| `Modules\Teaching\Contracts\AttendanceFigures` | Teaching | ReportsAnalytics, Alerts |
| `Modules\Examinations\Contracts\ExamRecords` | Examinations | Academics |
| `Modules\Examinations\Contracts\ResultFigures` | Examinations | ReportsAnalytics, Alerts |
| `Modules\FacultyHR\Contracts\TeacherDirectory` | FacultyHR | Teaching |
| `Modules\FacultyHR\Contracts\EmployeeDirectory` | FacultyHR | Payroll, Library |
| `Modules\Library\Contracts\LibraryClearance` | Library | Certificates |
| `Modules\Academics\Contracts\StudentProgress` | Academics | Admissions, FinanceAccounting |
| `Modules\Admissions\Contracts\StudentDirectory` | Admissions | Academics, FinanceAccounting, Teaching, Examinations, Certificates, ReportsAnalytics, Scholarships, Library, Alerts |
| `Modules\DataLibrary\Contracts\FeeCatalog` | DataLibrary | FinanceAccounting |
| `Modules\DataLibrary\Contracts\EmployeeDocumentTypes` | DataLibrary | FacultyHR |
| `Modules\IdentityAccess\Contracts\LoginAccounts` | IdentityAccess | FacultyHR |
| `App\Contracts\CurrentSemesters` | Shared core, implemented by Academics | Student portal, Certificates, ReportsAnalytics, Alerts |
| `App\Contracts\StudentResults` | Shared core, implemented by Examinations | Student portal |
| `App\Contracts\HomePage` | Shared core, implemented by IdentityAccess | Sign-in |
| `App\Contracts\HasPrivateMedia` | Shared core | Models in any module whose uploads must stay private |

- IdentityAccess supplies user accounts and the menu authorization used by Data Library, Academics, Admissions, and FacultyHR routes.
- Data Library owns institutions, universities, program levels, faculties, fee heads, fee templates, designations, and student and employee document types. Academics catalog programs refer to program levels, faculties, and optional fee templates; FacultyHR employees reference designations, and Admissions uses the document types for student checklists.
- Academics owns programs, academic sessions, and session programs. Session programs reference catalog programs and universities, and can store an affiliation or renewal letter through shared media.
- Admissions owns student records, qualifications, addresses, emergency contacts, and admission-test records. Academic sessions and session programs are used by admission-test entry.
- FinanceAccounting uses registrations that reference students and session programs. Historical installment challans, packages, and any existing legacy payment data are retained; the legacy Fee Payments workflow has been removed.
- Student directory and registration routes, controllers, and views belong to Admissions. Student Ledger, challan, expense, and expense-voucher routes, controllers, and views belong to FinanceAccounting; the modules share registration models through Eloquent relationships.
- FinanceAccounting manages Banks independently of its student fee workflows; challan payments can record the bank and deposit slip. BankReconciliation matches them to bank statements.
- FacultyHR owns employees, their documents, and their leave. Payroll reads approved unpaid leave through `EmployeeDirectory`.
- Scholarships owns scholarship types and awards. Library owns books, loans, and lending rules. Finance posts their discounts and fines through `StudentCharges`.
- Alerts owns messaging provider settings, wording, and the record of messages. It finds recipients only through contracts.
- Payroll owns salaries, payslips, and salary payments. Finance posts them to the ledger through `PayrollLedger`.
- BankReconciliation owns bank statements and their matches. Finance asks it before cancelling a payment.
- Certificates owns certificate types, issued certificates, department clearance, and identity cards.
- ReportsAnalytics owns the Reports page. It has no tables and reads other modules only through contracts.
- Teaching owns classes, the timetable, student attendance, materials, and coursework marks.
- Examinations owns grade schemes, exams, roll number slips, final results, and transcripts.
- FinanceAccounting also owns an independent student receivables journal and ledger challans. Historical fee-package transactions are not imported automatically. Payroll and bank reconciliation post to the same journal through Finance contracts.
