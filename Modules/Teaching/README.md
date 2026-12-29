# Teaching

Teaching allocates courses to teachers and holds the timetable, student attendance, course materials, and coursework marks.

## Office

- **Academics → Class Allocation** gives the courses of a semester to teachers, for one section or the whole semester, between two dates. The same course cannot be allocated twice to the same students for overlapping dates.
- A class has weekly periods. A period is refused when the teacher, the room, or a student of the class is already busy. Student clashes are found only once students are registered in both courses.
- Closing a class makes its attendance, materials, and marks read-only for teachers and students. It can be reopened.
- **Academics → Timetable** shows the periods of the classes running on a date, by program, semester, teacher, or room.

## Teachers

A teacher needs an employee record linked to their login, and the Teacher role. **My Classes** (My Apps → Classes) shows only the classes allocated to that employee. Users with the Class Allocation menu can open every class.

- **Attendance** is saved per lecture as present, absent, late, or leave. Late counts as attended, and leave is left out of the percentage.
- **Materials** are private files or links.
- **Assessments** are quizzes, assignments, midterms, or other sessional work. Each is held in class, submitted online, or taken as a timed multiple-choice quiz that is marked automatically. Students see an assessment after it is published, and their marks after they are released. Answers of an online quiz are shown with its marks, so they can only be released after the quiz closes.

## Students

**My Classes** in the student portal shows the student's own timetable, attendance, materials, assessments, and released marks. An online quiz can be taken once. The teacher can reset an attempt.

## Who is in a class

Class lists are read from Academics through `CourseRoster`: students in the class's semester and section who are registered in its course while the class runs. Past classes keep their students after promotion, and a student who repeats a semester joins the new class. Students with pending, dropped, or frozen registrations are not listed.

Attendance, submissions, and marks refer to the Academics course registration. Academics checks `Contracts\TeachingRecords` before it undoes a semester or deletes a section.

Uploads are stored under `teaching` on the private local disk. The size limit is 20 MB, or the server's PHP upload limit if that is lower.

Marks here are coursework only. Final exams, grades, and results belong to Examinations, which reads released coursework through `Contracts\CourseworkMarks`.
