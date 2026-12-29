# Payroll

Employee salaries, monthly payroll, payslips, and the record of salary payments.

- **Employee Salaries** holds the basic salary, allowances, and deductions of each employee from a date. A raise is a new entry, so earlier months can still be explained. Tax is entered as an amount. There are no built-in tax slabs.
- **Payroll** makes one draft per month, with a payslip for every employee who is not inactive and has a salary. Someone who joined during the month is not paid for the days before. Approved unpaid leave from FacultyHR is added to the unpaid days when a payslip is made; leave approved later is pointed out on the payroll page. Unpaid days reduce the basic salary and allowances by calendar days. Days marked present in FacultyHR are shown as a hint only.
- Approval locks the payslips and posts the salaries through Finance. It has its own hidden menu, **Approve and Pay Payroll** (`payroll.approval.*`), so one role can prepare payroll and another can approve and pay it.
- Payments record what was already paid. They do not send money. A payment covers the selected payslips, or deductions paid over, such as tax. A mistake is reversed with a reason. An approved payroll can return to draft when none of its payments stand.
- **My Payslips** (My Apps → Payslips, `payroll.my.*`) shows the signed-in employee's own approved payslips. The Teacher role has it.

Do not also record salaries as an expense under Finance → Expense Management, or they will be counted twice.

Payroll uses `EmployeeDirectory` from FacultyHR, and `PayrollLedger` and `BankTransactions` from Finance. It keeps employees and postings as plain IDs.
