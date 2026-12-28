# CampusOne Fresh Schema Inventory

102 original paths → 125 table migrations. 72 paths retired, 95 new paths. Source IDs refer to the chronological inventory below. For fresh installations only. Never apply this replacement history as an incremental upgrade.

## Verification and Limits

- The configured database was untouched. Original and consolidated migrations were evaluated separately on disposable in-memory SQLite connections. The comparison covered 125 tables, 1,204 columns, 279 indexes including primary keys, 163 foreign keys and five triggers. Initial and seeded data matched after accounting for generated timestamps and password hashes. Reversing the consolidated migrations left zero tables.
- All 125 files passed PHP lint. Each defines one table, with existing lifecycle timestamps last. No alteration or deferred foreign-key migrations remain. The self-references in menus, mis_cities and courses require no separate migration.
- No created-then-dropped table pairs were found. Source 24 targeted three legacy tables absent from the baseline. The original timeline below records the data decisions for each source. Initial reference rows remain in creation migrations where necessary for unseeded installations.
- Checked 96 models and 164 relationships. Laravel's inherited User notifications relationship expects a notifications table absent from both histories. No new table was introduced to mask that pre-existing gap.
- Four focused suites passed on SQLite (20 tests, 518 assertions). Tests referencing retired migrations now exercise the fresh schema or reseeding. This does not verify historical upgrades, live database drift, or MySQL-specific execution, engine behavior and collation. Review on an isolated instance of the target engine before deployment.

## Creation Order

