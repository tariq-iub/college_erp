<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliation_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_program_id')->constrained('session_programs')->cascadeOnDelete();
            $table->string('type', 20);
            $table->string('status', 20);
            $table->string('reference_number', 100)->nullable();
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->date('renewal_due_on')->nullable();
            $table->unsignedInteger('approved_seats')->nullable();
            $table->decimal('fee_paid', 12, 2)->nullable();
            $table->text('remarks')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
            $table->index(['session_program_id', 'status', 'valid_from']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliation_records');
    }
};
