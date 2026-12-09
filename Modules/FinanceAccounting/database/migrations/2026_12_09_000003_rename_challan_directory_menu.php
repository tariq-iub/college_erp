<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\IdentityAccess\Services\RbacCacheService;

return new class extends Migration {
    public function up(): void
    {
        DB::table('menus')->where('slug', 'challans')->where('name', 'Fee Challans')
            ->update(['name' => 'Challan Directory', 'updated_at' => now()]);
        app(RbacCacheService::class)->forgetAll();
    }

    public function down(): void
    {
        DB::table('menus')->where('slug', 'challans')->where('name', 'Challan Directory')
            ->update(['name' => 'Fee Challans', 'updated_at' => now()]);
        app(RbacCacheService::class)->forgetAll();
    }
};
