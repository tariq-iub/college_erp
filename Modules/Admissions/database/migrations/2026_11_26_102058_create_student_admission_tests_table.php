<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_admission_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->unsignedBigInteger('academic_session_id')->nullable()->index();
            $table->unsignedBigInteger('session_program_id')->nullable()->index();
            $table->string('test_title')->default('Admission Test');
            $table->string('roll_no')->nullable();
            $table->date('test_date')->nullable();
            $table->decimal('obtained_marks', 8, 2)->default(0);
            $table->decimal('total_marks', 8, 2)->default(100);
            $table->decimal('percentage', 5, 2)->default(0);
            $table->enum('status', ['pending', 'passed', 'failed'])->default('pending');
            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('recorded_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_admission_tests');
    }
};
