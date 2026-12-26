# Academics

Academics provides Sessions, Programs, Affiliated Programs, Courses, and Study Plans.

In the sidebar, open **Academics → Sessions** to manage sessions at /sessions. Sessions appears before Programs, followed by Affiliated Programs. The existing menu IDs, URLs, and role grants are retained.

Affiliated Programs assigns catalog programs and universities to academic sessions with allowed seats, remarks, status, and an optional affiliation or renewal letter (JPG, PNG, WebP, or PDF, up to 10 MB). The same program can be offered by several universities in one session. Letters are stored on the private media disk and served through the authorized `session-programs.letter` route. A replaced letter is kept under Previous Letters.

Each affiliated program has an Affiliation History of applications, approvals, and renewals, with reference number, validity, renewal date, approved seats, fee paid, conditions, and letters. The most recent approval sets the state shown in the directory, which can be filtered by Renewal Due, Expired, or No Approval Recorded. Without a renewal date, renewal is due 60 days before the end date. Approved seats and fee paid are for reference: Allowed Seats controls registration, and nothing is posted to the accounts. Allowed Seats cannot be reduced below the seats already filled.

Sessions have an optional intake type (Fall, Spring, Summer, or Annual). Fee Templates are managed in Data Library and list the total of their linked fee heads.

Courses provides a soft-deletable catalog with prerequisites and automatically calculated theory and lab credit totals. A Study Plan uses the existing affiliated session-program record; each course can be mapped once, ordered within a semester, categorized, marked mandatory or optional, and supplied with an outline. Program duration determines the semester count (years are converted to two semesters); if no usable duration is configured, eight semesters are shown. Existing mapped semesters remain visible if the program duration is later reduced. Outlines accept PDF, JPEG, PNG, or WebP files up to 10 MB and are stored on the private local disk, served through authorized study-plan routes, and removed when replaced or unassigned.

Clone Study Plan copies the courses of another plan, with their semester, order, category, remarks, and optionally separate copies of their outlines. Courses already in the plan are kept, and inactive or deleted courses are left out. Lock Study Plan blocks every change to a plan's courses until it is unlocked; outlines can still be uploaded or removed. Plans are not locked automatically: the page shows a reminder once students are registered. Cloning, locking, and unlocking need Study Plans access and are recorded in the audit log.

Semester Enrollment (`/student-semesters`) records which semester each registered student is in. Open a program, select students, and apply an action:

- Start Semester records a student's first semester. Use it once per student; for a student who is already studying, choose the semester they are in now.
- Promote to Next Semester closes the current semester and starts the next one with the same section. A student in the final semester is marked as having completed it. Results are not checked, because they are not recorded yet. Unpaid fees are checked through Finance's `FeeClearance` contract, which reports or refuses the students depending on the policy.
- Repeat Semester keeps the current attempt in the history and starts the same semester again.
- Assign Section and Register Courses change the current semester only.

Starting a semester registers the mandatory study plan courses of that semester. Optional courses, and courses outside the plan, are registered separately, and a course can be dropped. Credits and category are copied to the course registration, so later study plan changes do not alter a student's record. Undo Last Change on a student's page reverses the last start, promotion, repeat, or completion. A semester that Finance has billed cannot be undone until the bill is reversed. A semester with attendance, submissions, or marks cannot be undone, a course with exam marks cannot be dropped, and a section with a class cannot be deleted.

Sections belong to an affiliated program and can have a capacity. A section that appears in semester records cannot be deleted. Only active registrations can be changed. Once a semester is started, the registration cannot be moved to another student or program. Every change is recorded in the audit log. Grant the Semester Enrollment menu to the appropriate roles; its migration grants it to Super Admin and Administrator.

A trashed session cannot be permanently deleted while registrations (including deleted ones) or other records such as admission inquiries refer to it.

Other modules read program and session facts through `Contracts\ProgramCatalog`, and current semesters through `Contracts\StudentProgress`, both bound in the service provider. The student portal reads the current semester through the shared `App\Contracts\CurrentSemesters`. Academics reads registrations through Finance's `RegistrationRoster` contract and student names through Admissions' `StudentDirectory` contract. Academics checks registrations through Finance's `RegistrationFinance` contract.

The module uses existing role menu authorization. Run `MenuSeeder` and `RoleMenuSeeder` to install the menu entries and baseline grants; assign Courses and Study Plans to other roles as needed.
