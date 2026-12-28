<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payslips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('run_id')->constrained('payroll_runs')->cascadeOnDelete();
            $table->unsignedBigInteger('employee_id')->index();
            $table->foreignId('payment_id')->nullable()->constrained('payroll_payments')->restrictOnDelete();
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
            $table->timestamps();
            $table->unique(['run_id', 'employee_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payslips');
    }
};
