<?php

use Database\Seeders\AcademicsMenuSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\IdentityAccess\Models\Menu;

return new class extends Migration {
    public function up(): void
    {
        DB::transaction(function () {
            app(AcademicsMenuSeeder::class)->run();
            $group = Menu::withTrashed()->where('slug', 'manage-programs')->first();
            if (!$group)
                return;

            $parentId = Menu::where('slug', 'academics')->value('id');
            foreach (Menu::withTrashed()->where('parent_id', $group->id)->get() as $child) {
                $child->update(['parent_id' => $parentId]);
            }
            $group->forceDelete();
        });
    }

    public function down(): void {}
};