| Order / Filename | Table | Base Source | Merged Sources | Timestamps Last | Notes |
|---|---|---|---|---|---|
| 1. `database/migrations/0001_01_01_000000_create_users_table.php` | users | 0 | — | Yes |  |
| 2. `database/migrations/0001_01_01_000001_create_cache_table.php` | cache | 1 | — | N/A |  |
| 3. `database/migrations/0001_01_01_000002_create_jobs_table.php` | jobs | 2 | — | Yes |  |
| 4. `database/migrations/0001_01_01_000003_create_sessions_table.php` | sessions | 3 | — | N/A |  |
| 5. `database/migrations/0001_01_01_000004_create_password_reset_tokens_table.php` | password_reset_tokens | 4 | — | Yes |  |
| 6. `database/migrations/0001_01_01_000005_create_job_batches_table.php` | job_batches | 2 | — | Yes | finished_at before integer created_at |
| 7. `database/migrations/0001_01_01_000006_create_failed_jobs_table.php` | failed_jobs | 2 | — | N/A |  |
| 8. `database/migrations/0001_01_01_000007_create_cache_locks_table.php` | cache_locks | 1 | — | N/A |  |
| 9. `database/migrations/2026_09_28_000100_create_roles_table.php` | roles | 5 | 86 | Yes | 1 initial rows |
| 10. `database/migrations/2026_09_28_000110_create_menus_table.php` | menus | 6 | 24, 27, 28, 29, 33, 34, 35, 45, 47, 49, 50, 52, 53, 54, 57, 68, 72, 80, 82, 84, 86, 88, 91, 92, 94, 95, 96, 98, 99, 101 | Yes | 55 initial rows; Self FK |
| 11. `database/migrations/2026_09_28_000120_create_role_user_table.php` | role_user | 7 | — | Yes |  |
| 12. `database/migrations/2026_09_28_000130_create_menu_role_table.php` | menu_role | 8 | 86, 91, 96 | Yes | 3 initial rows |
| 13. `database/migrations/2026_09_28_000140_create_activity_log_table.php` | activity_log | 9 | — | Yes | Configured table name retained |
| 14. `database/migrations/2026_11_05_000100_create_institutions_table.php` | institutions | 10 | 43, 46, 64 | Yes | Nullable unique code(50) |
| 15. `database/migrations/2026_11_05_000200_create_affiliations_table.php` | affiliations | 11 | — | Yes |  |
| 16. `database/migrations/2026_11_05_000201_create_affiliation_programs_table.php` | affiliation_programs | 11 | — | Yes |  |
| 17. `database/migrations/2026_11_05_000202_create_program_template_versions_table.php` | program_template_versions | 11 | — | Yes |  |
| 18. `database/migrations/2026_11_05_000300_create_curriculum_semesters_table.php` | curriculum_semesters | 12 | — | Yes |  |
| 19. `database/migrations/2026_11_05_000301_create_curriculum_courses_table.php` | curriculum_courses | 12 | — | Yes |  |
| 20. `database/migrations/2026_11_05_000302_create_curriculum_assessments_table.php` | curriculum_assessments | 12 | — | Yes |  |
| 21. `database/migrations/2026_11_05_000303_create_curriculum_grade_bands_table.php` | curriculum_grade_bands | 12 | — | Yes |  |
| 22. `database/migrations/2026_11_11_000100_create_program_levels_table.php` | program_levels | 13 | 42 | Yes |  |
| 23. `database/migrations/2026_11_11_000101_create_faculties_table.php` | faculties | 13 | 42 | Yes |  |
| 24. `database/migrations/2026_11_11_000102_create_fee_heads_table.php` | fee_heads | 13 | 42 | Yes |  |
| 25. `database/migrations/2026_11_11_000103_create_fee_templates_table.php` | fee_templates | 13 | 15, 43 | Yes |  |
| 26. `database/migrations/2026_11_11_000104_create_fee_template_heads_table.php` | fee_template_heads | 13 | — | Yes |  |
| 27. `database/migrations/2026_11_11_000105_create_programs_table.php` | programs | 13 | 42 | Yes |  |
| 28. `database/migrations/2026_11_11_000120_create_universities_table.php` | universities | 14 | 43 | Yes |  |
| 29. `database/migrations/2026_11_11_120452_create_academic_sessions_table.php` | academic_sessions | 16 | 75 | Yes | No historical intake text to infer |
| 30. `database/migrations/2026_11_12_000000_create_mis_cities_table.php` | mis_cities | 17 | — | Yes | Self FK |
| 31. `database/migrations/2026_11_12_000001_create_genders_table.php` | genders | 18 | — | Yes |  |
| 32. `database/migrations/2026_11_12_071839_create_religions_table.php` | religions | 19 | — | Yes |  |
| 33. `database/migrations/2026_11_12_083038_create_students_table.php` | students | 20 | 23, 25, 35, 41, 59 | Yes | Nullable unique unsigned bigint user link |
| 34. `database/migrations/2026_11_12_084132_create_student_academics_table.php` | student_academics | 21 | — | Yes |  |
| 35. `database/migrations/2026_11_12_084233_create_addresses_table.php` | addresses | 22 | — | Yes |  |
| 36. `database/migrations/2026_11_13_100200_create_session_programs_table.php` | session_programs | 26 | 41, 74, 77 | Yes | Three-column offering unique |
| 37. `database/migrations/2026_11_16_110000_create_media_table.php` | media | 30 | 64, 73 | Yes | Custom media schema with collection and disk |
| 38. `Modules/DataLibrary/database/migrations/2026_11_17_000001_create_designations_table.php` | designations | 31 | — | Yes |  |
| 39. `Modules/FacultyHR/database/migrations/2026_11_17_000003_create_employees_table.php` | employees | 32 | 44 | Yes |  |
| 40. `Modules/FinanceAccounting/database/migrations/2026_11_25_000001_create_program_enrollments_table.php` | program_enrollments | 36 | 78 | Yes | Nullable college roll(100) |
| 41. `Modules/FinanceAccounting/database/migrations/2026_11_25_000002_create_student_fee_packages_table.php` | student_fee_packages | 37 | — | Yes |  |
| 42. `Modules/FinanceAccounting/database/migrations/2026_11_25_000003_create_student_fee_package_items_table.php` | student_fee_package_items | 37 | — | Yes |  |
| 43. `Modules/FinanceAccounting/database/migrations/2026_11_25_000004_create_fee_installments_table.php` | fee_installments | 38 | — | Yes |  |
| 44. `Modules/Admissions/database/migrations/2026_11_26_102058_create_student_admission_tests_table.php` | student_admission_tests | 40 | 61 | Yes | Old unique absent already, conditional lookup never created |
| 45. `Modules/FacultyHR/database/migrations/2026_12_02_000001_create_biometric_devices_table.php` | biometric_devices | 44 | — | Yes |  |
| 46. `Modules/FacultyHR/database/migrations/2026_12_02_000002_create_attendances_table.php` | attendances | 44 | — | Yes |  |
| 47. `database/migrations/2026_12_02_000003_create_institution_creation_lock_table.php` | institution_creation_lock | 48 | — | N/A | 1 initial rows |
| 48. `database/migrations/2026_12_02_000004_create_student_document_types_table.php` | student_document_types | 50 | 60 | Yes | 5 initial rows; Indexed sort_order already in base |
| 49. `database/migrations/2026_12_02_000005_create_student_documents_table.php` | student_documents | 50 | — | Yes |  |
| 50. `Modules/FinanceAccounting/database/migrations/2026_12_02_000006_create_banks_table.php` | banks | 51 | — | Yes |  |
| 51. `Modules/FinanceAccounting/database/migrations/2026_12_09_000001_create_ledger_accounts_table.php` | ledger_accounts | 52 | 83, 89, 97 | Yes | 10 initial rows |
| 52. `Modules/FinanceAccounting/database/migrations/2026_12_09_000002_create_ledger_sequences_table.php` | ledger_sequences | 52 | — | N/A |  |
| 53. `Modules/FinanceAccounting/database/migrations/2026_12_09_000003_create_journal_entries_table.php` | journal_entries | 52 | 56, 83 | Yes | Immutable posting triggers; Final entry_type varchar(32) |
| 54. `Modules/FinanceAccounting/database/migrations/2026_12_09_000004_create_journal_lines_table.php` | journal_lines | 52 | — | Yes | Immutable posting triggers |
| 55. `Modules/FinanceAccounting/database/migrations/2026_12_09_000005_create_fee_challans_table.php` | fee_challans | 39 | 52, 83 | Yes | Moved after banks and journals |
| 56. `Modules/FinanceAccounting/database/migrations/2026_12_09_000006_create_fee_challan_items_table.php` | fee_challan_items | 39 | — | Yes |  |
| 57. `Modules/DataLibrary/database/migrations/2026_12_10_000001_create_expense_heads_table.php` | expense_heads | 55 | — | Yes |  |
| 58. `Modules/FinanceAccounting/database/migrations/2026_12_11_000001_create_vendors_table.php` | vendors | 56 | — | Yes |  |
| 59. `Modules/FinanceAccounting/database/migrations/2026_12_11_000002_create_expenses_table.php` | expenses | 56 | — | Yes |  |
| 60. `Modules/FinanceAccounting/database/migrations/2026_12_11_000003_create_payment_vouchers_table.php` | payment_vouchers | 56 | — | Yes |  |
| 61. `Modules/Academics/database/migrations/2026_12_13_000001_create_courses_table.php` | courses | 58 | — | Yes | Self FK |
| 62. `Modules/Academics/database/migrations/2026_12_13_000002_create_session_program_courses_table.php` | session_program_courses | 58 | — | Yes |  |
| 63. `database/migrations/2026_12_17_000001_create_support_tickets_table.php` | support_tickets | 59 | — | Yes |  |
| 64. `database/migrations/2026_12_17_000002_create_support_ticket_replies_table.php` | support_ticket_replies | 59 | — | Yes |  |
| 65. `database/migrations/2026_12_17_000003_create_support_ticket_sequences_table.php` | support_ticket_sequences | 59 | — | N/A |  |
| 66. `database/migrations/2026_12_18_000001_create_settings_table.php` | settings | 62 | 63 | Yes | Nullable LONGTEXT |
| 67. `database/migrations/2026_12_21_000001_create_official_letter_sequences_table.php` | official_letter_sequences | 63 | — | N/A |  |
| 68. `database/migrations/2026_12_21_000002_create_official_letters_table.php` | official_letters | 63 | 70 | Yes | Nullable body and created source default |
| 69. `database/migrations/2026_12_21_000003_create_official_letter_attachments_table.php` | official_letter_attachments | 63 | 70 | Yes |  |
| 70. `database/migrations/2026_12_21_000004_create_official_letter_logs_table.php` | official_letter_logs | 63 | — | Yes |  |
| 71. `Modules/Admissions/database/migrations/2026_12_21_000010_create_admission_inquiries_table.php` | admission_inquiries | 66 | — | Yes |  |
| 72. `Modules/Admissions/database/migrations/2026_12_21_000011_create_admission_inquiry_program_table.php` | admission_inquiry_program | 67 | — | N/A |  |
| 73. `database/migrations/2026_12_23_000001_create_announcements_table.php` | announcements | 71 | — | Yes |  |
| 74. `database/migrations/2026_12_23_000002_create_announcement_student_table.php` | announcement_student | 71 | — | Yes |  |
| 75. `database/migrations/2026_12_23_000003_create_announcement_reads_table.php` | announcement_reads | 71 | — | Yes |  |
| 76. `Modules/Academics/database/migrations/2026_12_26_000040_create_affiliation_records_table.php` | affiliation_records | 76 | — | Yes |  |
| 77. `Modules/Admissions/database/migrations/2026_12_26_000070_create_admission_applications_table.php` | admission_applications | 79 | — | Yes |  |
| 78. `Modules/Academics/database/migrations/2026_12_26_000090_create_sections_table.php` | sections | 81 | — | Yes |  |
| 79. `Modules/Academics/database/migrations/2026_12_26_000091_create_student_semesters_table.php` | student_semesters | 81 | — | Yes |  |
| 80. `Modules/Academics/database/migrations/2026_12_26_000092_create_course_registrations_table.php` | course_registrations | 81 | — | Yes |  |
| 81. `Modules/FinanceAccounting/database/migrations/2026_12_26_000110_create_semester_fees_table.php` | semester_fees | 83 | — | Yes |  |
| 82. `Modules/FinanceAccounting/database/migrations/2026_12_26_000111_create_semester_bills_table.php` | semester_bills | 83 | — | Yes |  |
| 83. `Modules/FinanceAccounting/database/migrations/2026_12_26_000112_create_late_fine_rules_table.php` | late_fine_rules | 83 | — | Yes |  |
| 84. `Modules/FinanceAccounting/database/migrations/2026_12_26_000113_create_fee_clearance_policies_table.php` | fee_clearance_policies | 83 | — | Yes |  |
| 85. `Modules/FinanceAccounting/database/migrations/2026_12_26_000114_create_fee_clearance_overrides_table.php` | fee_clearance_overrides | 83 | — | Yes |  |
| 86. `Modules/Teaching/database/migrations/2026_12_26_000130_create_teaching_classes_table.php` | teaching_classes | 85 | — | Yes |  |
| 87. `Modules/Teaching/database/migrations/2026_12_26_000131_create_class_slots_table.php` | class_slots | 85 | — | Yes |  |
| 88. `Modules/Teaching/database/migrations/2026_12_26_000132_create_class_lectures_table.php` | class_lectures | 85 | — | Yes |  |
| 89. `Modules/Teaching/database/migrations/2026_12_26_000133_create_class_attendance_table.php` | class_attendance | 85 | — | N/A |  |
| 90. `Modules/Teaching/database/migrations/2026_12_26_000134_create_class_materials_table.php` | class_materials | 85 | — | Yes |  |
| 91. `Modules/Teaching/database/migrations/2026_12_26_000135_create_class_assessments_table.php` | class_assessments | 85 | — | Yes |  |
| 92. `Modules/Teaching/database/migrations/2026_12_26_000136_create_class_questions_table.php` | class_questions | 85 | — | Yes |  |
| 93. `Modules/Teaching/database/migrations/2026_12_26_000137_create_class_submissions_table.php` | class_submissions | 85 | — | Yes |  |
| 94. `Modules/Examinations/database/migrations/2026_12_26_000150_create_grade_schemes_table.php` | grade_schemes | 87 | — | Yes |  |
| 95. `Modules/Examinations/database/migrations/2026_12_26_000151_create_grade_bands_table.php` | grade_bands | 87 | — | N/A |  |
| 96. `Modules/Examinations/database/migrations/2026_12_26_000152_create_exams_table.php` | exams | 87 | — | Yes |  |
| 97. `Modules/Examinations/database/migrations/2026_12_26_000153_create_exam_papers_table.php` | exam_papers | 87 | — | Yes |  |
| 98. `Modules/Examinations/database/migrations/2026_12_26_000154_create_exam_results_table.php` | exam_results | 87 | — | Yes |  |
| 99. `Modules/FinanceAccounting/database/migrations/2026_12_26_000170_create_ledger_postings_table.php` | ledger_postings | 89 | — | Yes |  |
| 100. `Modules/Payroll/database/migrations/2026_12_26_000180_create_salary_components_table.php` | salary_components | 90 | — | Yes | 6 initial rows |
| 101. `Modules/Payroll/database/migrations/2026_12_26_000181_create_salary_structures_table.php` | salary_structures | 90 | — | Yes |  |
| 102. `Modules/Payroll/database/migrations/2026_12_26_000182_create_payroll_runs_table.php` | payroll_runs | 90 | — | Yes |  |
| 103. `Modules/Payroll/database/migrations/2026_12_26_000183_create_payroll_payments_table.php` | payroll_payments | 90 | — | Yes |  |
| 104. `Modules/Payroll/database/migrations/2026_12_26_000184_create_payslips_table.php` | payslips | 90 | — | Yes |  |
| 105. `Modules/BankReconciliation/database/migrations/2026_12_26_000200_create_bank_statements_table.php` | bank_statements | 92 | — | Yes |  |
| 106. `Modules/BankReconciliation/database/migrations/2026_12_26_000201_create_bank_statement_lines_table.php` | bank_statement_lines | 92 | — | Yes |  |
| 107. `Modules/BankReconciliation/database/migrations/2026_12_26_000202_create_bank_statement_matches_table.php` | bank_statement_matches | 92 | — | Yes |  |
| 108. `Modules/Certificates/database/migrations/2026_12_26_000210_create_certificate_types_table.php` | certificate_types | 93 | — | Yes | 4 initial rows |
| 109. `Modules/Certificates/database/migrations/2026_12_26_000211_create_certificates_table.php` | certificates | 93 | — | Yes |  |
| 110. `Modules/Certificates/database/migrations/2026_12_26_000212_create_certificate_sequences_table.php` | certificate_sequences | 93 | — | N/A |  |
| 111. `Modules/Certificates/database/migrations/2026_12_26_000213_create_clearance_departments_table.php` | clearance_departments | 93 | 100 | Yes | 3 initial rows; Library automatic check retained |
| 112. `Modules/Certificates/database/migrations/2026_12_26_000214_create_clearance_checks_table.php` | clearance_checks | 93 | — | Yes |  |
| 113. `Modules/FacultyHR/database/migrations/2026_12_26_000240_create_leave_types_table.php` | leave_types | 96 | — | Yes | 3 initial rows |
| 114. `Modules/FacultyHR/database/migrations/2026_12_26_000241_create_leave_requests_table.php` | leave_requests | 96 | — | Yes |  |
| 115. `Modules/Scholarships/database/migrations/2026_12_26_000260_create_scholarship_types_table.php` | scholarship_types | 98 | — | Yes |  |
| 116. `Modules/Scholarships/database/migrations/2026_12_26_000261_create_scholarship_awards_table.php` | scholarship_awards | 98 | — | Yes |  |
| 117. `Modules/Scholarships/database/migrations/2026_12_26_000262_create_scholarship_postings_table.php` | scholarship_postings | 98 | — | Yes |  |
| 118. `Modules/Alerts/database/migrations/2026_12_26_000270_create_alert_settings_table.php` | alert_settings | 99 | — | Yes | 1 initial rows |
| 119. `Modules/Alerts/database/migrations/2026_12_26_000271_create_alert_templates_table.php` | alert_templates | 99 | — | Yes | 3 initial rows |
| 120. `Modules/Alerts/database/migrations/2026_12_26_000272_create_alert_batches_table.php` | alert_batches | 99 | — | Yes |  |
| 121. `Modules/Alerts/database/migrations/2026_12_26_000273_create_alert_messages_table.php` | alert_messages | 99 | — | Yes |  |
| 122. `Modules/Library/database/migrations/2026_12_26_000290_create_library_books_table.php` | library_books | 101 | — | Yes |  |
| 123. `Modules/Library/database/migrations/2026_12_26_000291_create_library_copies_table.php` | library_copies | 101 | — | Yes |  |
| 124. `Modules/Library/database/migrations/2026_12_26_000292_create_library_rules_table.php` | library_rules | 101 | — | Yes | 2 initial rows |
| 125. `Modules/Library/database/migrations/2026_12_26_000293_create_library_loans_table.php` | library_loans | 101 | — | Yes |  |

