<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('type_id')->constrained('certificate_types')->restrictOnDelete();
            $table->unsignedBigInteger('registration_id')->index();
            $table->string('purpose')->nullable();
            $table->string('number', 30)->nullable()->unique();
            $table->string('title', 100)->nullable();
            $table->text('body')->nullable();
            $table->date('issued_on')->nullable();
            $table->string('reason')->nullable();
            $table->string('status', 20)->default('requested')->index();
            $table->boolean('is_duplicate')->default(false);
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
