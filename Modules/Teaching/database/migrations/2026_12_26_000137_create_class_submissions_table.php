<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained('class_assessments')->restrictOnDelete();
            $table->unsignedBigInteger('course_registration_id')->index();
            $table->json('answers')->nullable();
            $table->text('response')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->decimal('marks', 6, 2)->nullable();
            $table->boolean('is_absent')->default(false);
            $table->dateTime('started_at')->nullable();
            $table->dateTime('submitted_at')->nullable();
            $table->string('remarks', 500)->nullable();
            $table->foreignId('marked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['assessment_id', 'course_registration_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_submissions');
    }
};
