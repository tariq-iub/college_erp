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
        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->boolean('is_paid')->default(true);
            $table->unsignedSmallInteger('days_per_year')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // is_paid is copied from the type on approval, so that a later change does not alter past payroll.
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->restrictOnDelete();
            $table->foreignId('leave_type_id')->constrained('leave_types')->restrictOnDelete();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->decimal('days', 4, 1);
            $table->string('reason');
            $table->string('status', 20)->default('pending')->index();
            $table->boolean('is_paid')->nullable();
            $table->string('decision_note')->nullable();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['employee_id', 'starts_on']);
        });

        foreach ([['Casual Leave', true, 12], ['Medical Leave', true, 10], ['Unpaid Leave', false, null]] as [$name, $paid, $days]) {
            DB::table('leave_types')->insert(['name' => $name, 'is_paid' => $paid, 'days_per_year' => $days, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
        }

        $hr = Menu::withTrashed()->firstOrCreate(['slug' => 'faculty-hr'], ['name' => 'Faculty and HR', 'icon' => 'bi-person-workspace', 'sort_order' => 25, 'is_active' => true, 'is_visible' => true]);
        $requests = $this->menu('leave-requests', 'Leave Requests', 'leave.requests', 'bi-calendar-x', 35, $hr->id);
        $own = $this->menu('my-leave', 'My Leave', 'leave.my', 'bi-calendar-minus', 14, null);
        Role::whereIn('slug', array_values(array_unique([config('rbac.super_admin_slug'), 'administrator'])))->get()->each(fn (Role $role) => $role->menus()->syncWithoutDetaching([$requests, $own]));
        Role::where('slug', 'teacher')->first()?->menus()->syncWithoutDetaching([$own]);
        app(RbacCacheService::class)->forgetAll();
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
        Schema::dropIfExists('leave_types');
        Menu::withTrashed()->whereIn('slug', ['leave-requests', 'my-leave'])->get()->each(function (Menu $menu) {
            DB::table('menu_role')->where('menu_id', $menu->id)->delete();
            $menu->forceDelete();
        });
        app(RbacCacheService::class)->forgetAll();
    }

    private function menu(string $slug, string $name, string $route, string $icon, int $sort, ?int $parentId): int
    {
        Menu::onlyTrashed()->where('slug', $slug)->first()?->restore();

        return Menu::updateOrCreate(['slug' => $slug], [
            'parent_id' => $parentId, 'name' => $name, 'route_name' => "{$route}.index", 'route_pattern' => "{$route}.*",
            'route_parameters' => null, 'icon' => $icon, 'sort_order' => $sort, 'is_active' => true, 'is_visible' => true,
        ])->id;
    }
};
