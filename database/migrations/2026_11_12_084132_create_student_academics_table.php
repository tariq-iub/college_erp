<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('student_academics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->string('degree_level'); // Matric / O-Level, FSc / HSSC / Equivalent
            $table->string('board_university'); // BISE Bahawalpur, Federal Board, etc.
            $table->year('passing_year');
            $table->string('roll_no');
            $table->decimal('total_marks', 8, 2);
            $table->decimal('obtained_marks', 8, 2);
            $table->decimal('percentage', 5, 2);
            $table->string('document_path')->nullable(); // Scanned marksheet
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_academics');
    }
};