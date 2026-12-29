<?php

namespace Modules\Teaching\Services;

use App\Contracts\DashboardSource;
use Modules\Academics\Contracts\CourseRoster;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\FacultyHR\Contracts\TeacherDirectory;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;
use Modules\Teaching\Models\ClassAttendance;
use Modules\Teaching\Models\TeachingClass;

final class DashboardData implements DashboardSource
{
    public function read(string $panel, int $userId, array $context): array
    {
        if ($panel === 'attendance') {
            return ['daily' => $this->attendance($userId, $context)];
        }
        $teacher = app(TeacherDirectory::class)->idForUser($userId);
        $today = today()->toDateString();
        if ($panel === 'schedule') {
            return ['schedule' => $this->schedule($teacher, $today)];
        }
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

    /** Today's periods of a teacher's open classes, in time order. */
    private function schedule(?int $teacher, string $today): array
    {
        $classes = TeachingClass::where('teacher_id', $teacher)->whereNull('closed_at')->during($today, $today)
            ->with(['slots' => fn ($query) => $query->where('weekday', today()->isoWeekday()), 'lectures' => fn ($query) => $query->whereDate('held_on', $today)])->get();
        $details = app(ClassService::class)->describe($classes);

        return $classes->flatMap(fn ($class) => $class->slots->map(fn ($slot) => [
            'class' => $class->id, 'from' => $slot->starts_at, 'to' => $slot->ends_at, 'room' => $slot->room,
            'code' => $details[$class->id]->code, 'title' => $details[$class->id]->title,
            'group' => $details[$class->id]->program.' · '.$details[$class->id]->group,
            'lecture' => $class->lectures->firstWhere('starts_at', $slot->starts_at)?->id,
        ]))->sortBy('from')->values()->all();
    }

    /** Lecture attendance by day: every class, a teacher's classes, or one student's own records. */
    private function attendance(int $userId, array $context): array
    {
        $query = ClassAttendance::join('class_lectures as l', 'l.id', '=', 'class_attendance.lecture_id')
            ->whereDate('l.held_on', '>=', $context['from'])->whereDate('l.held_on', '<=', $context['to']);
        if ($context['scope'] === 'teacher') {
            $query->whereIn('l.class_id', TeachingClass::where('teacher_id', app(TeacherDirectory::class)->idForUser($userId))->select('id'));
        } elseif ($context['scope'] === 'student') {
            $query->whereIn('course_registration_id', app(ClassService::class)->forStudent($userId)->pluck('course_registration_id'));
        }
        $counts = array_map(fn ($status) => "sum(case when class_attendance.status = '$status' then 1 else 0 end) as total_$status", array_keys(ClassAttendance::STATUSES));

        return $query->selectRaw('date(l.held_on) as day, '.implode(', ', $counts))->groupByRaw('date(l.held_on)')->toBase()->get()
            ->mapWithKeys(fn ($row) => [$row->day => ['present' => (int) $row->total_present, 'late' => (int) $row->total_late, 'absent' => (int) $row->total_absent, 'leave' => (int) $row->total_leave]])->all();
    }
}
