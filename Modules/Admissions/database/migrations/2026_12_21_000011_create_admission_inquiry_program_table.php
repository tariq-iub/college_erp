<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admission_inquiry_program', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_inquiry_id')->constrained('admission_inquiries')->cascadeOnDelete();
            $table->foreignId('program_id')->constrained('programs')->restrictOnDelete();
            $table->unique(['admission_inquiry_id', 'program_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admission_inquiry_program');
    }
};
