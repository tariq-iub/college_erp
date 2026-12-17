# Student Self-Service Portal

An active Student role account is linked to one student by `students.user_id`. In the Student Directory, an authorized Admissions user can select **Create Login** from the student's records menu, enter an initial password, and use the student's existing email address. The password must be communicated to the student through an appropriate channel. The action never links an existing user account by matching email; a duplicate email must be resolved by an administrator first.

Students sign in with that email and password and land on **Student Dashboard**. The dashboard and study plan use the most recent active registration (or the most recent registration if none is active). Financial totals and challans include the student's non-deleted registrations. Current semester is shown as unavailable because the existing registration schema does not record it. Results are a placeholder until published-result data is implemented.

Student routes require an active account, active Student role, and linked, non-deleted student record. Student-role accounts are blocked from staff routes, even if other roles are assigned. Challan and course-outline endpoints verify ownership before using the existing voucher renderer or private file storage. Support tickets and replies are scoped to the linked student and account. A Super Admin can impersonate a student to review the portal and use **Return to Parent** to leave.

`MenuSeeder` defines the portal navigation; `StudentPortalSeeder` provisions the Student role's portal menu grants. Run migrations and those seeders when installing the portal on another environment. Students can manage their own profile through **My Account**.
