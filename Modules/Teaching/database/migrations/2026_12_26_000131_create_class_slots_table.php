<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('teaching_classes')->cascadeOnDelete();
            $table->unsignedTinyInteger('weekday');
            $table->string('room', 50)->nullable();
            $table->string('starts_at', 5);
            $table->string('ends_at', 5);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_slots');
    }
};
