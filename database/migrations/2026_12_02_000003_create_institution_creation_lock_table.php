<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('institution_creation_lock', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();
        });

        DB::table('institution_creation_lock')->insert(['id' => 1]);
    }

    public function down(): void
    {
        Schema::dropIfExists('institution_creation_lock');
    }
};
