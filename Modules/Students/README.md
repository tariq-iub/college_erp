# Students

The Students menu opens the paginated directory at /students. Create Student opens the registration wizard at /students/create. The directory also provides View, Edit, Delete, and admission-test marks actions. Students use soft deletion.

The wizard records personal information, qualifications, present and permanent addresses, emergency contacts, and optional uploaded documents. It calculates qualification percentages from marks. The current session tracks which user may submit the wizard steps for a student. Finalizing sets the student status to active. Editing an existing student places that student in the current user's registration session.

## Admission Test Marks

The directory links to GET /students/test-marks/{student}. The page selects an academic session and session program and accepts a title, roll number, date, obtained and total marks, status, remarks, and an optional PDF or image result card. PUT to the same path saves a record keyed by student, academic session, and session program. GET /students/test-marks/session-programs supplies the session-dependent options.

StudentAdmissionTest calculates percentage when saved. A pending result with marks above zero is changed to passed at 50 percent or higher and failed below 50 percent. Other explicitly supplied statuses are retained. Uploaded result cards use the shared media trait and public media disk.

The admission-test migration exists in Modules/Students/database/migrations, but StudentServiceProvider currently does not call loadMigrationsFrom for that directory. It must be registered or run explicitly by path before using the admission-test table. The session-program lookup currently selects program IDs, although the admission-test record names the value session_program_id. Session and program IDs are validated as integers without existence or relationship checks.

StudentSeeder installs the Students menu. MisCitiesSeeder populates optional city selections. FinanceAccounting owns the separate program enrollment and fee workflows.
