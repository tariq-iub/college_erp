<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $library = DB::table('menus')->where('slug', 'data-library')->whereNull('deleted_at')->first();
        if ($library) {
            DB::table('menus')->where('slug', 'designations')->update(['parent_id' => $library->id]);
        }
    }

    public function down(): void
    {
        // Preserve menu grants and administrator changes on rollback.
    }
};
