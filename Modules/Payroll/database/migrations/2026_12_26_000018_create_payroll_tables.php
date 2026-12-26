<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Employees and ledger postings belong to other modules, so they are kept as plain IDs. */
    public function up(): void
    {
        Schema::create('salary_components', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('kind', 10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Each change of salary is a new row, so that earlier months can still be explained.
        Schema::create('salary_structures', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->date('effective_from');
            $table->unsignedBigInteger('basic');
            $table->json('items');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['employee_id', 'effective_from']);
        });

        Schema::create('payroll_runs', function (Blueprint $table) {
            $table->id();
            $table->date('month')->unique();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedBigInteger('posting_id')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('payroll_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('run_id')->constrained('payroll_runs')->restrictOnDelete();
            $table->boolean('is_deductions')->default(false);
            $table->date('paid_on');
            $table->unsignedBigInteger('bank_id')->nullable();
            $table->string('reference', 100)->nullable();
            $table->unsignedBigInteger('amount');
            $table->unsignedBigInteger('posting_id')->nullable();
            $table->timestamp('reversed_at')->nullable();
            $table->string('reversal_reason')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('payslips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('run_id')->constrained('payroll_runs')->cascadeOnDelete();
            $table->unsignedBigInteger('employee_id')->index();
            $table->string('name');
            $table->string('code', 50);
            $table->string('designation')->nullable();
            $table->unsignedBigInteger('basic');
            $table->json('items');
            $table->decimal('unpaid_days', 4, 1)->default(0);
            $table->unsignedBigInteger('unpaid_amount')->default(0);
            $table->unsignedBigInteger('gross');
            $table->unsignedBigInteger('deductions');
            $table->unsignedBigInteger('net');
            $table->string('remarks')->nullable();
            $table->foreignId('payment_id')->nullable()->constrained('payroll_payments')->restrictOnDelete();
            $table->timestamps();
            $table->unique(['run_id', 'employee_id']);
        });

        foreach (['House Rent Allowance' => 'allowance', 'Medical Allowance' => 'allowance', 'Conveyance Allowance' => 'allowance', 'Income Tax' => 'deduction', 'Provident Fund' => 'deduction', 'EOBI' => 'deduction'] as $name => $kind) {
            DB::table('salary_components')->insert(['name' => $name, 'kind' => $kind, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        foreach (['payslips', 'payroll_payments', 'payroll_runs', 'salary_structures', 'salary_components'] as $table) Schema::dropIfExists($table);
    }
};
