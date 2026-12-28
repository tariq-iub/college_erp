<?php

namespace Tests\Feature;

use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AcademicsUpgradeTest extends TestCase
{
    use RefreshDatabase;

    public function test_fresh_schema_uses_academic_sessions_and_excludes_retired_structure(): void
    {
        $this->seed(MenuSeeder::class);
        foreach (['academic_years', 'academic_cohorts', 'academic_semester_schedules'] as $table) {
            $this->assertFalse(Schema::hasTable($table));
        }
        $this->assertTrue(Schema::hasColumns('academic_sessions', ['code', 'intake_type']));
        $this->assertTrue(Schema::hasColumns('session_programs', [
            'academic_session_id', 'program_id', 'university_id', 'plan_locked_at', 'plan_locked_by',
        ]));
        $this->assertDatabaseHas('menus', ['slug' => 'academic-sessions']);
        $this->assertDatabaseMissing('menus', ['slug' => 'academic-structure']);
    }
}
