<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('menus')->where('slug', 'academic-sessions')->update(['name' => 'Sessions', 'sort_order' => 20]);
        DB::table('menus')->where('slug', 'academic-programs')->update(['sort_order' => 40]);
        DB::table('menus')->where('slug', 'session-programs')->update(['name' => 'Affiliated Programs', 'sort_order' => 50]);
    }

    public function down(): void
    {
        // Keep existing menu IDs and administrator-managed access unchanged.
    }
};
