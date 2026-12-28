<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('curriculum_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('curriculum_courses')->restrictOnDelete();
            $table->string('name',100);
            $table->decimal('max_marks',7,2);
            $table->decimal('pass_marks',7,2)->nullable();
            $table->timestamps();
            $table->unique(['course_id','name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_assessments');
    }
};
