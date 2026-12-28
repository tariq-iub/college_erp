<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_program_id')->constrained('session_programs')->restrictOnDelete();
            $table->foreignId('grade_scheme_id')->constrained('grade_schemes')->restrictOnDelete();
            $table->unsignedTinyInteger('semester_number');
            $table->string('kind', 10);
            $table->string('title', 150);
            $table->date('starts_on');
            $table->date('ends_on');
            $table->text('instructions')->nullable();
            $table->date('result_date')->nullable();
            $table->timestamp('slips_released_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['session_program_id', 'semester_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
