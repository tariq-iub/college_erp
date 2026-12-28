<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semester_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained('program_enrollments')->restrictOnDelete();
            $table->unsignedBigInteger('student_semester_id')->index();
            $table->foreignId('fee_challan_id')->nullable()->constrained('fee_challans')->nullOnDelete();
            $table->unsignedTinyInteger('semester_number');
            $table->unsignedBigInteger('amount');
            $table->string('reversal_reason')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reversed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semester_bills');
    }
};
