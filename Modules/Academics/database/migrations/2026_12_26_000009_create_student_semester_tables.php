<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_program_id')->constrained('session_programs')->cascadeOnDelete();
            $table->string('name', 50);
            $table->unsignedSmallInteger('capacity')->nullable();
            $table->timestamps();
            $table->unique(['session_program_id', 'name']);
        });

        // One row for each time a student takes a semester, so repeating one adds a row.
        Schema::create('student_semesters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained('program_enrollments')->restrictOnDelete();
            $table->unsignedTinyInteger('semester_number');
            $table->foreignId('section_id')->nullable()->constrained('sections')->restrictOnDelete();
            $table->string('status', 20)->default('current');
            $table->date('started_on');
            $table->date('ended_on')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['registration_id', 'status']);
        });

        // Credits and category are copied, so later study plan changes do not alter a student's record.
        Schema::create('course_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_semester_id')->constrained('student_semesters')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->restrictOnDelete();
            $table->unsignedTinyInteger('credit_hours');
            $table->string('course_category', 50)->nullable();
            $table->boolean('is_repeat')->default(false);
            $table->string('status', 20)->default('registered');
            $table->timestamp('dropped_at')->nullable();
            $table->timestamps();
            $table->unique(['student_semester_id', 'course_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_registrations');
        Schema::dropIfExists('student_semesters');
        Schema::dropIfExists('sections');
    }
};
