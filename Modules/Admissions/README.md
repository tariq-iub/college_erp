# Admissions

Admissions provides the Students directory at `/students`, with registration at `/students/create`, student details, editing, soft deletion, restoration, and admission-test marks. Existing student route names and permissions are retained. The Students submenu appears under Admissions; `MenuSeeder` preserves the existing Students menu ID and grants.

Student personal information, qualifications, addresses, emergency contacts, and uploaded files remain in their existing tables and storage. The module loads its admission-test migration. The migration moving Students into Admissions updates existing student media and activity-log model references without moving files.

Admission-test marks support multiple results per student and session/program, with individual editing and soft deletion. Each result retains its marks, calculated percentage, status, remarks, and optional result-card uploads. The workspace displays the student's latest registration context where available.

Student Registration records a student, offered program, registration date, college roll number, optional university registration and roll numbers, status, and remarks. It uses the existing program enrollment records without requiring a fee package. Finance assigns packages separately. After a package exists, the student and program cannot be changed; registrations with payments cannot be deleted. Grant the Student Registration menu to the appropriate roles.

The student directory's records menu opens Student Documents and Admission Tests. Student Documents lists active Data Library document types and any previously uploaded inactive or deleted types. Users with Students access can upload or replace a JPG, PNG, WebP, or PDF file up to 5 MB for each type. Files are stored on the private local disk and served through authorized student routes; student photos continue to use the existing media system.
