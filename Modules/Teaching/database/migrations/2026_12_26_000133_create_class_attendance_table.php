<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lecture_id')->constrained('class_lectures')->cascadeOnDelete();
            $table->unsignedBigInteger('course_registration_id')->index();
            $table->string('status', 10);
            $table->unique(['lecture_id', 'course_registration_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_attendance');
    }
};
