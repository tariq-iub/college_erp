<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Services\RbacCacheService;

return new class extends Migration {
    public function up(): void {
        Schema::create('banks', function (Blueprint $table) {
            $table->id();
            $table->string('bank_name');
            $table->string('branch_code');
            $table->text('address')->nullable();
            $table->string('account_title');
            $table->string('account_number')->unique();
            $table->boolean('is_collection_account')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
        $finance = Menu::where('slug', 'finance')->first();
        if ($finance) {
            Menu::withTrashed()->firstOrCreate(['slug' => 'banks'], [
                'parent_id' => $finance->id, 'name' => 'Banks', 'route_name' => 'finance.banks.index',
                'route_pattern' => 'finance.banks.*', 'icon' => 'bi-bank', 'sort_order' => 50,
                'is_active' => true, 'is_visible' => true,
            ]);
            app(RbacCacheService::class)->forgetAll();
        }
    }
    public function down(): void { Schema::dropIfExists('banks'); }
};
