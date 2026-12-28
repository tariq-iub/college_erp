<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_papers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->restrictOnDelete();
            $table->decimal('sessional_total', 6, 2);
            $table->decimal('final_total', 6, 2);
            $table->date('held_on')->nullable();
            $table->string('venue', 100)->nullable();
            $table->string('starts_at', 5)->nullable();
            $table->string('ends_at', 5)->nullable();
            $table->timestamps();
            $table->unique(['exam_id', 'course_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_papers');
    }
};
