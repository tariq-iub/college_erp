<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clearance_departments', fn (Blueprint $table) => $table->string('checked_by', 20)->nullable());
        DB::table('clearance_departments')->where('name', 'Library')->update(['checked_by' => 'library']);
    }

    public function down(): void
    {
        Schema::table('clearance_departments', fn (Blueprint $table) => $table->dropColumn('checked_by'));
    }
};
