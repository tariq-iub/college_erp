<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('library_loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('copy_id')->constrained('library_copies')->restrictOnDelete();
            $table->unsignedBigInteger('borrower_id');
            $table->unsignedBigInteger('ledger_posting_id')->nullable();
            $table->string('borrower_type', 10);
            $table->date('issued_on');
            $table->date('due_on')->index();
            $table->unsignedSmallInteger('renewals')->default(0);
            $table->unsignedInteger('fine_per_day')->default(0);
            $table->date('closed_on')->nullable()->index();
            $table->string('outcome', 10)->nullable();
            $table->unsignedBigInteger('charge')->default(0);
            $table->string('note')->nullable();
            $table->timestamp('charge_reversed_at')->nullable();
            $table->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('closed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['borrower_type', 'borrower_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('library_loans');
    }
};
