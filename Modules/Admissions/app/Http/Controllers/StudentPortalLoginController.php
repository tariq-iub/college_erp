<?php
namespace Modules\Admissions\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Modules\Admissions\Models\Student;
use Modules\IdentityAccess\Models\Role;

class StudentPortalLoginController extends Controller
{
    public function store(Request $request, Student $student)
    {
        $data = $request->validate(['password' => ['required', 'confirmed', Password::defaults()]]);
        DB::transaction(function () use ($student, $data) {
            $student = Student::whereKey($student->id)->lockForUpdate()->firstOrFail();
            if ($student->user_id) throw ValidationException::withMessages(['password' => 'This student already has a portal account.']);
            if (! filter_var($student->email, FILTER_VALIDATE_EMAIL)) throw ValidationException::withMessages(['password' => 'Add a valid student email address first.']);
            if (User::withTrashed()->where('email', $student->email)->exists()) throw ValidationException::withMessages(['password' => 'An account already uses this email address.']);
            $role = Role::where('slug', 'student')->where('is_active', true)->firstOrFail();
            $user = User::create(['name' => trim($student->first_name.' '.$student->last_name), 'email' => $student->email, 'password' => Hash::make($data['password']), 'is_active' => true]);
            $user->roles()->attach($role);
            $student->user_id = $user->id; $student->save();
        });
        return back()->with('success', 'Student portal login created successfully.');
    }
}
