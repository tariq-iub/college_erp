<?php

namespace App\Services;

use App\Models\Announcement;
use App\Models\AnnouncementRead;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Modules\Admissions\Models\Student;

class AnnouncementService
{
    public function visibleFor(Student $student): Builder
    {
        return Announcement::query()->visibleTo($student);
    }

    public function unreadFor(Student $student): Builder
    {
        return $this->visibleFor($student)->whereDoesntHave('reads', function (Builder $query) use ($student) {
            $query->where('student_id', $student->id)->whereNotNull('read_at');
        });
    }

    public function unreadCount(Student $student): int
    {
        return $this->unreadFor($student)->count();
    }

    public function unreadCountForUser(?User $user): int
    {
        if (! $user || ! $user->hasRole('student')) {
            return 0;
        }

        $student = $user->student()->first();

        return $student ? $this->unreadCount($student) : 0;
    }

    public function markRead(Announcement $announcement, Student $student): AnnouncementRead
    {
        $read = AnnouncementRead::firstOrNew([
            'announcement_id' => $announcement->id,
            'student_id' => $student->id,
        ]);

        if (! $read->exists || $read->read_at === null) {
            $read->read_at = now();
            $read->save();
        }

        return $read;
    }
}
