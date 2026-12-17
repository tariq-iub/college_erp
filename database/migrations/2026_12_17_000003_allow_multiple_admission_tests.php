<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('student_admission_tests')) return;
        $indexes = Schema::getIndexes('student_admission_tests');
        if (collect($indexes)->contains(fn ($index) => $index['name'] === 'student_session_program_test_unique')) {
            if (! collect($indexes)->contains(fn ($index) => $index['name'] === 'student_admission_tests_student_lookup')) {
                Schema::table('student_admission_tests', fn (Blueprint $table) => $table->index('student_id', 'student_admission_tests_student_lookup'));
            }
            Schema::table('student_admission_tests', fn (Blueprint $table) => $table->dropUnique('student_session_program_test_unique'));
        }
    }

    public function down(): void
    {
        // Multiple results may now exist; restoring the old unique constraint would discard data.
    }
};
