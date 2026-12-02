<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('institution_creation_lock')) {
            Schema::create('institution_creation_lock', function (Blueprint $table) {
                $table->unsignedTinyInteger('id')->primary();
            });
        }
        DB::table('institution_creation_lock')->insertOrIgnore(['id' => 1]);
    }

    public function down(): void
    {
        // The lock may have existed before this migration.
    }
};
