<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One course taught to a section, or to the whole semester when there is no section.
        Schema::create('teaching_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_program_id')->constrained('session_programs')->restrictOnDelete();
            $table->unsignedTinyInteger('semester_number');
            $table->foreignId('course_id')->constrained('courses')->restrictOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('sections')->restrictOnDelete();
            $table->foreignId('teacher_id')->constrained('employees')->restrictOnDelete();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->timestamp('closed_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['session_program_id', 'semester_number', 'course_id'], 'teaching_classes_course_index');
        });

        Schema::create('class_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('teaching_classes')->cascadeOnDelete();
            $table->unsignedTinyInteger('weekday');
            $table->string('starts_at', 5);
            $table->string('ends_at', 5);
            $table->string('room', 50)->nullable();
            $table->timestamps();
        });

        Schema::create('class_lectures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('teaching_classes')->restrictOnDelete();
            $table->date('held_on');
            $table->string('starts_at', 5);
            $table->string('topic')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['class_id', 'held_on', 'starts_at']);
        });

        // course_registration_id is an Academics record, kept as a plain ID here and in class_submissions.
        Schema::create('class_attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lecture_id')->constrained('class_lectures')->cascadeOnDelete();
            $table->unsignedBigInteger('course_registration_id')->index();
            $table->string('status', 10);
            $table->unique(['lecture_id', 'course_registration_id']);
        });

        Schema::create('class_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('teaching_classes')->restrictOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('link', 2000)->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('class_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('teaching_classes')->restrictOnDelete();
            $table->string('type', 20);
            $table->string('mode', 10);
            $table->string('title');
            $table->text('instructions')->nullable();
            $table->decimal('total_marks', 6, 2);
            $table->dateTime('opens_at')->nullable();
            $table->dateTime('due_at')->nullable();
            $table->unsignedSmallInteger('duration_minutes')->nullable();
            $table->boolean('allow_late')->default(false);
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('marks_released_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('class_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained('class_assessments')->cascadeOnDelete();
            $table->text('question');
            $table->json('options');
            $table->unsignedTinyInteger('answer');
            $table->decimal('marks', 5, 2);
            $table->timestamps();
        });

        // A student's work and marks for one assessment.
        Schema::create('class_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained('class_assessments')->restrictOnDelete();
            $table->unsignedBigInteger('course_registration_id')->index();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('submitted_at')->nullable();
            $table->json('answers')->nullable();
            $table->text('response')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->decimal('marks', 6, 2)->nullable();
            $table->boolean('is_absent')->default(false);
            $table->string('remarks', 500)->nullable();
            $table->foreignId('marked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['assessment_id', 'course_registration_id']);
        });
    }

    public function down(): void
    {
        foreach (['class_submissions', 'class_questions', 'class_assessments', 'class_materials', 'class_attendance', 'class_lectures', 'class_slots', 'teaching_classes'] as $table) Schema::dropIfExists($table);
    }
};
