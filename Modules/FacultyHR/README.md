# FacultyHR

FacultyHR is enabled. The module provides employee resource routes at /hr; existing `facultyhr.*` route names and menu permissions are retained. Designation management at /designations belongs to Data Library. Both route groups use web, auth, active-user, and menu-access middleware.

The FacultyHR service provider loads module views and migrations. Data Library designations store title, optional code, scale and description, active status, and soft-delete state. Employees store identity, contact, designation, employment details, salary, status, and soft-delete state. `MenuSeeder` places Employees under HRMIS (menu slug `faculty-hr`) and Designations under Master Data. Assign entries to appropriate roles in Administration; role access depends on configured menu grants.

The employee picture on the edit page is saved as soon as a file is chosen, through `POST /hr/{employee}/photo`, and removed through `DELETE` on the same address. Both return JSON and use the Employees permission. The employee form never changes the picture.

## Employee Attendance (In Progress)

The attendance migration adds an optional unique biometric ID and explicit login user ID to employees, plus biometric devices and one daily attendance row per employee. Set the employee's biometric ID to the device user ID and select the linked login account before using web check-in and check-out. Configure `APP_TIMEZONE` to match the devices and institution; calendar days and submitted timestamps use the application timezone. Same-day earliest and latest distinct punches are kept, and overnight shifts are not supported.

After migrating, run `php artisan db:seed --class=MenuSeeder` and grant the Employee Attendance menu to the appropriate roles. Attendance records and the device controls require the existing menu-access middleware; self-service punches use the authenticated user's linked active employee. USB imports accept lines starting with a user ID and `YYYY-MM-DD HH:MM:SS` separated by tabs, spaces, commas or semicolons. Unmapped IDs are counted, not assigned automatically. Verify the exact export format for your device before use.

The USB bridge accepts `POST /api/attendance/usb-sync` with a bearer token from `ATTENDANCE_USB_TOKEN` (at least 32 characters) and JSON `{"punches":[{"biometric_id":"123","timestamp":"2026-12-02 09:00:00","device_id":1}]}`. Configure a strong secret and HTTPS; the endpoint rejects requests when the token is missing, and device IDs must refer to active USB devices.

Network sync uses `msaied/zkteco` 0.2.x over TCP. Its Laravel auto-discovery is disabled because this project only uses the socket client and does not enable the package's optional push endpoints. Run `php artisan attendance:sync-zkteco` manually or add it to the Laravel scheduler. Hardware interoperability has not been verified against an actual device; test the specific device and firmware before relying on the import. Device configurations can be edited or deactivated from Manage Devices.

Other modules read teachers through `Contracts\TeacherDirectory`, bound in the service provider. An employee can open classes in the Teaching module when their linked login has the Teacher role.

While the campus geofence is active (Administration → Settings → Institution), web check-in and check-out need a fresh browser location inside the allowed radius. The server measures the distance through the Settings module's `Contracts\AttendanceGeofence` and stores the coordinates and distance with the punch. Biometric sync, USB imports, and the USB bridge are never location-checked. Coordinates come from the user's device, so the check stops casual misuse but cannot detect a deliberately faked GPS position.

## Employee Documents and Logins

The records menu on each `/hr` row opens Employee Documents, where users with Employees access upload, replace, preview, download, or delete one JPG, PNG, WebP, or PDF file up to 5 MB per document type. Files are stored on the private local disk and served only through authorized routes. The types belong to Data Library and are read through its `EmployeeDocumentTypes` contract.

Employees without a linked login also show Create Login. It uses the name and email on the employee record, assigns the Employee or Teacher role, and links the new account, through IdentityAccess's `LoginAccounts` contract.

## Leave

**Leave Requests** is where the office approves staff leave, adds it for an employee, and sets the leave types with their yearly days. **My Leave** (My Apps → Leaves) lets an employee with a linked login request leave and see what is left; the Teacher role has it by default. Nobody can decide their own leave.

Every calendar day counts, as in payroll, and a request stays within one calendar year. Whether leave is paid is fixed on approval. Payroll reads approved unpaid days through `Contracts\EmployeeDirectory`. Leave does not change attendance records.
