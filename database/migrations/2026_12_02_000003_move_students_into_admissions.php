<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Services\RbacCacheService;

return new class extends Migration
{
    public function up(): void
    {
        $admissions = Menu::withTrashed()->firstOrCreate(['slug' => 'admissions'], [
            'name' => 'Admissions', 'icon' => 'bi-person-lines-fill', 'sort_order' => 18,
            'is_active' => true, 'is_visible' => true,
        ]);
        if (! $admissions->trashed()) {
            Menu::withTrashed()->where('slug', 'students')->update(['parent_id' => $admissions->id]);
        }

        foreach (['Student', 'StudentAcademic', 'StudentAdmissionTest', 'Address'] as $model) {
            $old = "Modules\\Students\\Models\\$model";
            $new = "Modules\\Admissions\\Models\\$model";
            foreach (['media' => ['model_type'], 'activity_log' => ['subject_type', 'causer_type']] as $table => $columns) {
                if (! Schema::hasTable($table)) continue;
                foreach ($columns as $column) {
                    if (Schema::hasColumn($table, $column)) {
                        DB::table($table)->where($column, $old)->update([$column => $new]);
                    }
                }
            }
        }
        app(RbacCacheService::class)->forgetAll();
    }

    public function down(): void
    {
        // Preserve the relocated menu and polymorphic data on rollback.
    }
};
