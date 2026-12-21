<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            if (DB::table('institutions')->where('code', 'DEMO-CITY')->exists()
                && ! DB::table('institutions')->where('code', 'CCS-LHR')->exists()) {
                DB::table('institutions')->where('code', 'DEMO-CITY')->update(['code' => 'CCS-LHR']);
            }

            foreach (['DEMO-PU' => 'PU', 'DEMO-IUB' => 'IUB', 'DEMO-KU' => 'KU'] as $old => $new) {
                if (DB::table('universities')->where('code', $old)->exists()
                    && ! DB::table('universities')->where('code', $new)->exists()) {
                    DB::table('universities')->where('code', $old)->update(['code' => $new]);
                }
            }

            $feeTemplates = [
                'Example fee template' => 'Standard Fee Template',
                'Demo Computing Fee Template' => 'Computing Fee Template',
                'Demo Business Fee Template' => 'Business Administration Fee Template',
                'Demo Science Fee Template' => 'Natural Sciences Fee Template',
            ];
            foreach ($feeTemplates as $old => $new) {
                if (DB::table('fee_templates')->where('title', $old)->exists()
                    && ! DB::table('fee_templates')->where('title', $new)->exists()) {
                    DB::table('fee_templates')->where('title', $old)->update([
                        'title' => $new,
                        'remarks' => $new === 'Standard Fee Template' ? null : 'Undergraduate program fee structure for the 2026 intake.',
                    ]);
                }
            }

            foreach (['DEMO-BSCS' => 'BSCS', 'DEMO-BBA' => 'BBA', 'DEMO-BSBIO' => 'BSBIO'] as $old => $new) {
                if (DB::table('programs')->where('code', $old)->exists()
                    && ! DB::table('programs')->where('code', $new)->exists()) {
                    DB::table('programs')->where('code', $old)->update(['code' => $new]);
                }
            }

            foreach ([
                'DEMO-2025' => ['FALL-2025', 'Fall 2025'],
                'DEMO-2026' => ['FALL-2026', 'Fall 2026'],
                'DEMO-2027' => ['FALL-2027', 'Fall 2027'],
            ] as $old => [$newCode, $newName]) {
                if (DB::table('academic_sessions')->where('code', $old)->exists()
                    && ! DB::table('academic_sessions')->where('code', $newCode)->exists()) {
                    DB::table('academic_sessions')->where('code', $old)->update([
                        'code' => $newCode,
                        'name' => $newName,
                    ]);
                }
            }

            DB::table('session_programs')
                ->where('remarks', 'Demo offering.')
                ->update(['remarks' => 'Regular intake for the academic session.']);

            $students = [
                'DEMO-STUDENT-001' => [
                    'cnic' => '35202-4587192-4',
                    'contact_no' => '0300-4587192',
                    'email' => 'ayesha.khan@student.college.edu.pk',
                    'address' => 'House 24, Street 7, Gulberg III, Lahore',
                ],
                'DEMO-STUDENT-002' => [
                    'cnic' => '35201-8374615-9',
                    'contact_no' => '0321-8374615',
                    'email' => 'ali.raza@student.college.edu.pk',
                    'address' => 'Flat 12, Block B, Satellite Town, Rawalpindi',
                ],
                'DEMO-STUDENT-003' => [
                    'cnic' => '35202-6492831-6',
                    'contact_no' => '0333-6492831',
                    'email' => 'zainab.malik@student.college.edu.pk',
                    'address' => 'House 9, Shah Rukn-e-Alam Colony, Multan',
                ],
            ];
            foreach ($students as $old => $new) {
                $student = DB::table('students')->where('cnic', $old)->first();
                if (! $student || DB::table('students')->where('cnic', $new['cnic'])->exists()) {
                    continue;
                }
                DB::table('students')->where('id', $student->id)->update([
                    'cnic' => $new['cnic'],
                    'contact_no' => $new['contact_no'],
                    'email' => $new['email'],
                ]);
                DB::table('student_academics')
                    ->where('student_id', $student->id)
                    ->where('roll_no', $old)
                    ->update(['roll_no' => $new['cnic']]);
                DB::table('addresses')
                    ->where('student_id', $student->id)
                    ->where('address_line', 'Demo address, Lahore')
                    ->update(['address_line' => $new['address']]);
            }

            $employees = [
                'DEMO-EMP-001' => ['EMP-001', 'sana.iqbal@college.edu.pk', '+92 300 4587192'],
                'DEMO-EMP-002' => ['EMP-002', 'bilal.hussain@college.edu.pk', '+92 321 8374615'],
                'DEMO-EMP-003' => ['EMP-003', 'nadia.farooq@college.edu.pk', '+92 333 6492831'],
            ];
            foreach ($employees as $old => [$newCode, $email, $phone]) {
                $employee = DB::table('employees')->where('employee_code', $old)->first();
                if (! $employee || DB::table('employees')->where('employee_code', $newCode)->exists()) {
                    continue;
                }
                DB::table('employees')->where('id', $employee->id)->update([
                    'employee_code' => $newCode,
                    'email' => $email,
                    'phone' => $phone,
                ]);
            }

            $banks = [
                'DEMO-BANK-HBL-001' => [
                    'account_number' => '0441010045871201',
                    'address' => 'Mehran Institute of Health Sciences, Near IUB Baghdad Campus, Bahawalpur',
                    'account_title' => 'Mehran Institute of Health Sciences',
                ],
                'DEMO-BANK-MEEZAN-001' => [
                    'account_number' => '0237010098374621',
                    'address' => '44 Commercial Market Avenue, Satellite Town, Rawalpindi 46300, Pakistan',
                    'account_title' => 'City College of Science Campus Services Account',
                ],
                'DEMO-BANK-ABL-001' => [
                    'account_number' => '0351010065429184',
                    'address' => '8 College Road, Gulgasht Colony, Multan 60000, Pakistan',
                    'account_title' => 'City College of Science Facilities Account',
                ],
            ];
            foreach ($banks as $old => $new) {
                $bank = DB::table('banks')->where('account_number', $old)->first();
                if (! $bank || DB::table('banks')->where('account_number', $new['account_number'])->exists()) {
                    continue;
                }
                DB::table('banks')->where('id', $bank->id)->update($new);
            }

            $vendors = [
                'DEMO-VND-001' => [
                    'code' => 'VND-001',
                    'name' => 'Al-Noor IT & Computer Supplies',
                    'phone' => '+92 42 35781201',
                    'email' => 'orders@alnooritsupplies.com.pk',
                    'address' => 'Suite 4, 16 Technology Park, Johar Town, Lahore 54782, Pakistan',
                    'ntn_cnic' => '9471023-6',
                ],
                'DEMO-VND-002' => [
                    'code' => 'VND-002',
                    'name' => 'National Stationery & Books',
                    'phone' => '+92 51 5120202',
                    'email' => 'sales@nationalstationery.com.pk',
                    'address' => 'Shop 5, 28 Booksellers Lane, Commercial Market, Rawalpindi 46300, Pakistan',
                    'ntn_cnic' => '3820491-2',
                ],
                'DEMO-VND-003' => [
                    'code' => 'VND-003',
                    'name' => 'Pak Furniture & Maintenance Services',
                    'phone' => '+92 61 6543203',
                    'email' => 'service@pakfurniture.com.pk',
                    'address' => 'Unit 7, 31 Workshop Avenue, Multan Industrial Estate, Multan 60000, Pakistan',
                    'ntn_cnic' => '6140587-5',
                ],
            ];
            foreach ($vendors as $old => $new) {
                $vendor = DB::table('vendors')->where('code', $old)->first();
                if (! $vendor || DB::table('vendors')->where('code', $new['code'])->exists()) {
                    continue;
                }
                DB::table('vendors')->where('id', $vendor->id)->update($new);
            }
        });
    }

    public function down(): void
    {
        // Seeded record IDs and relationships are retained; labels are not reverted.
    }
};
