<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('menus')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('route_name')->nullable();
            $table->string('route_pattern')->nullable()->index();
            $table->string('icon')->nullable();
            $table->json('route_parameters')->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_visible')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['parent_id', 'sort_order']);
        });

        // Initial navigation and hidden permissions required before optional seeding.
        $ids = [];
        foreach ([
            [null, 'data-library', 'Data Library', null, null, 'bi-collection', 14, 1],
            ['data-library', 'universities', 'University Listing', 'universities.index', 'universities.*', 'bi-building', 20, 1],
            ['data-library', 'academic-program-levels', 'Program Levels', 'academics.levels.index', 'academics.levels.*', 'bi-layers', 30, 1],
            ['data-library', 'academic-faculties', 'Faculties', 'academics.faculties.index', 'academics.faculties.*', 'bi-diagram-3', 40, 1],
            ['data-library', 'academic-fee-heads', 'Fee Heads', 'academics.fee-heads.index', 'academics.fee-heads.*', 'bi-tags', 50, 1],
            ['data-library', 'academic-fee-templates', 'Fee Templates', 'academics.fee-templates.index', 'academics.fee-templates.*', 'bi-receipt', 60, 1],
            [null, 'academics', 'Academics', null, null, 'bi-mortarboard', 15, 1],
            ['academics', 'academic-sessions', 'Sessions', 'sessions.index', 'sessions.*', 'bi-calendar3', 20, 1],
            ['academics', 'session-programs', 'Affiliated Programs', 'session-programs.index', 'session-programs.*', 'bi-journal-check', 50, 1],
            ['academics', 'academic-programs', 'Programs', 'academics.programs.index', 'academics.programs.*', 'bi-book', 40, 1],
            [null, 'admissions', 'Admissions', null, null, 'bi-person-lines-fill', 18, 1],
            ['data-library', 'student-document-types', 'Student Documents', 'student-document-types.index', 'student-document-types.*', 'bi-file-earmark-text', 80, 1],
            ['admissions', 'admission-inquiries', 'Admission Inquiries', 'admission-inquiries.index', 'admission-inquiries.*', 'bi-clipboard-check', 30, 1],
            [null, 'administration', 'Administration', null, null, 'bi-shield-lock', 90, 1],
            ['administration', 'announcements', 'News & Announcements', 'admin.announcements.index', 'admin.announcements.*', 'bi-megaphone', 57, 1],
            [null, 'student-portal-apps', 'My Apps', null, null, 'bi-grid', 12, 1],
            ['student-portal-apps', 'student-portal-announcements', 'News & Announcements', 'student.announcements.index', 'student.announcements.*', 'bi-megaphone', 70, 1],
            ['admissions', 'admission-applications', 'Admission Applications', 'admission-applications.index', 'admission-applications.*', 'bi-file-earmark-person', 15, 1],
            ['academics', 'student-semesters', 'Semester Enrollment', 'student-semesters.index', 'student-semesters.*', 'bi-people', 80, 1],
            [null, 'finance', 'Finance', 'finance.index', 'finance.index', 'bi-cash-stack', 20, 1],
            ['finance', 'semester-fees', 'Semester Fees', 'finance.semester-fees.index', 'finance.semester-fees.*', 'bi-calendar3', 32, 1],
            ['finance', 'semester-billing', 'Semester Billing', 'finance.semester-billing.index', 'finance.semester-billing.*', 'bi-receipt', 34, 1],
            ['finance', 'fee-clearance', 'Fee Clearance', 'finance.clearance.index', 'finance.clearance.*', 'bi-shield-check', 45, 1],
            ['academics', 'class-allocation', 'Class Allocation', 'teaching.classes.index', 'teaching.classes.*', 'bi-person-video3', 90, 1],
            ['academics', 'timetable', 'Timetable', 'teaching.timetable.index', 'teaching.timetable.*', 'bi-calendar3', 100, 1],
            ['student-portal-apps', 'my-classes', 'Classes', 'teaching.my.index', 'teaching.my.*', 'bi-easel', 80, 1],
            ['student-portal-apps', 'student-portal-classes', 'Classes', 'student.classes.index', 'student.classes.*', 'bi-easel', 5, 1],
            [null, 'examinations', 'Examinations', null, null, 'bi-award', 17, 1],
            ['examinations', 'exams', 'Exams', 'examinations.exams.index', 'examinations.exams.*', 'bi-clipboard-check', 10, 1],
            ['examinations', 'transcripts', 'Transcripts', 'examinations.transcripts.index', 'examinations.transcripts.*', 'bi-file-earmark-text', 20, 1],
            ['examinations', 'grade-schemes', 'Grade Schemes', 'examinations.schemes.index', 'examinations.schemes.*', 'bi-sliders', 30, 1],
            ['examinations', 'exam-publication', 'Publish Results', null, 'examinations.publication.*', 'bi-lock', 40, 0],
            [null, 'faculty-hr', 'Faculty and HR', null, null, 'bi-person-workspace', 25, 1],
            ['faculty-hr', 'payroll', 'Payroll', 'payroll.runs.index', 'payroll.runs.*', 'bi-cash-coin', 40, 1],
            ['faculty-hr', 'salary-structures', 'Employee Salaries', 'payroll.salaries.index', 'payroll.salaries.*', 'bi-wallet2', 50, 1],
            ['faculty-hr', 'payroll-approval', 'Approve and Pay Payroll', null, 'payroll.approval.*', 'bi-lock', 60, 0],
            ['student-portal-apps', 'my-payslips', 'Payslips', 'payroll.my.index', 'payroll.my.*', 'bi-receipt', 90, 1],
            ['finance', 'bank-reconciliation', 'Bank Reconciliation', 'bank-reconciliation.index', 'bank-reconciliation.*', 'bi-check2-square', 25, 1],
            ['academics', 'certificates', 'Certificates', 'certificates.issued.index', 'certificates.issued.*', 'bi-award', 150, 1],
            ['academics', 'student-clearance', 'Clearance and ID Cards', 'certificates.students.index', 'certificates.students.*', 'bi-person-badge', 160, 1],
            ['academics', 'certificate-types', 'Certificate Types', 'certificates.types.index', 'certificates.types.*', 'bi-file-earmark-text', 170, 1],
            ['student-portal-apps', 'student-portal-certificates', 'Certificates', 'student.certificates.index', 'student.certificates.*', 'bi-award', 8, 1],
            [null, 'academic-reports', 'Academic Reports', null, 'academic-reports.*', 'bi-lock', 10, 0],
            [null, 'financial-reports', 'Financial Reports', null, 'financial-reports.*', 'bi-lock', 20, 0],
            ['faculty-hr', 'leave-requests', 'Leave Requests', 'leave.requests.index', 'leave.requests.*', 'bi-calendar-x', 35, 1],
            ['student-portal-apps', 'my-leave', 'Leaves', 'leave.my.index', 'leave.my.*', 'bi-calendar-minus', 100, 1],
            ['finance', 'scholarships', 'Scholarships', 'scholarships.awards.index', 'scholarships.awards.*', 'bi-award', 46, 1],
            ['finance', 'scholarship-posting', 'Post Scholarships', 'scholarships.posting.index', 'scholarships.posting.*', 'bi-journal-check', 47, 1],
            ['administration', 'alerts', 'SMS and WhatsApp Alerts', 'alerts.messages.index', 'alerts.messages.*', 'bi-chat-dots', 60, 1],
            ['administration', 'alert-settings', 'Alert Settings', 'alerts.settings.index', 'alerts.settings.*', 'bi-sliders', 61, 1],
            [null, 'library', 'Library', null, null, 'bi-book', 27, 1],
            ['library', 'library-loans', 'Issue and Return', 'library.loans.index', 'library.loans.*', 'bi-arrow-left-right', 10, 1],
            ['library', 'library-books', 'Book Catalog', 'library.books.index', 'library.books.*', 'bi-journals', 20, 1],
            ['library', 'library-rules', 'Library Rules', 'library.rules.index', 'library.rules.*', 'bi-sliders', 30, 1],
            ['student-portal-apps', 'student-portal-library', 'Library', 'student.library.index', 'student.library.*', 'bi-book', 9, 1],
        ] as [$parent, $slug, $name, $route, $pattern, $icon, $order, $visible]) {
            $ids[$slug] = DB::table('menus')->insertGetId([
                'parent_id' => $parent === null ? null : $ids[$parent],
                'slug' => $slug,
                'name' => $name,
                'route_name' => $route,
                'route_pattern' => $pattern,
                'icon' => $icon,
                'sort_order' => $order,
                'is_visible' => (bool) $visible,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
