<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('curriculum_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('semester_id')->constrained('curriculum_semesters')->restrictOnDelete();
            $table->string('code',50);
            $table->string('title',200);
            $table->decimal('credit_hours',5,2);
            $table->string('type',30);
            $table->decimal('pass_percentage',5,2);
            $table->timestamps();
            $table->unique(['semester_id','code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_courses');
    }
};
