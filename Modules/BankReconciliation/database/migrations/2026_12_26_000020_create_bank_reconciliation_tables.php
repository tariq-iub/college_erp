<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\IdentityAccess\Services\RbacCacheService;

return new class extends Migration
{
    /** Banks and transactions belong to Finance. They are kept as plain IDs and keys. */
    public function up(): void
    {
        Schema::create('bank_statements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bank_id');
            $table->date('starts_on');
            $table->date('ends_on');
            $table->decimal('opening_balance', 14, 2);
            $table->decimal('closing_balance', 14, 2);
            $table->timestamp('closed_at')->nullable();
            $table->foreignId('closed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['bank_id', 'starts_on']);
        });

        Schema::create('bank_statement_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('statement_id')->constrained('bank_statements')->cascadeOnDelete();
            $table->date('date');
            $table->string('description');
            $table->string('reference', 100)->nullable();
            $table->decimal('amount', 14, 2);
            $table->string('note')->nullable();
            $table->timestamps();
        });

        // A line can cover several transactions, such as deposits that the bank added up.
        Schema::create('bank_statement_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('line_id')->constrained('bank_statement_lines')->cascadeOnDelete();
            $table->string('transaction_key', 40)->unique();
            $table->boolean('posted_here')->default(false);
            $table->timestamps();
        });

        $finance = Menu::withTrashed()->firstOrCreate(['slug' => 'finance'], ['name' => 'Finance', 'route_name' => 'finance.index', 'route_pattern' => 'finance.index', 'icon' => 'bi-cash-stack', 'sort_order' => 20, 'is_active' => true, 'is_visible' => true]);
        Menu::onlyTrashed()->where('slug', 'bank-reconciliation')->first()?->restore();
        $menu = Menu::updateOrCreate(['slug' => 'bank-reconciliation'], [
            'parent_id' => $finance->id, 'name' => 'Bank Reconciliation', 'route_name' => 'bank-reconciliation.index', 'route_pattern' => 'bank-reconciliation.*',
            'route_parameters' => null, 'icon' => 'bi-check2-square', 'sort_order' => 25, 'is_active' => true, 'is_visible' => true,
        ]);
        Role::whereIn('slug', array_values(array_unique([config('rbac.super_admin_slug'), 'administrator', 'finance-officer'])))->get()->each(fn (Role $role) => $role->menus()->syncWithoutDetaching([$menu->id]));
        app(RbacCacheService::class)->forgetAll();
    }

    public function down(): void
    {
        foreach (['bank_statement_matches', 'bank_statement_lines', 'bank_statements'] as $table) Schema::dropIfExists($table);
        if ($menu = Menu::withTrashed()->where('slug', 'bank-reconciliation')->first()) {
            DB::table('menu_role')->where('menu_id', $menu->id)->delete();
            $menu->forceDelete();
        }
        app(RbacCacheService::class)->forgetAll();
    }
};
