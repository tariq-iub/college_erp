<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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
    }
};
