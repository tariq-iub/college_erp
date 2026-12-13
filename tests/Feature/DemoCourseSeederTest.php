<?php

namespace Tests\Feature;

use Database\Seeders\DemoCourseSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Academics\Models\Course;
use Tests\TestCase;

class DemoCourseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_adds_courses_idempotently_and_preserves_existing_records(): void
    {
        $this->seed(DemoSeeder::class);
        $this->assertGreaterThanOrEqual(10, Course::count());
        $programming = Course::where('course_code', 'CS-101')->firstOrFail();
        $oop = Course::where('course_code', 'CS-102')->firstOrFail();
        $this->assertSame($programming->id, $oop->prerequisite_course_id);
        $this->assertSame(4, $programming->credit_hours);
        $count = Course::withTrashed()->count();
        $programming->update(['title' => 'Customized Course']);
        $oop->delete();

        $this->seed(DemoCourseSeeder::class);

        $this->assertSame($count, Course::withTrashed()->count());
        $this->assertSame('Customized Course', $programming->fresh()->title);
        $this->assertSoftDeleted('courses', ['id' => $oop->id]);
    }
}
