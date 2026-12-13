<?php

use Database\Seeders\DataLibraryMenuSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        app(DataLibraryMenuSeeder::class)->run();
        foreach (['ProgramLevel', 'Faculty'] as $model) {
            DB::table('activity_log')
                ->where('subject_type', "Modules\\Academics\\Models\\$model")
                ->update(['subject_type' => "Modules\\DataLibrary\\Models\\$model"]);
        }
    }

    public function down(): void {}
};
