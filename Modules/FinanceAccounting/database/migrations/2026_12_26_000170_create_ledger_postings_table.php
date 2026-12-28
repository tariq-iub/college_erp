<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ledger_postings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('source_id')->nullable()->index();
            $table->foreignId('bank_id')->nullable()->constrained('banks')->restrictOnDelete();
            $table->foreignId('journal_entry_id')->nullable()->constrained('journal_entries')->restrictOnDelete();
            $table->foreignId('reversal_entry_id')->nullable()->constrained('journal_entries')->restrictOnDelete();
            $table->string('purpose', 30);
            $table->date('posted_on');
            $table->unsignedBigInteger('amount');
            $table->string('narration');
            $table->string('reference', 100)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ledger_postings');
    }
};
