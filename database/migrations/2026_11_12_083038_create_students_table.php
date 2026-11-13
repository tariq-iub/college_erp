<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('father_name');
            $table->string('cnic')->unique(); // 31202-xxxxxxx-x
            $table->string('nationality')->nullable();
            $table->string('domicile')->nullable();
            $table->date('dob');
            $table->enum('gender', ['Male', 'Female', 'Other']);
            $table->string('religion_id')->nullable();
            $table->string('contact_no')->nullable();
            $table->string('email')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('user_id')->nullable(); // Link to users table for login
            $table->enum('is_active', [0, 1])->default(1); // 0: Inactive, 1: Active
            
            // Wizard & Status tracking
            $table->tinyInteger('registration_step')->default(1); // 1: Personal, 2: Academic, 3: Address
            $table->enum('status', ['draft', 'active', 'suspended', 'graduated'])->default('draft');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};