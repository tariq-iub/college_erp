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
    public function up(): void
    {
        Schema::create('scholarship_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('kind', 10);
            $table->unsignedBigInteger('value');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Registrations and ledger postings belong to Finance, so their IDs carry no foreign key here.
        Schema::create('scholarship_awards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('type_id')->constrained('scholarship_types')->restrictOnDelete();
            $table->unsignedBigInteger('registration_id')->index();
            // Copied from the type, so that a later change does not alter awards already made.
            $table->string('kind', 10);
            $table->unsignedBigInteger('value');
            $table->unsignedTinyInteger('from_semester');
            $table->unsignedTinyInteger('to_semester')->nullable();
            $table->string('note')->nullable();
            $table->string('status', 10)->default('active')->index();
            $table->string('stop_reason')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('scholarship_postings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('award_id')->constrained('scholarship_awards')->restrictOnDelete();
            $table->unsignedTinyInteger('semester_number');
            $table->unsignedBigInteger('amount');
            $table->unsignedBigInteger('ledger_posting_id');
            $table->timestamp('reversed_at')->nullable();
            $table->string('reversal_reason')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        $finance = Menu::withTrashed()->firstOrCreate(['slug' => 'finance'], ['name' => 'Finance', 'route_name' => 'finance.index', 'route_pattern' => 'finance.index', 'icon' => 'bi-cash-stack', 'sort_order' => 20, 'is_active' => true, 'is_visible' => true]);
        $menus = [
            $this->menu('scholarships', 'Scholarships', 'scholarships.awards', 'bi-award', 46, $finance->id),
            $this->menu('scholarship-posting', 'Post Scholarships', 'scholarships.posting', 'bi-journal-check', 47, $finance->id),
        ];
        Role::whereIn('slug', array_values(array_unique([config('rbac.super_admin_slug'), 'administrator'])))->get()->each(fn (Role $role) => $role->menus()->syncWithoutDetaching($menus));
        app(RbacCacheService::class)->forgetAll();
    }

    public function down(): void
    {
        if (DB::table('scholarship_postings')->whereNull('reversed_at')->exists()) throw new RuntimeException('Cannot roll back while scholarships are on the ledger.');
        Schema::dropIfExists('scholarship_postings');
        Schema::dropIfExists('scholarship_awards');
        Schema::dropIfExists('scholarship_types');
        Menu::withTrashed()->whereIn('slug', ['scholarships', 'scholarship-posting'])->get()->each(function (Menu $menu) {
            DB::table('menu_role')->where('menu_id', $menu->id)->delete();
            $menu->forceDelete();
        });
        app(RbacCacheService::class)->forgetAll();
    }

    private function menu(string $slug, string $name, string $route, string $icon, int $sort, int $parentId): int
    {
        Menu::onlyTrashed()->where('slug', $slug)->first()?->restore();

        return Menu::updateOrCreate(['slug' => $slug], [
            'parent_id' => $parentId, 'name' => $name, 'route_name' => "{$route}.index", 'route_pattern' => "{$route}.*",
            'route_parameters' => null, 'icon' => $icon, 'sort_order' => $sort, 'is_active' => true, 'is_visible' => true,
        ])->id;
    }
};
