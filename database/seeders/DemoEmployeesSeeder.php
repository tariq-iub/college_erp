<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\DataLibrary\Models\Designation;
use Modules\FacultyHR\Models\Employee;

class DemoEmployeesSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'EMP-001' => ['Assistant Professor', 18, [
                'name' => 'Sana Iqbal',
                'email' => 'sana.iqbal@college.edu.pk',
                'phone' => '+92 300 4587192',
                'department' => 'Computer Science',
                'qualification' => 'PhD in Computer Science',
                'employment_type' => 'permanent',
                'joining_date' => '2019-08-19',
                'basic_salary' => '125000.00',
                'status' => 'active',
            ]],
            'EMP-002' => ['Lecturer', 17, [
                'name' => 'Bilal Hussain',
                'email' => 'bilal.hussain@college.edu.pk',
                'phone' => '+92 321 8374615',
                'department' => 'Mathematics',
                'qualification' => 'MPhil in Mathematics',
                'employment_type' => 'contract',
                'joining_date' => '2022-01-10',
                'basic_salary' => '78000.00',
                'status' => 'on_leave',
            ]],
            'EMP-003' => ['HR Manager', 17, [
                'name' => 'Nadia Farooq',
                'email' => 'nadia.farooq@college.edu.pk',
                'phone' => '+92 333 6492831',
                'department' => 'Administration',
                'qualification' => 'MBA in Human Resource Management',
                'employment_type' => 'permanent',
                'joining_date' => '2020-06-15',
                'basic_salary' => '105000.00',
                'status' => 'active',
            ]],
        ] as $code => [$title, $scale, $employee]) {
            $designation = Designation::orderByDesc('is_active')->orderBy('id')->firstOrCreate(
                ['title' => $title],
                ['scale' => $scale, 'is_active' => true],
            );

            Employee::withTrashed()->firstOrCreate(['employee_code' => $code], [
                ...$employee,
                'designation_id' => $designation->id,
            ]);
        }
    }
}
