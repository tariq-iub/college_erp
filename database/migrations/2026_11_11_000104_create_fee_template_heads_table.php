<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_template_heads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fee_template_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fee_head_id')->constrained()->restrictOnDelete();
            $table->decimal('amount', 12, 2);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_refundable')->default(false);
            $table->boolean('is_optional')->default(false);
            $table->timestamps();
            $table->unique(['fee_template_id', 'fee_head_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_template_heads');
    }
};
