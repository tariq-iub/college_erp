<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scholarship_postings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('award_id')->constrained('scholarship_awards')->restrictOnDelete();
            $table->unsignedBigInteger('ledger_posting_id');
            $table->unsignedTinyInteger('semester_number');
            $table->unsignedBigInteger('amount');
            $table->string('reversal_reason')->nullable();
            $table->timestamp('reversed_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scholarship_postings');
    }
};
