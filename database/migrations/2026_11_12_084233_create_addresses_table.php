<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();

            // Entity References (Nullable so one table can handle both Students & Employees)
            $table->foreignId('student_id')
                ->nullable()
                ->constrained('students')
                ->cascadeOnDelete();

            //$table->foreignId('employee_id') ->nullable()->constrained('employees') ->nullOnDelete();
            $table->string('employee_id')->nullable()->constrained('employees')->nullOnDelete();

            // Location reference
            $table->foreignId('id')
                ->nullable()
                ->constrained('mis_cities')
                ->nullOnDelete();

            // Address information
            $table->string('address_type', 30); // e.g., 'present', 'permanent', 'postal'
            $table->string('house_no', 50)->nullable();
            $table->string('street', 100)->nullable();
            $table->string('mohalla', 100)->nullable();
            $table->string('village', 100)->nullable();
            $table->string('postal_code', 20)->nullable();

            $table->text('address_line')->nullable();

            $table->timestamps();

            // Indexes for fast lookups
            $table->index('address_type');
            $table->index(['student_id', 'address_type']);
            $table->index(['employee_id', 'address_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};