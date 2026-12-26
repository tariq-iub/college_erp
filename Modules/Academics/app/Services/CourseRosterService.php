<?php

namespace Modules\Academics\Services;

use Modules\Academics\Contracts\CourseRoster;
use Modules\Academics\Models\Course;
use Modules\Academics\Models\CourseRegistration;
use Modules\Academics\Models\Section;
use Modules\Academics\Models\SessionProgramCourse;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;

class CourseRosterService implements CourseRoster
{
    public function __construct(private RegistrationRoster $registrations) {}

    public function semesterCourses(int $sessionProgramId, int $semester): array
    {
        $planned = SessionProgramCourse::where('session_program_id', $sessionProgramId)->where('semester_number', $semester)->pluck('course_id');
        $registered = array_column($this->registeredCourses($this->registrations->forPrograms([$sessionProgramId])->keys()->all(), null, $semester), 'course_id');

        return $this->courses($planned->merge($registered)->unique()->all());
    }

    public function courses(array $courseIds): array
    {
        return Course::withTrashed()->whereIn('id', $courseIds)->orderBy('course_code')->get()
            ->mapWithKeys(fn (Course $course) => [$course->id => (object) ['id' => $course->id, 'code' => $course->course_code, 'title' => $course->title]])->all();
    }

    public function sections(int $sessionProgramId): array
    {
        return Section::where('session_program_id', $sessionProgramId)->orderBy('name')->pluck('name', 'id')->all();
    }

    public function sectionNames(array $sectionIds): array
    {
        return Section::whereIn('id', $sectionIds)->pluck('name', 'id')->all();
    }

    public function registeredCourses(array $registrationIds, ?int $courseId = null, ?int $semester = null): array
    {
        return CourseRegistration::registered()->with('semester')
            ->when($courseId, fn ($query) => $query->where('course_id', $courseId))
            ->whereHas('semester', fn ($query) => $query->whereIn('registration_id', $registrationIds)->when($semester, fn ($query) => $query->where('semester_number', $semester)))
            ->orderBy('id')->get()->mapWithKeys(fn (CourseRegistration $course) => [$course->id => (object) [
                'id' => $course->id, 'registration_id' => $course->semester->registration_id, 'course_id' => $course->course_id, 'credit_hours' => $course->credit_hours,
                'student_semester_id' => $course->student_semester_id, 'semester_number' => $course->semester->semester_number, 'section_id' => $course->semester->section_id,
                'started_on' => $course->semester->started_on->toDateString(), 'ended_on' => $course->semester->ended_on?->toDateString(),
            ]])->all();
    }
}
