<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->string('disk', 50)->default('media')->after('model_id');
        });
    }

    public function down(): void
    {
        if (DB::table('media')->where('disk', '!=', 'media')->exists()) {
            throw new RuntimeException('Private media files exist. Dropping the disk column would lose track of them.');
        }

        Schema::table('media', fn (Blueprint $table) => $table->dropColumn('disk'));
    }
};
