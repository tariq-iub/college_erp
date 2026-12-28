<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bank_statement_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('line_id')->constrained('bank_statement_lines')->cascadeOnDelete();
            $table->string('transaction_key', 40)->unique();
            $table->boolean('posted_here')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bank_statement_matches');
    }
};
