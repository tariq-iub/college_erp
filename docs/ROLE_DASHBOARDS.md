# Role Dashboards

The named dashboard route uses /dashboard. The root URL remains available. Both share the invokable controller with /student/dashboard, which always uses the personal workspace. The student record routes still require a linked profile. The two former dashboard templates have been replaced by the dashboards directory.

DashboardResolver checks active roles in priority order. DashboardService filters links by registered route and access, and supplies a minimal fallback. DashboardAnalyticsService arranges module totals into charts, attendance months, the calendar, and the noticeboard; it holds no module queries. Each module binds its own DashboardSource implementation in its provider. Return plain panel data and batch related lookups. Keep student data scoped to the authenticated account and teaching loads scoped to the linked employee.

Collections use the deposited date or payment date for paid challans. The receivable series uses cumulative posted student debits less credits at each month end. Unpaid challans can cover only part of that balance. The current month ends today. Mail configuration indicates configured transport, not delivery verification.

Run the normal DatabaseSeeder before DemoSeeder on a new installation. They are independent entry points and both call DemoRolesSeeder. DemoStudentsSeeder creates directory examples without logins before DemoRolesSeeder adds linked profiles. Demo logins are restricted to local and testing environments.

## Widgets

Shared widgets are Blade components in `resources/views/components/dashboard`: `kpi-card`, `money`, `chart-card`, `ring`, `attendance-heatmap`, `calendar-widget`, `noticeboard-widget`, `month-nav`, and `empty`. Show every amount with `<x-dashboard.money :amount="$value" />`. Charts use the bundled Chart.js in `public/assets/plugins/chartjs` through `dashboard.js`, with colors from the `--erp-chart-*` tokens.

The `staff`, `students`, and `calendar` query parameters (`YYYY-MM`) choose the month of a widget. The script loads the same page and replaces only that widget, and the links also work without it. Invalid months fall back to the current one.

Revenue uses posted income and expense accounts. Attendance counts late as attended and leaves approved leave out of the rate. Holidays are not recorded, so a staff working day is any day on which someone was marked present, and an employee without a record or approved leave on it is absent. The local city is the last city named in the institution address. A student's home city is the permanent address, then the present one, then the domicile.

## File Map

