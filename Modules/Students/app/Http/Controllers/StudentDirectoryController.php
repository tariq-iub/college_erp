<?php

namespace Modules\Students\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Students\Models\Student;

class StudentDirectoryController extends Controller
{
    public function index()
    {
        return view('students::index', [
            'students' => Student::query()->orderBy('first_name')->orderBy('last_name')->orderBy('id')->paginate(20),
        ]);
    }
}
