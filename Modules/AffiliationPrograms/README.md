# AffiliationPrograms

This module records university affiliations per institution, programs per affiliation, and numbered template versions. The semester curriculum editor records:

- Each numbered semester and its name.
- Course code, title, type, credit hours and course pass percentage.
- Named assessment components, each with maximum marks and an optional minimum pass mark.
- Grade bands with a minimum percentage, grade points and pass/fail flag. A band applies from its minimum up to the next higher minimum; one band must start at 0%.

A complete draft needs every semester numbered 1 through the version's term count, at least one course per semester, an assessment per course, and course credits totaling the template's credit hours before publication. Codes must be unique within a semester, assessment names within a course, and grade labels and thresholds within a version. The editor replaces the entire draft curriculum transactionally, so draft child IDs can change on every save. A trailing form marker rejects truncated submissions. The editor requires JavaScript.

Publishing locks the version and checks completeness. Published versions are read-only through module routes. Draft curriculum saves lock the same version row, preventing a save from racing a publish. Existing published versions created before this feature may have no curriculum; they remain unchanged and require a new draft version to define one. No data is backfilled. Published child IDs can be referenced by future modules, but future consumers must verify the version is published and add restricted foreign keys; no enrollment or marks tables exist yet. Raw SQL or query-builder writes bypass application guards.

Assessment maximum marks describe the raw marks that future marks entry must collect. This phase does not implement marks entry, weighted aggregation, rounding rules, attempts, attendance, electives, prerequisites, grade calculation, transcript rules, or result approval; those rules require university-specific decisions before results can be calculated safely. Grade point limits and course pass percentages are stored without prescribing those policies. This is a global directory; institution-scoped authorization is not implemented.

The two curriculum routes `affiliation-programs.curriculum.show` and `affiliation-programs.curriculum.update`, like the existing routes, use web/auth/active.user/menu.access and the existing `affiliation-programs.*` menu. No role assignment changes are needed. On an existing installation, inspect migration status and deploy the new additive curriculum migration only through the approved database deployment process. Its rollback drops curriculum tables and all their data, and future dependent foreign keys must be removed first. Do not roll back populated tables without a data plan.
