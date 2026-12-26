<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semester_fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_program_id')->constrained('session_programs')->cascadeOnDelete();
            $table->unsignedTinyInteger('semester_number');
            $table->foreignId('fee_head_id')->constrained('fee_heads')->restrictOnDelete();
            $table->unsignedBigInteger('amount');
            $table->timestamps();
            $table->unique(['session_program_id', 'semester_number', 'fee_head_id'], 'semester_fees_unique');
        });

        // Entries posted before semester billing keep a null semester.
        Schema::table('journal_entries', fn (Blueprint $table) => $table->unsignedTinyInteger('semester_number')->nullable());

        Schema::table('fee_challans', function (Blueprint $table) {
            $table->unsignedTinyInteger('semester_number')->nullable();
            $table->date('deposited_on')->nullable();
            $table->foreignId('bank_id')->nullable()->constrained('banks')->restrictOnDelete();
            $table->string('deposit_slip_no', 100)->nullable();
            $table->string('fine_waiver_reason')->nullable();
            $table->unique(['bank_id', 'deposit_slip_no']);
        });

        // student_semester_id is an Academics record, kept as a plain ID.
        Schema::create('semester_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained('program_enrollments')->restrictOnDelete();
            $table->unsignedBigInteger('student_semester_id')->index();
            $table->unsignedTinyInteger('semester_number');
            $table->unsignedBigInteger('amount');
            $table->foreignId('fee_challan_id')->nullable()->constrained('fee_challans')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reversed_at')->nullable();
            $table->string('reversal_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('late_fine_rules', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('days_late')->unique();
            $table->unsignedBigInteger('amount');
            $table->timestamps();
        });

        // The latest row applies; earlier rows are the history.
        Schema::create('fee_clearance_policies', function (Blueprint $table) {
            $table->id();
            $table->string('action', 10);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('fee_clearance_overrides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained('program_enrollments')->restrictOnDelete();
            $table->date('valid_until');
            $table->string('reason', 1000);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
        });

        DB::table('ledger_accounts')->insertOrIgnore(['code' => 'FEE-FINE', 'name' => 'Late Fine Income', 'type' => 'income', 'is_system' => true, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
    }

    public function down(): void
    {
        foreach (['fee_clearance_overrides', 'fee_clearance_policies', 'late_fine_rules', 'semester_bills', 'semester_fees'] as $table) Schema::dropIfExists($table);
        Schema::table('fee_challans', function (Blueprint $table) {
            $table->dropForeign(['bank_id']);
            $table->dropUnique(['bank_id', 'deposit_slip_no']);
            $table->dropColumn(['semester_number', 'deposited_on', 'bank_id', 'deposit_slip_no', 'fine_waiver_reason']);
        });
        Schema::table('journal_entries', fn (Blueprint $table) => $table->dropColumn('semester_number'));
        // The Late Fine Income account is kept: posted entries may refer to it.
    }
};
