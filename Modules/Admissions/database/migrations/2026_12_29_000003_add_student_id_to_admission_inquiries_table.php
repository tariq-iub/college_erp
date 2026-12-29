<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admission_inquiries', function (Blueprint $table) {
            $table->foreignId('student_id')->nullable()->after('session_id')->constrained('students')->nullOnDelete();
        });

        // Inquiries whose CNIC already belongs to a student have been applied before this link existed.
        $digits = fn (string $column) => "REPLACE(REPLACE($column, '-', ''), ' ', '')";
        DB::statement('UPDATE admission_inquiries SET student_id = (SELECT MIN(students.id) FROM students WHERE '.$digits('students.cnic').' = '.$digits('admission_inquiries.cnic').')');
    }

    public function down(): void
    {
        Schema::table('admission_inquiries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('student_id');
        });
    }
};
