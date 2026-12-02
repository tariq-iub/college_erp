<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Admissions\Models\Student;

class DemoStudentsSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['DEMO-STUDENT-001', 'Ayesha', 'Khan', 'Ahmed Khan', '2004-04-12', 'Female'],
            ['DEMO-STUDENT-002', 'Ali', 'Raza', 'Hassan Raza', '2003-08-20', 'Male'],
            ['DEMO-STUDENT-003', 'Zainab', 'Malik', 'Imran Malik', '2004-01-15', 'Female'],
        ] as [$cnic, $first, $last, $father, $dob, $gender]) {
            $student = Student::withTrashed()->firstOrCreate(['cnic' => $cnic], [
                'first_name' => $first, 'last_name' => $last, 'father_name' => $father,
                'dob' => $dob, 'gender' => $gender, 'contact_no' => '03000000000',
                'status' => 'active', 'registration_step' => 3,
            ]);

            $student->academics()->firstOrCreate(
                ['degree_level' => 'Intermediate', 'roll_no' => $cnic],
                ['board_university' => 'BISE Lahore', 'passing_year' => 2023, 'total_marks' => 1100, 'obtained_marks' => 880, 'percentage' => 80]
            );

            foreach (['present', 'permanent'] as $type) {
                $student->addresses()->firstOrCreate(['address_type' => $type], ['address_line' => 'Demo address, Lahore']);
            }
        }
    }
}
