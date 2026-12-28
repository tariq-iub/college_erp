<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained('class_assessments')->cascadeOnDelete();
            $table->text('question');
            $table->unsignedTinyInteger('answer');
            $table->decimal('marks', 5, 2);
            $table->json('options');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_questions');
    }
};
