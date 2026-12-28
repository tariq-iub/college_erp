<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificate_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->text('body');
            $table->boolean('needs_completion')->default(false);
            $table->boolean('needs_fee_clearance')->default(false);
            $table->boolean('needs_full_clearance')->default(false);
            $table->boolean('student_can_request')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $stamp = ['created_at' => now(), 'updated_at' => now()];
        DB::table('certificate_types')->insert([
            ['name' => 'Bonafide Certificate', 'body' => 'This is to certify that {{name}}, {{son_daughter}} of {{father_name}}, CNIC {{cnic}}, is a bonafide student of this institute. {{he_she}} is enrolled in {{program}}, session {{session}}, under college roll number {{college_roll_number}}.', 'needs_completion' => 0, 'needs_fee_clearance' => 1, 'needs_full_clearance' => 0, 'student_can_request' => 1, 'is_active' => true] + $stamp,
            ['name' => 'Character Certificate', 'body' => 'This is to certify that {{name}}, {{son_daughter}} of {{father_name}}, CNIC {{cnic}}, is or has been a student of {{program}}, session {{session}}, at this institute under college roll number {{college_roll_number}}. To the best of our knowledge, {{he_she_lower}} bears a good moral character.', 'needs_completion' => 0, 'needs_fee_clearance' => 1, 'needs_full_clearance' => 0, 'student_can_request' => 1, 'is_active' => true] + $stamp,
            ['name' => 'Course Completion Certificate', 'body' => 'This is to certify that {{name}}, {{son_daughter}} of {{father_name}}, CNIC {{cnic}}, has completed the course of study of {{program}}, session {{session}}, at this institute under registration number {{registration_no}}. The degree is awarded by {{university}}.', 'needs_completion' => 1, 'needs_fee_clearance' => 1, 'needs_full_clearance' => 0, 'student_can_request' => 1, 'is_active' => true] + $stamp,
            ['name' => 'Migration Certificate (NOC)', 'body' => 'This is to certify that {{name}}, {{son_daughter}} of {{father_name}}, CNIC {{cnic}}, was enrolled in {{program}}, session {{session}}, under registration number {{registration_no}}. This institute has no objection to {{his_her}} migration to another institution. Nothing is outstanding against {{him_her}}.', 'needs_completion' => 0, 'needs_fee_clearance' => 1, 'needs_full_clearance' => 1, 'student_can_request' => 1, 'is_active' => true] + $stamp,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('certificate_types');
    }
};
