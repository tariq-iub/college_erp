<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('institutions', fn (Blueprint $table) => $table->string('code', 50)->nullable()->change());
        if (! Schema::hasColumn('media', 'collection_name')) {
            Schema::table('media', fn (Blueprint $table) => $table->string('collection_name')->default('default')->index());
        }
        DB::table('media')->where('model_type', 'Modules\\DataLibrary\\Models\\Institution')->where('collection_name', 'default')->update(['collection_name' => 'logo']);
        $institutionIds = DB::table('media')->where('model_type', 'Modules\\DataLibrary\\Models\\Institution')->where('collection_name', 'logo')->distinct()->pluck('model_id');
        foreach ($institutionIds as $id) {
            $duplicates = DB::table('media')->where('model_type', 'Modules\\DataLibrary\\Models\\Institution')->where('model_id', $id)->where('collection_name', 'logo')->orderBy('id')->pluck('id')->skip(1);
            if ($duplicates->isNotEmpty()) DB::table('media')->whereIn('id', $duplicates)->update(['collection_name' => 'institution-legacy']);
        }
    }

    public function down(): void
    {
        // Existing null codes and collection assignments must remain intact on rollback.
    }
};
