<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ledger_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_registration_id')->nullable()->unique()->constrained('program_enrollments')->restrictOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->enum('type', ['asset', 'income', 'expense', 'liability']);
            $table->boolean('is_system')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $stamp = ['created_at' => now(), 'updated_at' => now()];
        DB::table('ledger_accounts')->insert([
            ['code' => 'FEE-REVENUE', 'name' => 'Fee Revenue', 'type' => 'income', 'is_system' => true, 'is_active' => true] + $stamp,
            ['code' => 'FEE-DISCOUNT', 'name' => 'Fee Discount / Concession', 'type' => 'expense', 'is_system' => true, 'is_active' => true] + $stamp,
            ['code' => 'BANK-CASH', 'name' => 'Bank / Cash Collection', 'type' => 'asset', 'is_system' => true, 'is_active' => true] + $stamp,
            ['code' => 'FEE-FINE', 'name' => 'Late Fine Income', 'type' => 'income', 'is_system' => true, 'is_active' => true] + $stamp,
            ['code' => 'SALARY-EXPENSE', 'name' => 'Salaries', 'type' => 'expense', 'is_system' => true, 'is_active' => true] + $stamp,
            ['code' => 'SALARY-PAYABLE', 'name' => 'Salaries Payable', 'type' => 'liability', 'is_system' => true, 'is_active' => true] + $stamp,
            ['code' => 'PAYROLL-DEDUCTIONS', 'name' => 'Payroll Deductions Payable', 'type' => 'liability', 'is_system' => true, 'is_active' => true] + $stamp,
            ['code' => 'BANK-CHARGES', 'name' => 'Bank Charges', 'type' => 'expense', 'is_system' => true, 'is_active' => true] + $stamp,
            ['code' => 'BANK-PROFIT', 'name' => 'Bank Profit', 'type' => 'income', 'is_system' => true, 'is_active' => true] + $stamp,
            ['code' => 'STUDENT-FINE', 'name' => 'Library and Other Fines', 'type' => 'income', 'is_system' => true, 'is_active' => true] + $stamp,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('ledger_accounts');
    }
};
