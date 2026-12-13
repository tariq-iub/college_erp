# Academics

Academics provides Sessions, Programs, Affiliated Programs, Courses, and Study Plans.

In the sidebar, open **Academics → Sessions** to manage sessions at /sessions. Sessions appears before Programs, followed by Affiliated Programs. The existing menu IDs, URLs, and role grants are retained.

Affiliated Programs assigns catalog programs and universities to academic sessions with allowed seats, remarks, status, and an optional affiliation or renewal letter image. Fee Templates are managed in Data Library and list the total of their linked fee heads.

Courses provides a soft-deletable catalog with prerequisites and automatically calculated theory and lab credit totals. A Study Plan uses the existing affiliated session-program record; each course can be mapped once, ordered within a semester, categorized, marked mandatory or optional, and supplied with an outline. Program duration determines the semester count (years are converted to two semesters); if no usable duration is configured, eight semesters are shown. Existing mapped semesters remain visible if the program duration is later reduced. Outlines accept PDF, JPEG, PNG, or WebP files up to 10 MB and are stored on the private local disk, served through authorized study-plan routes, and removed when replaced or unassigned.

The module uses existing role menu authorization. Run `MenuSeeder` and `RoleMenuSeeder` to install the menu entries and baseline grants; assign Courses and Study Plans to other roles as needed.
