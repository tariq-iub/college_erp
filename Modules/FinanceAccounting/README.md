# Student Finance

FinanceAccounting is enabled. Its service provider registers module migrations, views, and web routes. The implemented workflow covers banks, student ledgers, challans, expenses, and expense payment vouchers.

## Banks

Finance → Banks manages bank and branch details, account title and number, collection-account designation, and active status. The directory supports search, pagination, soft deletion, restoration, and an authenticated live status switch. Account numbers remain unique across active and soft-deleted records. Banks routes use auth, active-user, and menu-access middleware; grant the Banks menu to the appropriate roles in Administration. Bank records are not yet linked to payments or reconciliation.

## Student Ledgers

Finance → Student Ledgers provides a separate whole-unit double-entry journal for registrations. A receivable account is created on registration and lazily for existing registrations. Charges debit receivables and credit fee revenue; discounts debit the concession expense account and credit receivables. Ledger challans may cover part of the pending balance, and payment posts a balanced cash/receivable entry exactly once. Unpaid ledger challans can be cancelled and use the existing voucher preview and PDF routes. Payment and cancellation for these challans are restricted to the ledger workflow.

## Expense Management

Finance → Vendors manages suppliers and creates a dedicated liability account for each vendor. Finance → Expense Management records a bill by debiting its Data Library expense-head account and crediting the vendor payable account. Payment vouchers support whole-unit partial or full payments and debit the vendor payable while crediting the system `BANK-CASH` asset account. The selected bank is recorded for non-cash payment details; separate per-bank ledger accounts are not yet maintained. Voucher or unpaid-bill cancellation posts a reversing adjustment rather than modifying the original journal. Each detail page lists its posted entries and vouchers, including reversals. Vouchers can be printed or downloaded as A4 PDFs.

Run the Finance migration and `MenuSeeder` and `RoleMenuSeeder` for existing installations. The Finance Officer, Administrator, and Super Admin seed roles receive the new menus; grant other roles explicitly. Existing posted student-ledger entries are retained, and the migration widens the journal entry type while preserving its immutability triggers. Expense and voucher numbers reset yearly and are limited to 9,999 per year. Expenses and payment vouchers are not automatically imported from legacy student-finance records.

Add Fee Charge offers a manual entry or the registered program's fee template. Template heads are posted as separate balanced charges in one transaction after the server checks that the reviewed template has not changed. Every head must have a name and a positive whole amount within the ledger limit; templates containing zero or fractional amounts cannot be posted until corrected. If any of the template's fee heads are already charged on the ledger, the form states how many charges exist and requires a confirmation before posting them again, for example for a later semester. The server compares the confirmed number with the ledger under the registration lock, so a repeated or stale submission is rejected.

New ledger challans use a transactionally locked yearly number sequence in `YYYY0001` format, limited to 9,999 numbers per year. Existing challan numbers are retained, including in voucher previews and PDFs. The ledger migration must be applied before issuing new challans because it creates the sequence table.

Posted entries and lines cannot be changed or deleted through the models; SQLite, MySQL, and PostgreSQL also have database triggers enforcing immutability. Corrections use `StudentLedgerService::postAdjustment`. Historical fee packages, installment challans, and legacy payments are not automatically imported into Student Ledger balances. Multiple unpaid ledger challans can be issued against the same balance, but a payment is rejected if the balance has since fallen below its amount. Assign Student Ledgers menu access to the appropriate roles after migration.

## Workflow

1. Register the student under Admissions → Student Registration. A student registration does not require a fee package. Registration and university roll numbers are optional; the college roll number and registration date are required.
2. Open Finance → Student Ledgers to post fees and discounts, generate a full or partial challan, and record payment.

The original program-enrollment migration now defines nullable university registration and roll numbers and a required `college_roll_number`. Laravel does not rerun edited migrations on existing databases; existing installations need a separately planned schema change and a college roll number for every existing registration before using this version.
Existing installment challans and schedules are retained. The standalone Fee Payments collection and receipt workflow has been removed; new student-ledger challans are generated and paid from Student Ledgers. Legacy installment challans cannot be collected through the removed workflow.

