# Examinations

Examinations holds grade schemes, university exams, date sheets, roll number slips, marks, results, and transcripts.

## Grade schemes

**Examinations → Grade Schemes** holds each university's grades, an optional minimum percentage in the final exam, the number of failed courses allowed for supply, and which attempt counts when a course is repeated. New schemes start with common grades that must be checked against the university's rules. A scheme cannot change after results are published with it. Copy it instead.

## Exams

1. **Add an exam** for one semester of a program. Every course of the semester gets a paper. A supply exam gets papers only for courses that students have failed.
2. **Edit Exam** sets the date, time, venue, and marks of each paper.
3. **Roll Number Slips** are printed by the office and downloaded by students after they are released. Slips are held while `FeeClearance` blocks a student.
4. **Marks** are entered per paper or imported from one CSV sheet for the whole exam. An import saves every row or none. Blank sessional marks can be filled from released coursework in Teaching.
5. **Publish Results** works out grades, shows results to students, and locks the marks. Withdrawing results needs a reason and is recorded in the activity log.

Publishing has its own menu permission, **Publish Results**. It is not shown in the sidebar. A role with **Exams** but not **Publish Results** can enter marks and cannot publish them.

## Who sits an exam

A regular exam takes each student's latest attempt at a course, if that semester began by the first exam day and has no marks in another exam. A supply exam takes attempts whose latest published result is a fail. Students with frozen, dropped, or pending registrations are left out.

## Results and transcripts

- Percentage is sessional plus final marks, out of the paper's total. An absent student, or one below the final exam minimum, gets the lowest grade.
- GPA is weighted by credit hours. The latest published result of an attempt counts, so a supply result replaces the failed one.
- A repeated course counts once in the CGPA, by the scheme's repeat rule.
- A semester is Pass, Supply, Fail, or Results Awaited. It is Fail when more courses are failed than the scheme allows for supply.

Transcripts are built from published results each time they are opened. Students see their own under **My Results**, which the portal gets through `App\Contracts\StudentResults`.

Marks refer to the Academics course registration. Academics checks `Contracts\ExamRecords` before it drops a course or undoes a semester.
