<?php

namespace Tests\Feature;

use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_respects_the_single_institution_limit(): void
    {
        config(['institution.max_count' => 1]);
        $this->seed(DemoSeeder::class);
        $this->seed(DemoSeeder::class);
        $this->assertDatabaseCount('institutions', 1);
    }

    public function test_demo_seeder_creates_linked_records_and_can_run_twice(): void
    {
        config(['institution.max_count' => 3]);
        DB::table('universities')->insert([
            'name' => 'University of the Punjab', 'code' => 'EXISTING-PU',
            'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->seed(DemoSeeder::class);
        $tables = ['institutions', 'universities', 'program_levels', 'faculties', 'fee_heads', 'fee_templates', 'fee_template_heads', 'programs', 'academic_sessions', 'session_programs', 'students', 'student_academics', 'addresses'];
        $counts = [];
        foreach ($tables as $table) {
            $counts[$table] = DB::table($table)->count();
            $this->assertGreaterThanOrEqual($table === 'institutions' ? 1 : 3, $counts[$table], $table);
        }

        $this->seed(DemoSeeder::class);
        foreach ($tables as $table) {
            $this->assertSame($counts[$table], DB::table($table)->count(), $table);
        }

        $this->assertDatabaseHas('universities', ['name' => 'University of the Punjab', 'code' => 'EXISTING-PU']);
        $this->assertSame(3, DB::table('session_programs')->whereNotNull('university_id')->count());
        $this->assertSame(3, DB::table('programs')->whereNotNull('fee_template_id')->whereNotNull('faculty_id')->count());
    }
}
