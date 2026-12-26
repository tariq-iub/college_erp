<?php

namespace Modules\Teaching\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\IdentityAccess\Services\AuditService;
use Modules\Teaching\Models\ClassAttendance;
use Modules\Teaching\Models\ClassLecture;

class AttendanceBook
{
    public function __construct(private ClassService $classes, private AuditService $audit) {}

    /**
     * Record a lecture and its attendance, or correct one.
     *
     * @param  array{held_on: string, starts_at: string, topic: ?string}  $data
     * @param  array<int, string>  $statuses  Keyed by course registration ID.
     */
    public function save(int $classId, ?int $lectureId, array $data, array $statuses, int $userId): void
    {
        DB::transaction(function () use ($classId, $lectureId, $data, $statuses, $userId) {
            $class = $this->classes->lockOpen($classId);
            $lecture = $lectureId ? $class->lectures()->findOrFail($lectureId) : new ClassLecture(['class_id' => $classId, 'created_by' => $userId]);
            if ($data['held_on'] < $class->starts_on->toDateString() || $data['held_on'] > min($class->ends_on->toDateString(), today()->toDateString())) {
                $this->fail('held_on', 'The date must be within the class dates and cannot be in the future.');
            }
            if ($class->lectures()->whereDate('held_on', $data['held_on'])->where('starts_at', $data['starts_at'])->when($lectureId, fn ($query) => $query->whereKeyNot($lectureId))->exists()) {
                $this->fail('starts_at', 'A lecture at this date and time is already recorded.');
            }
            $students = $this->classes->students($class);
            if ($students->isEmpty() && ! $lectureId) $this->fail('attendance', 'This class has no students yet.');
            if (array_diff_key($statuses, $students->all()) || $students->diffKeys($statuses)->isNotEmpty()) {
                $this->fail('attendance', 'The students of this class have changed. Reload the page and try again.');
            }

            $lecture->fill($data)->save();
            $old = $lecture->attendance()->pluck('status', 'course_registration_id')->all();
            $changed = array_filter($statuses, fn ($status, $id) => ($old[$id] ?? null) !== $status, ARRAY_FILTER_USE_BOTH);
            // Attendance of students who have since left the class is kept.
            ClassAttendance::where('lecture_id', $lecture->id)->whereIn('course_registration_id', array_keys($changed))->delete();
            ClassAttendance::insert(array_map(fn ($status, $id) => ['lecture_id' => $lecture->id, 'course_registration_id' => $id, 'status' => $status], $changed, array_keys($changed)));
            if ($lectureId) $this->audit->log('lecture.corrected', 'Lecture attendance corrected.', $lecture, ['old' => array_intersect_key($old, $changed), 'new' => $changed]);
        });
    }

    public function delete(int $classId, int $lectureId): void
    {
        DB::transaction(function () use ($classId, $lectureId) {
            $class = $this->classes->lockOpen($classId);
            $lecture = $class->lectures()->findOrFail($lectureId);
            $this->audit->log('lecture.deleted', 'Lecture deleted.', $lecture, ['held_on' => $lecture->held_on->toDateString(), 'attendance' => $lecture->attendance()->pluck('status', 'course_registration_id')->all()]);
            $lecture->delete();
        });
    }

    /**
     * Attendance by course registration ID. Late counts as attended, and leave is not counted at all.
     *
     * @param  array<int, int>  $classIds
     * @return array<int, object{held: int, attended: int, percent: ?int}>
     */
    public function summary(array $classIds, ?int $courseRegistrationId = null): array
    {
        return ClassAttendance::join('class_lectures as l', 'l.id', '=', 'class_attendance.lecture_id')->whereIn('l.class_id', $classIds)
            ->when($courseRegistrationId, fn ($query, $id) => $query->where('course_registration_id', $id))
            ->groupBy('course_registration_id')
            ->selectRaw("course_registration_id, SUM(CASE WHEN status <> 'leave' THEN 1 ELSE 0 END) AS held, SUM(CASE WHEN status IN ('present', 'late') THEN 1 ELSE 0 END) AS attended")
            ->get()->mapWithKeys(fn ($row) => [$row->course_registration_id => (object) [
                'held' => (int) $row->held, 'attended' => (int) $row->attended, 'percent' => $row->held > 0 ? (int) round($row->attended * 100 / $row->held) : null,
            ]])->all();
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
