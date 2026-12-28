<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prerequisite_course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->string('course_code')->unique();
            $table->string('title');
            $table->unsignedTinyInteger('theory_credits')->default(3);
            $table->unsignedTinyInteger('lab_credits')->default(0);
            $table->unsignedTinyInteger('credit_hours');
            $table->unsignedTinyInteger('contact_hours_theory')->nullable();
            $table->unsignedTinyInteger('contact_hours_lab')->nullable();
            $table->text('description')->nullable();
            $table->text('course_objectives')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
