<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('academic_sessions', fn (Blueprint $table) => $table->string('intake_type', 20)->nullable()->after('code'));

        // Existing sessions name their intake in free text.
        foreach (['fall', 'spring', 'summer'] as $type) {
            DB::table('academic_sessions')->whereNull('intake_type')->whereRaw('LOWER(name) LIKE ?', ["%{$type}%"])->update(['intake_type' => $type]);
        }
    }

    public function down(): void
    {
        Schema::table('academic_sessions', fn (Blueprint $table) => $table->dropColumn('intake_type'));
    }
};
