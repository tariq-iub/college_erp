<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** An inquiry has no date of birth or gender. The student form still requires both to complete a draft. */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->date('dob')->nullable()->change();
            $table->enum('gender', ['Male', 'Female', 'Other'])->nullable()->change();
        });
    }

    /** Fails while any student has no date of birth or gender; complete those profiles first. */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->date('dob')->nullable(false)->change();
            $table->enum('gender', ['Male', 'Female', 'Other'])->nullable(false)->change();
        });
    }
};
