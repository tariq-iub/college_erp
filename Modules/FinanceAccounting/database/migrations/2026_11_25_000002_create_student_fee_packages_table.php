<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_fee_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_enrollment_id')->constrained('program_enrollments')->cascadeOnDelete();
            $table->foreignId('fee_template_id')->nullable()->constrained('fee_templates')->nullOnDelete();
            $table->decimal('gross_amount', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('net_amount', 12, 2)->default(0);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->string('status', 30)->default('unpaid'); // unpaid, partial, paid
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('student_fee_package_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_fee_package_id')->constrained('student_fee_packages')->cascadeOnDelete();
            $table->foreignId('fee_head_id')->constrained('fee_heads')->restrictOnDelete();
            $table->decimal('amount', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('net_amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_fee_package_items');
        Schema::dropIfExists('student_fee_packages');
    }
};