<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\IdentityAccess\Services\RbacCacheService;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('menus')
            ->whereIn('slug', ['affiliated-programs', 'affiliation-programs'])
            ->orWhere('route_pattern', 'like', 'academics.affiliated-programs.%')
            ->orWhere('route_pattern', 'like', 'affiliation-programs.%')
            ->delete();

        app(RbacCacheService::class)->forgetAll();
    }

    public function down(): void
    {
    }
};
