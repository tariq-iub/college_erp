<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_lectures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('teaching_classes')->restrictOnDelete();
            $table->date('held_on');
            $table->string('topic')->nullable();
            $table->string('starts_at', 5);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['class_id', 'held_on', 'starts_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_lectures');
    }
};
