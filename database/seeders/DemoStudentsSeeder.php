<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Admissions\Models\Student;

class DemoStudentsSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['35202-4587192-4', 'Ayesha', 'Khan', 'Ahmed Khan', '2004-04-12', 'Female', '0300-4587192', 'ayesha.khan@student.college.edu.pk', 'House 24, Street 7, Gulberg III, Lahore'],
            ['35201-8374615-9', 'Ali', 'Raza', 'Hassan Raza', '2003-08-20', 'Male', '0321-8374615', 'ali.raza@student.college.edu.pk', 'Flat 12, Block B, Satellite Town, Rawalpindi'],
            ['35202-6492831-6', 'Zainab', 'Malik', 'Imran Malik', '2004-01-15', 'Female', '0333-6492831', 'zainab.malik@student.college.edu.pk', 'House 9, Shah Rukn-e-Alam Colony, Multan'],
        ] as [$cnic, $first, $last, $father, $dob, $gender, $contact, $email, $address]) {
            $student = Student::withTrashed()->firstOrCreate(['cnic' => $cnic], [
                'first_name' => $first, 'last_name' => $last, 'father_name' => $father,
                'dob' => $dob, 'gender' => $gender, 'contact_no' => $contact,
                'email' => $email, 'status' => 'active', 'registration_step' => 3,
            ]);

            $student->academics()->firstOrCreate(
                ['degree_level' => 'Intermediate', 'roll_no' => $cnic],
                ['board_university' => 'BISE Lahore', 'passing_year' => 2023, 'total_marks' => 1100, 'obtained_marks' => 880, 'percentage' => 80]
            );

            foreach (['present', 'permanent'] as $type) {
                $student->addresses()->firstOrCreate(['address_type' => $type], ['address_line' => $address]);
            }
        }
    }
}
