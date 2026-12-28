<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clearance_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained('clearance_departments')->restrictOnDelete();
            $table->unsignedBigInteger('registration_id');
            $table->string('remarks')->nullable();
            $table->foreignId('cleared_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['registration_id', 'department_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clearance_checks');
    }
};
