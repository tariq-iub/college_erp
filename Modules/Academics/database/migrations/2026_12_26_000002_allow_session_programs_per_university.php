<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add first: MySQL needs an index on academic_session_id for its foreign key at all times.
        Schema::table('session_programs', fn (Blueprint $table) => $table->unique(['academic_session_id', 'program_id', 'university_id'], 'session_programs_offering_unique'));
        Schema::table('session_programs', fn (Blueprint $table) => $table->dropUnique(['academic_session_id', 'program_id']));
    }

    public function down(): void
    {
        if (DB::table('session_programs')->groupBy('academic_session_id', 'program_id')->havingRaw('COUNT(*) > 1')->select('program_id')->exists()) {
            throw new RuntimeException('Some programs are offered by several universities in one session, so the old constraint cannot be restored.');
        }

        Schema::table('session_programs', fn (Blueprint $table) => $table->unique(['academic_session_id', 'program_id']));
        Schema::table('session_programs', fn (Blueprint $table) => $table->dropUnique('session_programs_offering_unique'));
    }
};
