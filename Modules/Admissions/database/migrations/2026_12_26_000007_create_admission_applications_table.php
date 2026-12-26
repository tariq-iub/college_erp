<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admission_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->restrictOnDelete();
            $table->foreignId('session_program_id')->constrained('session_programs')->restrictOnDelete();
            $table->foreignId('admission_inquiry_id')->nullable()->constrained('admission_inquiries')->nullOnDelete();
            $table->foreignId('registration_id')->nullable()->constrained('program_enrollments')->nullOnDelete();
            $table->string('status', 20)->default('applied');
            $table->timestamp('offered_at')->nullable();
            $table->date('offer_expires_on')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->string('confirmed_through', 100)->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->string('decision_reason', 1000)->nullable();
            $table->text('remarks')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['status', 'offer_expires_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admission_applications');
    }
};
