<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\CatalogProgram;
use Modules\Academics\Models\SessionProgram;
use Modules\DataLibrary\Models\Faculty;
use Modules\DataLibrary\Models\FeeTemplate;
use Modules\DataLibrary\Models\ProgramLevel;
use Modules\DataLibrary\Models\University;

class DemoAcademicsSeeder extends Seeder
{
    public function run(): void
    {
        $level = ProgramLevel::withTrashed()->where('name', "Undergraduate / Bachelor's")->firstOrFail();
        $programs = [];
        foreach ([
            ['DEMO-BSCS', 'BS Computer Science', 'Computing', 'Demo Computing Fee Template'],
            ['DEMO-BBA', 'Bachelor of Business Administration', 'Business Administration', 'Demo Business Fee Template'],
            ['DEMO-BSBIO', 'BS Biology', 'Natural Sciences', 'Demo Science Fee Template'],
        ] as [$code, $title, $faculty, $template]) {
            $programs[] = CatalogProgram::withTrashed()->firstOrCreate(['code' => $code], [
                'title' => $title, 'program_level_id' => $level->id,
                'faculty_id' => Faculty::withTrashed()->where('name', $faculty)->firstOrFail()->id,
                'fee_template_id' => FeeTemplate::withTrashed()->where('title', $template)->firstOrFail()->id,
                'duration' => 4, 'duration_unit' => 'year', 'is_active' => true,
            ]);
        }

        foreach ([
            ['DEMO-2025', 'Demo Academic Year 2025', '2025-09-01', '2026-06-30', 'University of the Punjab'],
            ['DEMO-2026', 'Demo Academic Year 2026', '2026-09-01', '2027-06-30', 'The Islamia University of Bahawalpur'],
            ['DEMO-2027', 'Demo Academic Year 2027', '2027-09-01', '2028-06-30', 'University of Karachi'],
        ] as $index => [$code, $name, $start, $end, $university]) {
            $session = AcademicSession::withTrashed()->firstOrCreate(['code' => $code], [
                'name' => $name, 'start_date' => $start, 'end_date' => $end,
                'is_active' => true, 'is_current' => false,
            ]);
            if ($session->trashed()) continue;

            SessionProgram::withTrashed()->firstOrCreate([
                'academic_session_id' => $session->id,
                'program_id' => $programs[$index]->id,
            ], [
                'university_id' => University::withTrashed()->where('name', $university)->firstOrFail()->id,
                'allowed_seats' => 60, 'is_active' => true, 'remarks' => 'Demo offering.',
            ]);
        }
    }
}
