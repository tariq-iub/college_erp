<?php

namespace Modules\Teaching\Services;

use App\Contracts\DashboardSource;
use Modules\Academics\Contracts\CourseRoster;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\FacultyHR\Contracts\TeacherDirectory;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;
use Modules\Teaching\Models\TeachingClass;

final class DashboardData implements DashboardSource
{
    public function read(string $panel, int $userId, array $context): array
    {
        $teacher = app(TeacherDirectory::class)->idForUser($userId);
        $today = today()->toDateString();
        $classes = TeachingClass::where('teacher_id', $teacher)->whereNull('closed_at')->during($today, $today)->get();
        $catalog = app(ProgramCatalog::class)->offerings();
        $roster = app(CourseRoster::class);
        $courses = $roster->courses($classes->pluck('course_id')->unique()->all());
        $registrations = app(RegistrationRoster::class)->forPrograms($classes->pluck('session_program_id')->unique()->all())
            ->whereIn('status', ['active', 'completed']);
        $entries = collect($roster->registeredCourses($registrations->keys()->all()))->groupBy('course_id');
        $students = [];
        $rows = [];
        foreach ($classes as $class) {
            $offering = $catalog[$class->session_program_id] ?? null;
            $members = [];
            foreach ($entries[$class->course_id] ?? [] as $course) {
                $registration = $registrations[$course->registration_id];
                if ($registration->session_program_id === $class->session_program_id && $class->includes($course)) {
                    $members[$registration->student_id] = true;
                }
            }
            $students += $members;
            $rows[] = [$offering?->program, $offering?->session, $class->semester_number,
                $courses[$class->course_id]->title ?? '—', count($members)];
        }

        return ['classes' => $rows, 'learners' => count($students), 'assigned' => count($courses),
            'offeringIds' => $classes->pluck('session_program_id')->unique()->values()->all()];
    }
}
