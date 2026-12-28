<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clearance_departments', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->boolean('is_active')->default(true);
            $table->string('checked_by', 20)->nullable();
            $table->timestamps();
        });

        $stamp = ['created_at' => now(), 'updated_at' => now()];
        DB::table('clearance_departments')->insert([
            ['name' => 'Library', 'is_active' => true, 'checked_by' => 'library'] + $stamp,
            ['name' => 'Laboratory', 'is_active' => true, 'checked_by' => null] + $stamp,
            ['name' => 'Examinations Office', 'is_active' => true, 'checked_by' => null] + $stamp,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('clearance_departments');
    }
};
