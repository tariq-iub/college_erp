<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('group');
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
        // Keep historical records and their foreign keys intact, with one current record.
        $id = DB::table('institutions')->whereNull('deleted_at')->orderByDesc('is_active')->orderBy('id')->value('id');
        if ($id !== null) {
            DB::table('institutions')->whereNull('deleted_at')->where('id', '<>', $id)->update(['is_active' => false]);
            DB::table('institutions')->where('id', $id)->update(['is_active' => true]);
        }
    }
    public function down(): void { Schema::dropIfExists('settings'); }
};
