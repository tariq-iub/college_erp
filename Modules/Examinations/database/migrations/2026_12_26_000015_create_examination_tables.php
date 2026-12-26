<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grade_schemes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->decimal('final_pass_percentage', 5, 2)->nullable();
            // Null means that any number of failed courses can be taken in a supply exam.
            $table->unsignedTinyInteger('max_supply_courses')->nullable();
            $table->string('repeat_rule', 10)->default('best');
            $table->timestamps();
        });

        Schema::create('grade_bands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grade_scheme_id')->constrained('grade_schemes')->cascadeOnDelete();
            $table->string('grade', 10);
            $table->decimal('min_percentage', 5, 2);
            $table->decimal('grade_points', 4, 2);
            $table->boolean('is_passing');
            $table->unique(['grade_scheme_id', 'grade']);
            $table->unique(['grade_scheme_id', 'min_percentage']);
        });

        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_program_id')->constrained('session_programs')->restrictOnDelete();
            $table->unsignedTinyInteger('semester_number');
            $table->string('kind', 10);
            $table->string('title', 150);
            $table->foreignId('grade_scheme_id')->constrained('grade_schemes')->restrictOnDelete();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->text('instructions')->nullable();
            $table->timestamp('slips_released_at')->nullable();
            $table->date('result_date')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['session_program_id', 'semester_number']);
        });

        Schema::create('exam_papers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->restrictOnDelete();
            $table->decimal('sessional_total', 6, 2);
            $table->decimal('final_total', 6, 2);
            $table->date('held_on')->nullable();
            $table->string('starts_at', 5)->nullable();
            $table->string('ends_at', 5)->nullable();
            $table->string('venue', 100)->nullable();
            $table->timestamps();
            $table->unique(['exam_id', 'course_id']);
        });

        // Grades are copied here when results are published, so they do not depend on later changes.
        Schema::create('exam_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paper_id')->constrained('exam_papers')->restrictOnDelete();
            // IDs published by Academics and FinanceAccounting, not foreign keys.
            $table->unsignedBigInteger('course_registration_id')->index();
            $table->unsignedBigInteger('registration_id')->index();
            $table->decimal('sessional_marks', 6, 2)->nullable();
            $table->decimal('final_marks', 6, 2)->nullable();
            $table->boolean('is_absent')->default(false);
            $table->decimal('percentage', 5, 2)->nullable();
            $table->string('grade', 10)->nullable();
            $table->decimal('grade_points', 4, 2)->nullable();
            $table->boolean('is_passing')->nullable();
            $table->foreignId('entered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['paper_id', 'course_registration_id']);
        });
    }

    public function down(): void
    {
        foreach (['exam_results', 'exam_papers', 'exams', 'grade_bands', 'grade_schemes'] as $table) Schema::dropIfExists($table);
    }
};
