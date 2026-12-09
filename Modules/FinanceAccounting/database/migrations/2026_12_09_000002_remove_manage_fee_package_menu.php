<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\IdentityAccess\Services\RbacCacheService;

return new class extends Migration {
    public function up(): void
    {
        $ids = DB::table('menus')->where('slug', 'enrollments')->where('route_name', 'enrollments.index')->pluck('id');
        if ($ids->isEmpty()) return;

        DB::table('menu_role')->whereIn('menu_id', $ids)->delete();
        DB::table('menus')->whereIn('id', $ids)->update(['is_active' => false, 'is_visible' => false, 'deleted_at' => now(), 'updated_at' => now()]);
        app(RbacCacheService::class)->forgetAll();
    }

    public function down(): void
    {
        // Removed menu grants cannot be reconstructed safely.
    }
};
