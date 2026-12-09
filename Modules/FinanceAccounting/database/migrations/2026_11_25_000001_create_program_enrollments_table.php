<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('session_program_id')->constrained('session_programs')->cascadeOnDelete();
            $table->string('registration_no', 100)->nullable()->unique();
            $table->string('roll_no', 100)->nullable();
            $table->string('college_roll_number', 100);
            $table->date('enrollment_date');
            $table->string('status', 30)->default('active'); // active, completed, dropped, frozen
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['student_id', 'session_program_id'], 'unique_student_session_program');
            $table->unique(['session_program_id', 'roll_no'], 'unique_session_program_roll_no');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_enrollments');
    }
};
