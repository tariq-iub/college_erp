<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('session_program_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_program_id')->constrained('session_programs')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->restrictOnDelete();
            $table->unsignedTinyInteger('semester_number');
            $table->string('course_category');
            $table->string('outline_attachment')->nullable();
            $table->string('outline_attachment_original_name')->nullable();
            $table->boolean('is_mandatory')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->unique(['session_program_id','course_id']);
            $table->index(['session_program_id','semester_number','sort_order'], 'sp_courses_semester_order_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_program_courses');
    }
};
