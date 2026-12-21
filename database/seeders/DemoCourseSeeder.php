<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Academics\Models\Course;

class DemoCourseSeeder extends Seeder
{
    public function run(): void
    {
        // Prerequisites precede their dependants. Existing courses, including
        // soft-deleted ones, are left intact when seed data is run again.
        $courses = [
            ['CS-101', 'Programming Fundamentals', 3, 1, 'Introduction to algorithms, programming, and problem solving.', null],
            ['CS-102', 'Object-Oriented Programming', 3, 1, 'Classes, objects, inheritance, and object-oriented design.', 'CS-101'],
            ['CS-201', 'Data Structures & Algorithms', 3, 1, 'Fundamental data structures, algorithms, and complexity analysis.', 'CS-102'],
            ['CS-202', 'Database Systems', 3, 1, 'Relational data modeling, SQL, and database design.', 'CS-101'],
            ['MATH-101', 'Calculus & Analytical Geometry', 3, 0, 'Limits, differentiation, integration, and analytical geometry.', null],
            ['PHY-101', 'Applied Physics', 3, 1, 'Foundations of mechanics, electricity, and laboratory measurement.', null],
            ['ENG-101', 'English Composition', 3, 0, 'Academic reading, writing, and composition skills.', null],
            ['CS-203', 'Digital Logic Design', 3, 1, 'Boolean algebra, logic circuits, and digital system design.', null],
            ['CS-301', 'Operating Systems', 3, 1, 'Processes, memory management, file systems, and concurrency.', 'CS-201'],
            ['SE-301', 'Software Engineering', 3, 0, 'Software requirements, design, quality assurance, and project practices.', 'CS-102'],
            ['MATH-102', 'Discrete Mathematics', 3, 0, 'Logic, sets, relations, graphs, and discrete structures.', null],
        ];

        $ids = [];
        foreach ($courses as [$code, $title, $theory, $lab, $description, $prerequisite]) {
            $course = Course::withTrashed()->firstOrCreate(
                ['course_code' => $code],
                [
                    'title' => $title,
                    'theory_credits' => $theory,
                    'lab_credits' => $lab,
                    'description' => $description,
                    'is_active' => true,
                    'prerequisite_course_id' => $prerequisite ? $ids[$prerequisite] : null,
                ],
            );
            $ids[$code] = $course->id;
        }
    }
}
