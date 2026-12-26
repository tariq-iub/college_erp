# Module dependencies

Modules communicate through published contracts, as described under Module Boundaries in `AGENTS.md`. Existing direct model relationships are being replaced gradually.

| Contract | Owner | Used by |
| --- | --- | --- |
| `Modules\FinanceAccounting\Contracts\RegistrationFinance` | FinanceAccounting | Academics, Admissions |
| `Modules\FinanceAccounting\Contracts\ProvisionalRegistrations` | FinanceAccounting | Admissions |
| `Modules\FinanceAccounting\Contracts\RegistrationFeePaid` (event) | FinanceAccounting | Admissions |
| `Modules\FinanceAccounting\Contracts\FeeClearance` | FinanceAccounting | Academics, Examinations |
| `Modules\FinanceAccounting\Contracts\RegistrationRoster` | FinanceAccounting | Academics, Teaching, Examinations |
| `Modules\Academics\Contracts\ProgramCatalog` | Academics | Admissions, FinanceAccounting, Teaching, Examinations |
| `Modules\Academics\Contracts\CourseRoster` | Academics | Teaching, Examinations |
| `Modules\Teaching\Contracts\TeachingRecords` | Teaching | Academics |
| `Modules\Teaching\Contracts\CourseworkMarks` | Teaching | Examinations |
| `Modules\Examinations\Contracts\ExamRecords` | Examinations | Academics |
| `Modules\FacultyHR\Contracts\TeacherDirectory` | FacultyHR | Teaching |
| `Modules\Academics\Contracts\StudentProgress` | Academics | Admissions, FinanceAccounting |
| `Modules\Admissions\Contracts\StudentDirectory` | Admissions | Academics, FinanceAccounting, Teaching, Examinations |
| `Modules\DataLibrary\Contracts\FeeCatalog` | DataLibrary | FinanceAccounting |
| `App\Contracts\CurrentSemesters` | Shared core, implemented by Academics | Student portal |
| `App\Contracts\StudentResults` | Shared core, implemented by Examinations | Student portal |
| `App\Contracts\HomePage` | Shared core, implemented by IdentityAccess | Sign-in |
| `App\Contracts\HasPrivateMedia` | Shared core | Models in any module whose uploads must stay private |

- IdentityAccess supplies user accounts and the menu authorization used by Data Library, Academics, Admissions, and FacultyHR routes.
- Data Library owns institutions, universities, program levels, faculties, fee heads, fee templates, designations, and student document types. Academics catalog programs refer to program levels, faculties, and optional fee templates; FacultyHR employees reference designations, and Admissions uses the document types for student checklists.
- Academics owns programs, academic sessions, and session programs. Session programs reference catalog programs and universities, and can store an affiliation or renewal letter through shared media.
- Admissions owns student records, qualifications, addresses, emergency contacts, and admission-test records. Academic sessions and session programs are used by admission-test entry.
- FinanceAccounting uses registrations that reference students and session programs. Historical installment challans, packages, and any existing legacy payment data are retained; the legacy Fee Payments workflow has been removed.
- Student directory and registration routes, controllers, and views belong to Admissions. Student Ledger, challan, expense, and expense-voucher routes, controllers, and views belong to FinanceAccounting; the modules share registration models through Eloquent relationships.
- FinanceAccounting manages Banks independently of its student fee workflows; challan payments can record the bank and deposit slip, but there is no reconciliation.
- FacultyHR owns employees.
- Teaching owns classes, the timetable, student attendance, materials, and coursework marks.
- Examinations owns grade schemes, exams, roll number slips, final results, and transcripts.
- FinanceAccounting also owns an independent student receivables journal and ledger challans. Historical fee-package transactions are not imported automatically. A shared general ledger, payroll accounting, and bank reconciliation remain separate future work.
