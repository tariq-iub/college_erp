<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const PERSON = '{{name}}, {{son_daughter}} of {{father_name}}, CNIC {{cnic}},';

    /** Registrations belong to Finance and are kept as plain IDs. */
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

        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('type_id')->constrained('certificate_types')->restrictOnDelete();
            $table->unsignedBigInteger('registration_id')->index();
            $table->string('status', 20)->default('requested')->index();
            $table->string('purpose')->nullable();
            $table->string('number', 30)->nullable()->unique();
            $table->string('title', 100)->nullable();
            $table->text('body')->nullable();
            $table->boolean('is_duplicate')->default(false);
            $table->date('issued_on')->nullable();
            $table->string('reason')->nullable();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('certificate_sequences', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->primary();
            $table->unsignedInteger('next_number');
        });

        Schema::create('clearance_departments', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('clearance_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained('clearance_departments')->restrictOnDelete();
            $table->unsignedBigInteger('registration_id');
            $table->string('remarks')->nullable();
            $table->foreignId('cleared_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['registration_id', 'department_id']);
        });

        $stamp = ['created_at' => now(), 'updated_at' => now()];
        foreach (['Library', 'Laboratory', 'Examinations Office'] as $name) DB::table('clearance_departments')->insert(['name' => $name, 'is_active' => true] + $stamp);
        $types = [
            ['Bonafide Certificate', 'This is to certify that '.self::PERSON.' is a bonafide student of this institute. {{he_she}} is enrolled in {{program}}, session {{session}}, under college roll number {{college_roll_number}}.', false, true, false],
            ['Character Certificate', 'This is to certify that '.self::PERSON.' is or has been a student of {{program}}, session {{session}}, at this institute under college roll number {{college_roll_number}}. To the best of our knowledge, {{he_she_lower}} bears a good moral character.', false, true, false],
            ['Course Completion Certificate', 'This is to certify that '.self::PERSON.' has completed the course of study of {{program}}, session {{session}}, at this institute under registration number {{registration_no}}. The degree is awarded by {{university}}.', true, true, false],
            ['Migration Certificate (NOC)', 'This is to certify that '.self::PERSON.' was enrolled in {{program}}, session {{session}}, under registration number {{registration_no}}. This institute has no objection to {{his_her}} migration to another institution. Nothing is outstanding against {{him_her}}.', false, true, true],
        ];
        foreach ($types as [$name, $body, $completion, $fees, $full]) {
            DB::table('certificate_types')->insert(['name' => $name, 'body' => $body, 'needs_completion' => $completion, 'needs_fee_clearance' => $fees, 'needs_full_clearance' => $full, 'student_can_request' => true, 'is_active' => true] + $stamp);
        }
    }

    public function down(): void
    {
        foreach (['clearance_checks', 'clearance_departments', 'certificate_sequences', 'certificates', 'certificate_types'] as $table) Schema::dropIfExists($table);
    }
};
