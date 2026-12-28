# Role Dashboards

The named dashboard route uses /dashboard. The root URL remains available. Both share the invokable controller with /student/dashboard, which always uses the personal workspace. The student record routes still require a linked profile. The two former dashboard templates have been replaced by the dashboards directory.

DashboardResolver checks active roles in priority order. DashboardService filters links by registered route and access, and supplies a minimal fallback. Each module binds its own DashboardSource implementation in its provider. Return plain panel data and batch related lookups. Keep student data scoped to the authenticated account and teaching loads scoped to the linked employee.

Collections use the deposited date or payment date for paid challans. The receivable series uses cumulative posted student debits less credits at each month end. Unpaid challans can cover only part of that balance. The current month ends today. Mail configuration indicates configured transport, not delivery verification.

Run the normal DatabaseSeeder before DemoSeeder on a new installation. They are independent entry points and both call DemoRolesSeeder. DemoStudentsSeeder creates directory examples without logins before DemoRolesSeeder adds linked profiles. Demo logins are restricted to local and testing environments.

## File Map

- [app/Http/Controllers/DashboardController.php](../app/Http/Controllers/DashboardController.php)
- [routes/web.php](../routes/web.php)
- [app/Http/Controllers/StudentPortal/PortalController.php](../app/Http/Controllers/StudentPortal/PortalController.php)
- [app/Http/Middleware/EnsureActiveUser.php](../app/Http/Middleware/EnsureActiveUser.php)
- [app/Http/Middleware/EnsureStudentPortal.php](../app/Http/Middleware/EnsureStudentPortal.php)
- [app/Contracts/DashboardSource.php](../app/Contracts/DashboardSource.php)
- [database/seeders/DemoSeeder.php](../database/seeders/DemoSeeder.php)
- [tests/Feature/RoleDashboardTest.php](../tests/Feature/RoleDashboardTest.php)
- [public/assets/js/dashboard-trend.js](../public/assets/js/dashboard-trend.js)
- [Modules/IdentityAccess/app/Services/MenuService.php](../Modules/IdentityAccess/app/Services/MenuService.php)
- [app/Services/Dashboards/AccountsOfficerDashboardService.php](../app/Services/Dashboards/AccountsOfficerDashboardService.php)
- [app/Services/Dashboards/AdminDashboardService.php](../app/Services/Dashboards/AdminDashboardService.php)
- [app/Services/Dashboards/AdmissionManagerDashboardService.php](../app/Services/Dashboards/AdmissionManagerDashboardService.php)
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
- [resources/views/dashboards/partials/intake.blade.php](../resources/views/dashboards/partials/intake.blade.php)
- [resources/views/dashboards/partials/letters.blade.php](../resources/views/dashboards/partials/letters.blade.php)
- [resources/views/dashboards/partials/metrics.blade.php](../resources/views/dashboards/partials/metrics.blade.php)
- [resources/views/dashboards/partials/table.blade.php](../resources/views/dashboards/partials/table.blade.php)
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
