<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semester_fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_program_id')->constrained('session_programs')->cascadeOnDelete();
            $table->foreignId('fee_head_id')->constrained('fee_heads')->restrictOnDelete();
            $table->unsignedTinyInteger('semester_number');
            $table->unsignedBigInteger('amount');
            $table->timestamps();
            $table->unique(['session_program_id', 'semester_number', 'fee_head_id'], 'semester_fees_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semester_fees');
    }
};