- [app/Http/Controllers/DashboardController.php](../app/Http/Controllers/DashboardController.php)
- [routes/web.php](../routes/web.php)
- [app/Http/Controllers/StudentPortal/PortalController.php](../app/Http/Controllers/StudentPortal/PortalController.php)
- [app/Http/Middleware/EnsureActiveUser.php](../app/Http/Middleware/EnsureActiveUser.php)
- [app/Http/Middleware/EnsureStudentPortal.php](../app/Http/Middleware/EnsureStudentPortal.php)
- [app/Contracts/DashboardSource.php](../app/Contracts/DashboardSource.php)
- [database/seeders/DemoSeeder.php](../database/seeders/DemoSeeder.php)
- [tests/Feature/RoleDashboardTest.php](../tests/Feature/RoleDashboardTest.php)
- [public/assets/js/dashboard.js](../public/assets/js/dashboard.js)
- [public/assets/css/erp-theme-dashboard.css](../public/assets/css/erp-theme-dashboard.css)
- [Modules/IdentityAccess/app/Services/MenuService.php](../Modules/IdentityAccess/app/Services/MenuService.php)
- [app/Services/Dashboards/AccountsOfficerDashboardService.php](../app/Services/Dashboards/AccountsOfficerDashboardService.php)
- [app/Services/Dashboards/AdminDashboardService.php](../app/Services/Dashboards/AdminDashboardService.php)
- [app/Services/Dashboards/AdmissionManagerDashboardService.php](../app/Services/Dashboards/AdmissionManagerDashboardService.php)
- [app/Services/Dashboards/DashboardAnalyticsService.php](../app/Services/Dashboards/DashboardAnalyticsService.php)
- [app/Services/Dashboards/DashboardResolver.php](../app/Services/Dashboards/DashboardResolver.php)
- [app/Services/Dashboards/DashboardService.php](../app/Services/Dashboards/DashboardService.php)
- [app/Services/Dashboards/EmployeeDashboardService.php](../app/Services/Dashboards/EmployeeDashboardService.php)
- [app/Services/Dashboards/StudentDashboardService.php](../app/Services/Dashboards/StudentDashboardService.php)
- [app/Services/Dashboards/SuperAdminDashboardService.php](../app/Services/Dashboards/SuperAdminDashboardService.php)
- [app/Services/Dashboards/TeacherDashboardService.php](../app/Services/Dashboards/TeacherDashboardService.php)
- [resources/views/dashboards/accounts-officer.blade.php](../resources/views/dashboards/accounts-officer.blade.php)
- [resources/views/dashboards/administrator.blade.php](../resources/views/dashboards/administrator.blade.php)
- [resources/views/dashboards/admission-manager.blade.php](../resources/views/dashboards/admission-manager.blade.php)
- [resources/views/dashboards/default.blade.php](../resources/views/dashboards/default.blade.php)
- [resources/views/dashboards/employee.blade.php](../resources/views/dashboards/employee.blade.php)
- [resources/views/dashboards/partials/demographics.blade.php](../resources/views/dashboards/partials/demographics.blade.php)
- [resources/views/dashboards/partials/growth.blade.php](../resources/views/dashboards/partials/growth.blade.php)
- [resources/views/dashboards/partials/intake.blade.php](../resources/views/dashboards/partials/intake.blade.php)
- [resources/views/dashboards/partials/letters.blade.php](../resources/views/dashboards/partials/letters.blade.php)
- [resources/views/dashboards/partials/office-kpis.blade.php](../resources/views/dashboards/partials/office-kpis.blade.php)
- [resources/views/dashboards/partials/overview.blade.php](../resources/views/dashboards/partials/overview.blade.php)
- [resources/views/dashboards/partials/revenue.blade.php](../resources/views/dashboards/partials/revenue.blade.php)
- [resources/views/dashboards/partials/table.blade.php](../resources/views/dashboards/partials/table.blade.php)
- [resources/views/components/dashboard/attendance-heatmap.blade.php](../resources/views/components/dashboard/attendance-heatmap.blade.php)
- [resources/views/components/dashboard/calendar-widget.blade.php](../resources/views/components/dashboard/calendar-widget.blade.php)
- [resources/views/components/dashboard/chart-card.blade.php](../resources/views/components/dashboard/chart-card.blade.php)
- [resources/views/components/dashboard/empty.blade.php](../resources/views/components/dashboard/empty.blade.php)
- [resources/views/components/dashboard/kpi-card.blade.php](../resources/views/components/dashboard/kpi-card.blade.php)
- [resources/views/components/dashboard/money.blade.php](../resources/views/components/dashboard/money.blade.php)
- [resources/views/components/dashboard/month-nav.blade.php](../resources/views/components/dashboard/month-nav.blade.php)
- [resources/views/components/dashboard/noticeboard-widget.blade.php](../resources/views/components/dashboard/noticeboard-widget.blade.php)
- [resources/views/components/dashboard/attendance-bar.blade.php](../resources/views/components/dashboard/attendance-bar.blade.php)
- [resources/views/dashboards/student.blade.php](../resources/views/dashboards/student.blade.php)
- [resources/views/dashboards/super-admin.blade.php](../resources/views/dashboards/super-admin.blade.php)
- [resources/views/dashboards/teacher.blade.php](../resources/views/dashboards/teacher.blade.php)
- [resources/views/dashboards/workspace.blade.php](../resources/views/dashboards/workspace.blade.php)
- [Modules/Academics/app/Services/DashboardData.php](../Modules/Academics/app/Services/DashboardData.php)
- [Modules/Admissions/app/Services/DashboardData.php](../Modules/Admissions/app/Services/DashboardData.php)
- [Modules/Correspondence/app/Services/DashboardData.php](../Modules/Correspondence/app/Services/DashboardData.php)
- [Modules/DataLibrary/app/Services/DashboardData.php](../Modules/DataLibrary/app/Services/DashboardData.php)
- [Modules/FacultyHR/app/Services/DashboardData.php](../Modules/FacultyHR/app/Services/DashboardData.php)
- [Modules/FinanceAccounting/app/Services/DashboardData.php](../Modules/FinanceAccounting/app/Services/DashboardData.php)
- [Modules/IdentityAccess/app/Services/DashboardData.php](../Modules/IdentityAccess/app/Services/DashboardData.php)
- [Modules/Examinations/app/Services/DashboardData.php](../Modules/Examinations/app/Services/DashboardData.php)
- [Modules/Payroll/app/Services/DashboardData.php](../Modules/Payroll/app/Services/DashboardData.php)
- [Modules/Settings/app/Services/DashboardData.php](../Modules/Settings/app/Services/DashboardData.php)
- [Modules/Teaching/app/Services/DashboardData.php](../Modules/Teaching/app/Services/DashboardData.php)
- [Modules/Academics/app/Providers/AcademicsServiceProvider.php](../Modules/Academics/app/Providers/AcademicsServiceProvider.php)
- [Modules/Admissions/app/Providers/StudentServiceProvider.php](../Modules/Admissions/app/Providers/StudentServiceProvider.php)
- [Modules/Correspondence/app/Providers/CorrespondenceServiceProvider.php](../Modules/Correspondence/app/Providers/CorrespondenceServiceProvider.php)
- [Modules/DataLibrary/app/Providers/DataLibraryServiceProvider.php](../Modules/DataLibrary/app/Providers/DataLibraryServiceProvider.php)
- [Modules/FacultyHR/app/Providers/FacultyHRServiceProvider.php](../Modules/FacultyHR/app/Providers/FacultyHRServiceProvider.php)
- [Modules/FinanceAccounting/app/Providers/FinanceAccountingServiceProvider.php](../Modules/FinanceAccounting/app/Providers/FinanceAccountingServiceProvider.php)
- [Modules/IdentityAccess/app/Providers/IdentityAccessServiceProvider.php](../Modules/IdentityAccess/app/Providers/IdentityAccessServiceProvider.php)
- [Modules/Settings/app/Providers/SettingsServiceProvider.php](../Modules/Settings/app/Providers/SettingsServiceProvider.php)
- [Modules/Teaching/app/Providers/TeachingServiceProvider.php](../Modules/Teaching/app/Providers/TeachingServiceProvider.php)
