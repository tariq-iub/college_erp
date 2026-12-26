# Reports

The Reports page and its reports. Every report has filters and a CSV download, and nothing here changes data.

- **Academic:** enrollment and strength, university registration return, attendance shortage, and exam results.
- **Financial:** fee defaulters, fee collection, income and expenditure, and trial balance.

The Reports menu opens the list only. The reports need the hidden **Academic Reports** (`academic-reports.*`) or **Financial Reports** (`financial-reports.*`) menu, because the existing `reports.*` permission belongs to roles that should not gain student or financial details without a decision.

Reports read other modules only through their contracts. To add one, return a `Report` from `AcademicReports` or `FinancialReports`, and list it in `ReportController::REPORTS`.
