<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const ACCOUNTS = [
        ['SALARY-EXPENSE', 'Salaries', 'expense'], ['SALARY-PAYABLE', 'Salaries Payable', 'liability'], ['PAYROLL-DEDUCTIONS', 'Payroll Deductions Payable', 'liability'],
        ['BANK-CHARGES', 'Bank Charges', 'expense'], ['BANK-PROFIT', 'Bank Profit', 'income'],
    ];

    public function up(): void
    {
        // Entries that other modules post through a Finance contract. source_id is a payroll run, kept as a plain ID.
        Schema::create('ledger_postings', function (Blueprint $table) {
            $table->id();
            $table->string('purpose', 30);
            $table->unsignedBigInteger('source_id')->nullable()->index();
            $table->foreignId('bank_id')->nullable()->constrained('banks')->restrictOnDelete();
            $table->date('posted_on');
            $table->unsignedBigInteger('amount');
            $table->string('narration');
            $table->string('reference', 100)->nullable();
            $table->foreignId('journal_entry_id')->nullable()->constrained('journal_entries')->restrictOnDelete();
            $table->foreignId('reversal_entry_id')->nullable()->constrained('journal_entries')->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        foreach (self::ACCOUNTS as [$code, $name, $type]) {
            DB::table('ledger_accounts')->insertOrIgnore(['code' => $code, 'name' => $name, 'type' => $type, 'is_system' => true, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        if (DB::table('ledger_postings')->exists()) throw new RuntimeException('Cannot roll back while payroll or bank entries exist.');
        Schema::dropIfExists('ledger_postings');
        // The ledger accounts are kept: posted entries may refer to them.
    }
};