## Original Timeline and Data Decisions

Retired means that the original path is removed. Each split creation is accounted for above. Initial data is retained in the owning creation migration so installations without demo seeds also work. MenuSeeder and RoleMenuSeeder continue to manage subsequent synchronization.

| ID | Original Path | Path | Tables Created | Data or Upgrade Decision |
|---|---|---|---|---|
| 0 | `database/migrations/0001_01_01_000000_create_users_table.php` | Retained | users | — |
| 1 | `database/migrations/0001_01_01_000001_create_cache_table.php` | Retained | cache, cache_locks | — |
| 2 | `database/migrations/0001_01_01_000002_create_jobs_table.php` | Retained | jobs, job_batches, failed_jobs | — |
| 3 | `database/migrations/0001_01_01_000003_create_sessions_table.php` | Retained | sessions | — |
| 4 | `database/migrations/0001_01_01_000004_create_password_reset_tokens_table.php` | Retained | password_reset_tokens | — |
| 5 | `database/migrations/2026_09_28_000100_create_roles_table.php` | Retained | roles | — |
| 6 | `database/migrations/2026_09_28_000110_create_menus_table.php` | Retained | menus | — |
| 7 | `database/migrations/2026_09_28_000120_create_role_user_table.php` | Retained | role_user | — |
| 8 | `database/migrations/2026_09_28_000130_create_menu_role_table.php` | Retained | menu_role | — |
| 9 | `database/migrations/2026_09_28_000140_create_activity_log_table.php` | Retained | activity_log | — |
| 10 | `database/migrations/2026_11_05_000100_create_institutions_table.php` | Retained | institutions | — |
| 11 | `database/migrations/2026_11_05_000200_create_affiliation_programs_tables.php` | Retired | affiliations, affiliation_programs, program_template_versions | — |
| 12 | `database/migrations/2026_11_05_000300_create_curriculum_tables.php` | Retired | curriculum_semesters, curriculum_courses, curriculum_assessments, curriculum_grade_bands | — |
| 13 | `database/migrations/2026_11_11_000100_create_academic_master_tables.php` | Retired | program_levels, faculties, fee_heads, fee_templates, fee_template_heads, programs | — |
| 14 | `database/migrations/2026_11_11_000120_create_universities_table.php` | Retained | universities | — |
| 15 | `database/migrations/2026_11_11_104253_create_fee_templates_table.php` | Retired | — | Guarded duplicate fee_templates skipped |
| 16 | `database/migrations/2026_11_11_120452_create_academic_sessions_table.php` | Retained | academic_sessions | — |
| 17 | `database/migrations/2026_11_12_000000_create_mis_cities_table.php` | Retained | mis_cities | — |
| 18 | `database/migrations/2026_11_12_000001_create_genders_table.php` | Retained | genders | — |
| 19 | `database/migrations/2026_11_12_071839_create_religions_table.php` | Retained | religions | — |
| 20 | `database/migrations/2026_11_12_083038_create_students_table.php` | Retained | students | — |
| 21 | `database/migrations/2026_11_12_084132_create_student_academics_table.php` | Retained | student_academics | — |
| 22 | `database/migrations/2026_11_12_084233_create_addresses_table.php` | Retained | addresses | — |
| 23 | `database/migrations/2026_11_13_090230_add_blood_group_to_students_table.php` | Retired | — | Empty patch |
| 24 | `database/migrations/2026_11_13_100000_transition_to_academics_module.php` | Retired | — | Only drop calls for academic_years, academic_cohorts and academic_semester_schedules. No creation sources. Legacy menu/grant and activity model rewrites unnecessary on empty tables. |
| 25 | `database/migrations/2026_11_13_100100_complete_student_registration_schema.php` | Retired | — | — |
| 26 | `database/migrations/2026_11_13_100200_create_session_programs_table.php` | Retained | session_programs | — |
| 27 | `database/migrations/2026_11_13_110000_remove_affiliated_programs_menu.php` | Retired | — | Final navigation retained or covered by MenuSeeder. No historical grants to move or remove. |
| 28 | `database/migrations/2026_11_16_000000_update_students_menu_directory.php` | Retired | — | Final navigation retained or covered by MenuSeeder. No historical grants to move or remove. |
| 29 | `database/migrations/2026_11_16_100000_create_data_library_menu.php` | Retired | — | Data Library menus retained. No old activity types. |
| 30 | `database/migrations/2026_11_16_110000_create_media_table.php` | Retained | media | — |
| 31 | `Modules/DataLibrary/database/migrations/2026_11_17_000001_create_designations_table.php` | Retained | designations | — |
| 32 | `Modules/FacultyHR/database/migrations/2026_11_17_000003_create_employees_table.php` | Retained | employees | — |
| 33 | `database/migrations/2026_11_17_100000_move_program_levels_and_faculties_to_data_library.php` | Retired | — | Library menus retained. No old activity types. |
| 34 | `database/migrations/2026_11_17_110000_move_programs_under_academics.php` | Retired | — | Final navigation retained or covered by MenuSeeder. No historical grants to move or remove. |
| 35 | `database/migrations/2026_11_19_000000_fix_students_directory_schema_and_menu.php` | Retired | — | Directory route handled by MenuSeeder |
| 36 | `Modules/FinanceAccounting/database/migrations/2026_11_25_000001_create_program_enrollments_table.php` | Retained | program_enrollments | — |
| 37 | `Modules/FinanceAccounting/database/migrations/2026_11_25_000002_create_student_fee_packages_table.php` | Retained | student_fee_packages, student_fee_package_items | — |
| 38 | `Modules/FinanceAccounting/database/migrations/2026_11_25_000003_create_fee_installments_table.php` | Retired | fee_installments | — |
| 39 | `Modules/FinanceAccounting/database/migrations/2026_11_25_000004_create_fee_challans_and_payments_tables.php` | Retired | fee_challans, fee_challan_items | — |
| 40 | `Modules/Admissions/database/migrations/2026_11_26_102058_create_student_admission_tests_table.php` | Retained | student_admission_tests | — |
| 41 | `database/migrations/2026_12_01_000000_add_soft_deletes_to_students_and_session_programs.php` | Retired | — | — |
| 42 | `database/migrations/2026_12_01_000001_add_soft_deletes_to_academic_masters.php` | Retired | — | — |
| 43 | `database/migrations/2026_12_01_000002_add_soft_deletes_to_institutions.php` | Retired | — | — |
| 44 | `Modules/FacultyHR/database/migrations/2026_12_02_000001_create_employee_attendance_tables.php` | Retired | biometric_devices, attendances | — |
| 45 | `database/migrations/2026_12_02_000001_move_designations_to_data_library.php` | Retired | — | Final navigation retained or covered by MenuSeeder. No historical grants to move or remove. |
| 46 | `database/migrations/2026_12_02_000002_add_institution_website_and_creation_lock.php` | Retired | — | — |
| 47 | `database/migrations/2026_12_02_000002_update_academics_menu_labels_and_order.php` | Retired | — | Final navigation retained or covered by MenuSeeder. No historical grants to move or remove. |
| 48 | `database/migrations/2026_12_02_000003_create_institution_creation_lock.php` | Retired | institution_creation_lock | Singleton lock row retained |
| 49 | `database/migrations/2026_12_02_000003_move_students_into_admissions.php` | Retired | — | Admissions parent retained. No historic student media or activity aliases. |
| 50 | `database/migrations/2026_12_02_000004_create_student_documents.php` | Retired | student_document_types, student_documents | Ordered document defaults and navigation retained |
| 51 | `Modules/FinanceAccounting/database/migrations/2026_12_02_000005_create_banks_table.php` | Retired | banks | — |
| 52 | `Modules/FinanceAccounting/database/migrations/2026_12_09_000001_create_student_ledgers.php` | Retired | ledger_accounts, ledger_sequences, journal_entries, journal_lines | System accounts and all driver triggers retained. Payment Vouchers retired, Student Ledgers seeded. |
| 53 | `Modules/FinanceAccounting/database/migrations/2026_12_09_000002_remove_manage_fee_package_menu.php` | Retired | — | Final navigation retained or covered by MenuSeeder. No historical grants to move or remove. |
| 54 | `Modules/FinanceAccounting/database/migrations/2026_12_09_000003_rename_challan_directory_menu.php` | Retired | — | Final navigation retained or covered by MenuSeeder. No historical grants to move or remove. |
| 55 | `Modules/DataLibrary/database/migrations/2026_12_10_000001_create_expense_heads_table.php` | Retained | expense_heads | — |
| 56 | `Modules/FinanceAccounting/database/migrations/2026_12_11_000001_create_expense_management.php` | Retired | vendors, expenses, payment_vouchers | No SQLite trigger recreation needed without changing entry_type |
| 57 | `Modules/FinanceAccounting/database/migrations/2026_12_11_000002_remove_fee_payments_menu.php` | Retired | — | Final navigation retained or covered by MenuSeeder. No historical grants to move or remove. |
| 58 | `Modules/Academics/database/migrations/2026_12_13_000001_create_courses_and_study_plan_courses.php` | Retired | courses, session_program_courses | — |
| 59 | `database/migrations/2026_12_17_000001_create_student_portal.php` | Retired | support_tickets, support_ticket_replies, support_ticket_sequences | No existing user links to check. Unique FK enforced directly. |
| 60 | `database/migrations/2026_12_17_000002_add_student_document_sort_order.php` | Retired | — | Guard already skipped title sort backfill |
| 61 | `database/migrations/2026_12_17_000003_allow_multiple_admission_tests.php` | Retired | — | Guard already skipped old index removal |
| 62 | `database/migrations/2026_12_18_000001_create_settings_table.php` | Retained | settings | No institutions to reactivate on fresh install |
| 63 | `database/migrations/2026_12_21_000001_create_official_correspondence.php` | Retired | official_letter_sequences, official_letters, official_letter_attachments, official_letter_logs | — |
| 64 | `database/migrations/2026_12_21_000002_make_institution_code_optional_and_tag_logos.php` | Retired | — | No existing logo rows to retag or deduplicate |
| 65 | `database/migrations/2026_12_21_000003_refresh_default_letterhead.php` | Retired | — | SettingSeeder provides current template and preserves custom HTML |
| 66 | `Modules/Admissions/database/migrations/2026_12_21_000010_create_admission_inquiries_table.php` | Retained | admission_inquiries | — |
| 67 | `Modules/Admissions/database/migrations/2026_12_21_000011_create_admission_inquiry_program_table.php` | Retained | admission_inquiry_program | — |
| 68 | `Modules/Admissions/database/migrations/2026_12_21_000012_add_admission_inquiries_menu.php` | Retired | — | Final navigation retained or covered by MenuSeeder. No historical grants to move or remove. |
| 69 | `database/migrations/2026_12_21_000020_remove_demo_labels_from_seeded_data.php` | Retired | — | Legacy demo cleanup unnecessary on empty institutions, universities, fee_templates, programs, academic_sessions, session_programs, students, student_academics, addresses, employees, banks and vendors |
| 70 | `database/migrations/2026_12_22_000001_add_attached_letters.php` | Retired | — | — |
| 71 | `database/migrations/2026_12_23_000001_create_announcements_tables.php` | Retired | announcements, announcement_student, announcement_reads | — |
| 72 | `database/migrations/2026_12_23_000002_add_announcements_menus.php` | Retired | — | Final navigation retained or covered by MenuSeeder. No historical grants to move or remove. |
| 73 | `database/migrations/2026_12_26_000001_add_disk_to_media_table.php` | Retired | — | — |
| 74 | `Modules/Academics/database/migrations/2026_12_26_000002_allow_session_programs_per_university.php` | Retired | — | — |
| 75 | `Modules/Academics/database/migrations/2026_12_26_000003_add_intake_type_to_academic_sessions.php` | Retired | — | No legacy intake text |
| 76 | `Modules/Academics/database/migrations/2026_12_26_000004_create_affiliation_records_table.php` | Retired | affiliation_records | — |
| 77 | `Modules/Academics/database/migrations/2026_12_26_000005_add_plan_lock_to_session_programs.php` | Retired | — | — |
| 78 | `Modules/FinanceAccounting/database/migrations/2026_12_26_000006_allow_registrations_without_a_college_roll_number.php` | Retired | — | — |
| 79 | `Modules/Admissions/database/migrations/2026_12_26_000007_create_admission_applications_table.php` | Retired | admission_applications | — |
| 80 | `Modules/Admissions/database/migrations/2026_12_26_000008_add_admission_applications_menu.php` | Retired | — | Final navigation retained or covered by MenuSeeder. No historical grants to move or remove. |
| 81 | `Modules/Academics/database/migrations/2026_12_26_000009_create_student_semester_tables.php` | Retired | sections, student_semesters, course_registrations | — |
| 82 | `Modules/Academics/database/migrations/2026_12_26_000010_add_semester_enrollment_menu.php` | Retired | — | Final navigation retained or covered by MenuSeeder. No historical grants to move or remove. |
| 83 | `Modules/FinanceAccounting/database/migrations/2026_12_26_000011_create_semester_billing_tables.php` | Retired | semester_fees, semester_bills, late_fine_rules, fee_clearance_policies, fee_clearance_overrides | Late fine account retained |
| 84 | `Modules/FinanceAccounting/database/migrations/2026_12_26_000012_add_semester_billing_menus.php` | Retired | — | Final navigation retained or covered by MenuSeeder. No historical grants to move or remove. |
| 85 | `Modules/Teaching/database/migrations/2026_12_26_000013_create_teaching_tables.php` | Retired | teaching_classes, class_slots, class_lectures, class_attendance, class_materials, class_assessments, class_questions, class_submissions | — |
| 86 | `Modules/Teaching/database/migrations/2026_12_26_000014_add_teaching_menus_and_role.php` | Retired | — | Teacher and grants retained with menu defaults |
| 87 | `Modules/Examinations/database/migrations/2026_12_26_000015_create_examination_tables.php` | Retired | grade_schemes, grade_bands, exams, exam_papers, exam_results | — |
| 88 | `Modules/Examinations/database/migrations/2026_12_26_000016_add_examination_menus.php` | Retired | — | Final navigation retained or covered by MenuSeeder. No historical grants to move or remove. |
| 89 | `Modules/FinanceAccounting/database/migrations/2026_12_26_000017_create_ledger_postings_table.php` | Retired | ledger_postings | Payroll and bank accounts retained |
| 90 | `Modules/Payroll/database/migrations/2026_12_26_000018_create_payroll_tables.php` | Retired | salary_components, salary_structures, payroll_runs, payroll_payments, payslips | Salary defaults retained |
| 91 | `Modules/Payroll/database/migrations/2026_12_26_000019_add_payroll_menus.php` | Retired | — | Final navigation retained or covered by MenuSeeder. No historical grants to move or remove. |
| 92 | `Modules/BankReconciliation/database/migrations/2026_12_26_000020_create_bank_reconciliation_tables.php` | Retired | bank_statements, bank_statement_lines, bank_statement_matches | Final navigation retained or covered by MenuSeeder. No historical grants to move or remove. |
| 93 | `Modules/Certificates/database/migrations/2026_12_26_000021_create_certificate_tables.php` | Retired | certificate_types, certificates, certificate_sequences, clearance_departments, clearance_checks | Clearance departments and certificate templates retained |
| 94 | `Modules/Certificates/database/migrations/2026_12_26_000022_add_certificate_menus.php` | Retired | — | Final navigation retained or covered by MenuSeeder. No historical grants to move or remove. |
| 95 | `Modules/ReportsAnalytics/database/migrations/2026_12_26_000023_add_report_menus.php` | Retired | — | Final navigation retained or covered by MenuSeeder. No historical grants to move or remove. |
| 96 | `Modules/FacultyHR/database/migrations/2026_12_26_000024_create_leave_tables.php` | Retired | leave_types, leave_requests | Leave defaults and menu grants retained |
| 97 | `Modules/FinanceAccounting/database/migrations/2026_12_26_000025_add_student_fine_account.php` | Retired | — | Student fine account retained |
| 98 | `Modules/Scholarships/database/migrations/2026_12_26_000026_create_scholarship_tables.php` | Retired | scholarship_types, scholarship_awards, scholarship_postings | Final navigation retained or covered by MenuSeeder. No historical grants to move or remove. |
| 99 | `Modules/Alerts/database/migrations/2026_12_26_000027_create_alert_tables.php` | Retired | alert_settings, alert_templates, alert_batches, alert_messages | Test alert settings, templates and navigation retained |
| 100 | `Modules/Certificates/database/migrations/2026_12_26_000028_add_automatic_check_to_clearance_departments.php` | Retired | — | Library check assigned in initial row |
| 101 | `Modules/Library/database/migrations/2026_12_26_000029_create_library_tables.php` | Retired | library_books, library_copies, library_rules, library_loans | Library rules and navigation retained |
