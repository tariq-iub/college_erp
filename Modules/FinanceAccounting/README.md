# Student Finance

FinanceAccounting is enabled. Its service provider registers module migrations, views, and web routes. The implemented workflow covers bank accounts, program enrollments, fee packages, installment schedules, challans, and payments.

## Banks

Finance → Banks manages bank and branch details, account title and number, collection-account designation, and active status. The directory supports search, pagination, soft deletion, restoration, and an authenticated live status switch. Account numbers remain unique across active and soft-deleted records. Banks routes use auth, active-user, and menu-access middleware; grant the Banks menu to the appropriate roles in Administration. Bank records are not yet linked to payments or reconciliation.

## Workflow

1. Register the student under Admissions → Student Registration. A student registration does not require a fee package. Registration and university roll numbers are optional; the college roll number and registration date are required.
2. Open Finance → Manage Fee Package at /enrollments and select a registered student without a package. The fee-template endpoint at /enrollments/session-program-fee/{sessionProgram} supplies the program's fee heads. Assign at least one fee item; discounts are capped at the item amount. Packages can be edited before installments, challans, or payments exist.

The original program-enrollment migration now defines nullable university registration and roll numbers and a required `college_roll_number`. Laravel does not rerun edited migrations on existing databases; existing installations need a separately planned schema change and a college roll number for every existing registration before using this version.
3. Open the enrollment and create its installment schedule. Each installment must be a positive whole amount, and the amounts must equal the package net amount exactly. The generator places the division remainder on the final installment. A package with a fractional or nonpositive net amount cannot be scheduled until its amount is corrected. Schedules cannot be replaced after an installment has a recorded payment.
4. Create a challan for pending or partially paid installments, with issue and due dates and an optional fine. A printable challan is available. Cancelling an unpaid challan restores eligible installments.
5. Record a payment against a challan. The controller updates the challan, allocates the amount across linked installments, recalculates the package paid amount, and provides a printable receipt. Deleting a payment attempts to reverse these balances.

Challan preview at `/challans/{id}/print` provides three landscape A4 copies and a PDF download. The optional late-fine schedule is informational and does not change the stored fine or total. The voucher uses the current institution and the first active collection bank; missing configuration is indicated in the preview. Challan items currently represent installments rather than individual fee-head allocations, and neither semester nor residential status is stored on the enrollment, so those fields cannot be inferred and display a dash.

Enrollment statuses are active, completed, dropped, and frozen. Package and challan records track unpaid, partial, and paid states, and installments also use pending and challan-generated states.

## Routes and current boundaries

The enrollment, installment, challan, and payment routes use web, auth, and active-user middleware. Their route group does not include the menu-access middleware. `MenuSeeder` creates Finance entries for enrollments, challans, and payments; installments are reached from an enrollment because the route requires a fee package. Menu grants control sidebar visibility but do not enforce direct access to these finance routes. Assign the new entries to the appropriate roles in Administration.

The implementation provides student fee records and balance updates. A general ledger, accounting postings, and bank reconciliation are not implemented by these controllers. The implementation does not establish concurrency safety for simultaneous fee operations. Challan creation filters selected installments by status but does not verify that every submitted installment belongs to the selected enrollment. Enrollment, challan, and payment directory searches use the student's first and last names. Payment allocation and reversal should be verified for fines and multiple payments before operational use.

Module migrations create program_enrollments, student_fee_packages, student_fee_package_items, fee_installments, fee_challans, fee_challan_items, and fee_payments. Several records use soft deletion. Registration number and enrollment/session-program combinations have database uniqueness constraints that remain in effect for soft-deleted records.
