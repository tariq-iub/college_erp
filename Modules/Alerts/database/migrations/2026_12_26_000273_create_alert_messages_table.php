<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alert_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('alert_batches')->restrictOnDelete();
            $table->unsignedBigInteger('registration_id')->index();
            $table->string('name');
            $table->string('phone', 20);
            $table->text('body');
            $table->json('variables');
            $table->string('reference', 100)->nullable();
            $table->string('error')->nullable();
            $table->string('status', 10)->default('pending');
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
            $table->index(['batch_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alert_messages');
    }
};
