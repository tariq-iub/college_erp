<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_code', 50)->unique();
            $table->string('name');
            $table->string('father_name')->nullable();
            $table->string('cnic', 30)->nullable()->unique();
            $table->string('gender', 20)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('email')->unique();
            $table->string('phone', 30)->nullable();
            $table->text('address')->nullable();
            $table->foreignId('designation_id')->nullable()->constrained('designations')->nullOnDelete();
            $table->string('department')->nullable();
            $table->string('qualification')->nullable();
            $table->string('employment_type', 30)->default('permanent'); // permanent, contract, visiting
            $table->date('joining_date')->nullable();
            $table->decimal('basic_salary', 12, 2)->nullable();
            $table->string('status', 30)->default('active'); // active, on_leave, inactive
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};