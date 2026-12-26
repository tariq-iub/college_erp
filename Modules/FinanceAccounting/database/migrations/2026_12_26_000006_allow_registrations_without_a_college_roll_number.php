<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** An applicant is billed before a college roll number is assigned. */
    public function up(): void
    {
        Schema::table('program_enrollments', fn (Blueprint $table) => $table->string('college_roll_number', 100)->nullable()->change());
    }

    public function down(): void
    {
        DB::table('program_enrollments')->whereNull('college_roll_number')->update(['college_roll_number' => '']);
        Schema::table('program_enrollments', fn (Blueprint $table) => $table->string('college_roll_number', 100)->nullable(false)->change());
    }
};
