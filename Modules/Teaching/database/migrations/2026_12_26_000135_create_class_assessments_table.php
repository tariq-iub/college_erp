<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('teaching_classes')->restrictOnDelete();
            $table->string('type', 20);
            $table->string('mode', 10);
            $table->string('title');
            $table->text('instructions')->nullable();
            $table->decimal('total_marks', 6, 2);
            $table->unsignedSmallInteger('duration_minutes')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->boolean('allow_late')->default(false);
            $table->dateTime('opens_at')->nullable();
            $table->dateTime('due_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('marks_released_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_assessments');
    }
};