Challan preview at `/challans/{id}/print` provides three landscape A4 copies and a PDF download. The optional late-fine schedule does not change the stored fine or total; a fine is stored when a late payment is recorded. The voucher uses the current institution and the first active collection bank; missing configuration is indicated in the preview. The semester is shown when the challan has one. Residential status is not stored on the enrollment, so it displays a dash.

The print preview and DomPDF output share the `challans.partials.voucher-copies` layout and matching DejaVu Sans fonts. The logo is embedded as a data URI with aspect-ratio-preserving dimensions, and paid or cancelled vouchers show a status stamp on each copy. The compact layout is used for longer names or larger fee breakdowns.

Finance → Challan Directory filters challans by number, student, CNIC, roll number, status, program, session, and due-date range. Its Show Deleted toggle and pagination retain the active filters.

Enrollment statuses are active, completed, dropped, and frozen. Package and challan records track unpaid, partial, and paid states, and installments also use pending and challan-generated states.

## Semester billing

1. Finance → Semester Fees holds the amount of each fee head for every semester of an affiliated program. A plan can be copied from the program's fee template or from another program. The same page holds the late fines. With no late fines saved, none are charged and the voucher keeps its informational schedule.
2. Finance → Semester Billing charges the fees to active students in a semester and generates their challans. Each student is billed in a separate transaction, so a problem with one student does not undo the others. A student semester has at most one bill that is not reversed, and a changed fee plan is refused until it is reviewed. A challan never includes an amount that is already on another unpaid challan.
3. Record Payment on a student's ledger stores the deposit date, bank, and slip number. The late fine is posted as a charge to Late Fine Income and collected in the same payment, unless it is waived with a reason.
4. A bill can be reversed while its challan is unpaid and the balance still covers it. The charges are credited back and the challan is cancelled.

Ledger entries and challans have an optional `semester_number`. Older entries have none and are listed as Not Linked to a Semester, because posted entries cannot be changed. Balances by semester settle the oldest semester first.

Finance → Fee Clearance holds the policy for unpaid fees, Warn Only by default or Block, and dated overrides for single students. `Contracts\FeeClearance` is the only check other modules should use; promotion in Academics uses it. Unpaid fees are the ledger balance less unpaid challans that are not yet due.

Challan numbers have four digits after the year and continue with five, up to 99,999 per year.

## Routes and current boundaries

All Finance routes use web, auth, active-user, and menu-access middleware. Staff need the Challan Directory menu to list, view, print, download, or delete challans, including the voucher links on Student Ledgers. Students use their own portal routes instead.

Admissions opens a registration with the status `pending` through `Contracts\ProvisionalRegistrations` so that an admission fee can be billed before the student is enrolled. It holds a seat and has a ledger, and may have no college roll number. Marking any student challan as paid dispatches `Contracts\RegistrationFeePaid` inside the payment transaction; Admissions uses it to confirm the admission.

Academics reads the registrations of a program through `Contracts\RegistrationRoster`.

Payroll posts salaries through `Contracts\PayrollLedger`, and BankReconciliation reads and adjusts bank transactions through `Contracts\BankTransactions`. Both write to `ledger_postings`, which keeps the source and the reversal of each entry. A payment matched to a bank statement cannot be cancelled or reversed. ReportsAnalytics reads ledger totals through `Contracts\FinanceFigures`. Finance → Finance Overview shows this month's income and expenses and what needs attention.

Scholarships and Library post through `Contracts\StudentCharges`. A scholarship belongs to one semester bill, is never more than the bill, and is refused while an unpaid challan asks for the same money. A bill with a scholarship cannot be reversed until the scholarship is. Library fines go to the Library and Other Fines account.

Other modules read Finance facts through `Contracts\RegistrationFinance`, bound in the service provider: whether a registration has any charge, challan, or fee package, whether session programs have registrations, and how many seats those registrations fill. `MenuSeeder` no longer creates fee-package or Fee Payments menus; cleanup migrations remove their grants and hide the retired entries for existing installations.

Existing installations retain historical `fee_payments` data; fresh installations no longer create that table. A read-only guard checks legacy records when present to prevent deletion of paid challans and registrations. No legacy payments are migrated or removed automatically.

Module migrations create program_enrollments, student_fee_packages, student_fee_package_items, fee_installments, fee_challans, and fee_challan_items. Several records use soft deletion. Registration number and enrollment/session-program combinations have database uniqueness constraints that remain in effect for soft-deleted records.
