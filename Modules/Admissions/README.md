# Admissions

Admissions provides the Students directory at `/students`, with registration at `/students/create`, student details, editing, soft deletion, restoration, and admission-test marks. Existing student route names and permissions are retained. The Students submenu appears under Admissions; `MenuSeeder` preserves the existing Students menu ID and grants.

Student personal information, qualifications, addresses, emergency contacts, and uploaded files remain in their existing tables and storage. The module loads its admission-test migration. The migration moving Students into Admissions updates existing student media and activity-log model references without moving files.

Admission-test marks support multiple results per student and session/program, with individual editing and soft deletion. Each result retains its marks, calculated percentage, status, remarks, and optional result-card uploads. Program and session names come from the Academics `ProgramCatalog` contract; the `session_program_id` column holds the catalog program ID. The workspace displays the student's latest registration context where available.

Student Registration records a student, offered program, registration date, college roll number, optional university registration and roll numbers, status, and remarks. It uses the existing program enrollment records without requiring a fee package. Finance assigns packages separately. After a ledger charge, challan, or fee package exists, the student and program cannot be changed (Admissions asks Finance through its `RegistrationFinance` contract), and registrations with payments cannot be deleted. A program accepts registrations until its allowed seats are filled; every registration that is not dropped or deleted holds a seat. The limit applies when registering, changing program, reactivating a dropped registration, and restoring a deleted one. Existing registrations in an overfilled program can still be edited. Grant the Student Registration menu to the appropriate roles.

Admission Applications (`/admission-applications`) follows an applicant through Applied, Offered, Fee Pending, and Confirmed, or to Rejected or Withdrawn:

- An application starts from an Admission Inquiry, which creates a draft student from the inquiry or reuses the student with the same CNIC, or from an existing student. The program must be active in an active session.
- An offer needs a completed student profile and has an expiry date, which can be extended. An offer does not hold a seat.
- Accepting the offer takes a seat and opens a registration with the status Pending. Finance bills it from Student Ledgers like any other registration. A college roll number is optional until the admission is confirmed.
- The admission is confirmed, and the registration becomes Active, when Finance marks the first challan of the registration as paid. Staff can also confirm without payment by giving a reason, for example for a full scholarship.
- Withdrawing a Fee Pending application drops the registration, releases the seat, and cancels unpaid challans. Charges already posted stay on the ledger for Finance to clear.

A pending registration cannot be deleted, or have its student, program, or status changed, from Student Registration. Registering a student directly there is unchanged: the registration is active at once. Every step is recorded in the audit log. Grant the Admission Applications menu to the appropriate roles; its migration grants it to Super Admin and Administrator.

Admissions opens, activates, and releases pending registrations through Finance's `ProvisionalRegistrations` contract, and listens for its `RegistrationFeePaid` event, which runs inside the payment transaction.

Admissions publishes student names to other modules through `Contracts\StudentDirectory`. A registration's student and program cannot be changed after Academics has started a semester for it.

The student directory's records menu opens Student Documents and Admission Tests. Student Documents lists active Data Library document types and any previously uploaded inactive or deleted types. Users with Students access can upload or replace a JPG, PNG, WebP, or PDF file up to 5 MB for each type. Files are stored on the private local disk and served through authorized student routes; student photos continue to use the existing media system. Marksheets and result cards are stored on the private media disk and served through the authorized `students.academics.document` and `students.test-marks.result-card` routes.
