<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paper_id')->constrained('exam_papers')->restrictOnDelete();
            $table->unsignedBigInteger('course_registration_id')->index();
            $table->unsignedBigInteger('registration_id')->index();
            $table->decimal('sessional_marks', 6, 2)->nullable();
            $table->decimal('final_marks', 6, 2)->nullable();
            $table->decimal('percentage', 5, 2)->nullable();
            $table->string('grade', 10)->nullable();
            $table->decimal('grade_points', 4, 2)->nullable();
            $table->boolean('is_absent')->default(false);
            $table->boolean('is_passing')->nullable();
            $table->foreignId('entered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['paper_id', 'course_registration_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_results');
    }
};
