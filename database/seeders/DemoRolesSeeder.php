<?php

namespace Database\Seeders;

use App\Contracts\DemoEmployeeProfile;
use App\Contracts\DemoRoleAccess;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DemoRolesSeeder extends Seeder
{
    private const ACCOUNTS = [
        ['Administrator', 'admin', 'Muhammad Usman Tariq', '0300-7654101', '36302-7654101-1'],
        ['Admission Manager', 'admissions', 'Ayesha Siddiqui', '0321-7654102', '36302-7654102-2'],
        ['Accounts Officer', 'accounts', 'Imran Raza Qureshi', '0333-7654103', '36302-7654103-3'],
        ['Teacher', 'teacher', 'Dr. Kamran Mahmood', '0301-7654104', '36302-7654104-5'],
        ['Student', 'student', 'Hamza Ali Khan', '0312-7654105', '36302-7654105-7'],
        ['Employee', 'employee', 'Bilal Ahmed Chaudhry', '0345-7654106', '36302-7654106-9'],
    ];

    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('DemoRolesSeeder skipped outside local/testing.');
            return;
        }

        $access = app(DemoRoleAccess::class);
        $access->clearCache();
        try {
            DB::transaction(function () use ($access) {
                foreach (self::ACCOUNTS as [$role, $alias, $name, $phone, $cnic]) {
                    $email = $alias.'@campusone.edu.pk';
                    $slug = str($role)->slug()->toString();
                    $existing = User::withTrashed()->where('email', $email)->lockForUpdate()->first();
                    if ($existing && ($existing->trashed() || $existing->name !== $name || ! $existing->is_active)) {
                        throw new RuntimeException("Demo email belongs to another or disabled account: {$email}");
                    }

                    $user = User::updateOrCreate(['email' => $email], [
                        'name' => $name,
                        'is_active' => true,
                        'password' => $existing?->password ?? Hash::make('Password@123'),
                    ]);
                    if (! $user->email_verified_at) {
                        $user->forceFill(['email_verified_at' => now()])->save();
                    }
                    $access->assign($user->id, $slug, $role);

                    if ($slug === 'student') {
                        $user->student()->firstOrCreate([], [
                            'first_name' => 'Hamza Ali', 'last_name' => 'Khan',
                            'father_name' => 'Tariq Mehmood Khan', 'dob' => '2005-03-14',
                            'gender' => 'Male', 'cnic' => $cnic, 'contact_no' => $phone,
                            'email' => $email, 'status' => 'active',
                        ]);
                    } else {
                        app(DemoEmployeeProfile::class)->ensure($user->id, [
                            'employee_code' => 'DEMO-'.strtoupper($alias),
                            'name' => $name, 'email' => $email, 'phone' => $phone,
                            'cnic' => $cnic, 'gender' => $alias === 'admissions' ? 'Female' : 'Male',
                            'status' => 'active',
                        ]);
                    }
                }
            });
        } finally {
            $access->clearCache();
        }
    }
}
