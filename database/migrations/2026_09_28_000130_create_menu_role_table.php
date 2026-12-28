<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_role', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained()->cascadeOnDelete();
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['menu_id','role_id']);
            $table->index(['role_id','menu_id']);
        });

        $stamp = ['created_at' => now(), 'updated_at' => now()];
        DB::table('menu_role')->insert([
            ['menu_id' => DB::table('menus')->where('slug', 'my-classes')->value('id'), 'role_id' => DB::table('roles')->where('slug', 'teacher')->value('id')] + $stamp,
            ['menu_id' => DB::table('menus')->where('slug', 'my-payslips')->value('id'), 'role_id' => DB::table('roles')->where('slug', 'teacher')->value('id')] + $stamp,
            ['menu_id' => DB::table('menus')->where('slug', 'my-leave')->value('id'), 'role_id' => DB::table('roles')->where('slug', 'teacher')->value('id')] + $stamp,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_role');
    }
};
