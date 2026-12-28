<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scholarship_awards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('type_id')->constrained('scholarship_types')->restrictOnDelete();
            $table->unsignedBigInteger('registration_id')->index();
            $table->string('kind', 10);
            $table->unsignedBigInteger('value');
            $table->unsignedTinyInteger('from_semester');
            $table->unsignedTinyInteger('to_semester')->nullable();
            $table->string('note')->nullable();
            $table->string('stop_reason')->nullable();
            $table->string('status', 10)->default('active')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scholarship_awards');
    }
};
