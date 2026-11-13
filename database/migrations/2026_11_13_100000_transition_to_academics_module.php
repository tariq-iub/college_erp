<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\IdentityAccess\Services\RbacCacheService;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('academic_semester_schedules');
        Schema::dropIfExists('academic_cohorts');
        Schema::dropIfExists('academic_years');

        DB::transaction(function () {
            DB::table('menus')
                ->where('slug', 'academic-structure')
                ->orWhere('route_name', 'like', 'academic-structure.%')
                ->orWhere('route_pattern', 'like', 'academic-structure.%')
                ->delete();

            foreach (DB::table('menus')
                ->where('slug', 'affiliation-programs')
                ->orWhere('route_name', 'like', 'affiliation-programs.%')
                ->orWhere('route_pattern', 'like', 'affiliation-programs.%')
                ->get() as $menu) {
                $updates = [];
                foreach (['route_name', 'route_pattern'] as $column) {
                    if (str_starts_with($menu->$column ?? '', 'affiliation-programs.')) {
                        $updates[$column] = 'academics.affiliated-programs.'.substr($menu->$column, strlen('affiliation-programs.'));
                    }
                }

                if ($menu->slug === 'affiliation-programs' &&
                    !DB::table('menus')->where('slug', 'affiliated-programs')->exists()) {
                    $updates['slug'] = 'affiliated-programs';
                    $updates['name'] = 'Affiliated Programs';
                    $parentId = DB::table('menus')->where('slug', 'academics')->whereNull('deleted_at')->value('id');
                    if ($parentId) {
                        $updates['parent_id'] = $parentId;
                    }
                }

                if ($updates) {
                    DB::table('menus')->where('id', $menu->id)->update($updates);
                }
            }

            foreach (DB::table('activity_log')->whereNotNull('subject_type')->distinct()->pluck('subject_type') as $type) {
                if (str_starts_with($type, 'Modules\\AffiliationPrograms\\')) {
                    DB::table('activity_log')->where('subject_type', $type)->update([
                        'subject_type' => 'Modules\\Academics\\'.substr($type, strlen('Modules\\AffiliationPrograms\\')),
                    ]);
                }
            }
        });

        app(RbacCacheService::class)->forgetAll();
    }

    public function down(): void
    {
        // Retired records and their grants can only be recovered from a database backup.
    }
};
