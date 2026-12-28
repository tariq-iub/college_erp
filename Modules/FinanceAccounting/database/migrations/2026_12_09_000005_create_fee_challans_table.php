<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_challans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_enrollment_id')->constrained('program_enrollments')->cascadeOnDelete();
            $table->foreignId('journal_entry_id')->nullable()->constrained('journal_entries')->restrictOnDelete();
            $table->foreignId('bank_id')->nullable()->constrained('banks')->restrictOnDelete();
            $table->string('challan_no', 50)->unique();
            $table->date('issue_date');
            $table->date('due_date');
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('fine_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->unsignedBigInteger('ledger_amount')->nullable();
            $table->unsignedTinyInteger('semester_number')->nullable();
            $table->date('deposited_on')->nullable();
            $table->string('deposit_slip_no', 100)->nullable();
            $table->string('fine_waiver_reason')->nullable();
            $table->string('status', 30)->default('unpaid');
            $table->text('remarks')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['bank_id', 'deposit_slip_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_challans');
    }
};
