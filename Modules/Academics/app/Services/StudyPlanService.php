<?php

namespace Modules\Academics\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\Academics\Models\SessionProgram;
use Modules\IdentityAccess\Services\AuditService;
use RuntimeException;
use Throwable;

/** Whole-plan operations: cloning and locking. */
class StudyPlanService
{
    public function __construct(private AuditService $audit) {}

    /**
     * Copy courses into a plan. Courses that are already in the plan are kept as they are,
     * and courses that are deleted or inactive in the catalog are left out.
     *
     * @return array{copied: int, existing: int, unavailable: int}
     */
    public function clone(int $sourceId, int $targetId, bool $withOutlines): array
    {
        $disk = Storage::disk('local');
        $files = [];

        try {
            return DB::transaction(function () use ($sourceId, $targetId, $withOutlines, $disk, &$files) {
                // A fixed lock order prevents two opposite clones from deadlocking.
                $plans = SessionProgram::whereKey([$sourceId, $targetId])->orderBy('id')->lockForUpdate()->get()->keyBy('id');
                $source = $plans->get($sourceId);
                $target = $plans->get($targetId);
                if (! $source || ! $target || $sourceId === $targetId) $this->fail('source_id', 'Select another study plan to copy from.');
                $this->ensureUnlocked($target);

                $courses = $source->sessionProgramCourses()->with('course')->get();
                if ($courses->isEmpty()) $this->fail('source_id', 'The selected study plan has no courses.');
                $existing = $target->sessionProgramCourses()->get();
                $limit = max($target->semesterCount(), (int) $existing->max('semester_number'));
                $result = ['copied' => 0, 'existing' => 0, 'unavailable' => 0];
                $orders = $existing->groupBy('semester_number')->map->max('sort_order')->all();

                foreach ($courses as $item) {
                    if ($existing->contains('course_id', $item->course_id)) { $result['existing']++; continue; }
                    if (! $item->course || $item->course->trashed() || ! $item->course->is_active) { $result['unavailable']++; continue; }
                    $semester = $item->semester_number;
                    if ($semester > $limit) $this->fail('source_id', "The selected plan uses semester {$semester}, but this program has only {$limit}.");

                    $path = null;
                    if ($withOutlines && $item->outline_attachment && $disk->exists($item->outline_attachment)) {
                        $path = 'study-plan-outlines/'.Str::random(40).'.'.pathinfo($item->outline_attachment, PATHINFO_EXTENSION);
                        $files[] = $path;
                        if (! $disk->copy($item->outline_attachment, $path)) throw new RuntimeException('A course outline could not be copied.');
                    }
                    $orders[$semester] = ($orders[$semester] ?? 0) + 1;
                    $target->sessionProgramCourses()->create([
                        ...$item->only(['course_id', 'semester_number', 'course_category', 'is_mandatory', 'remarks']),
                        'sort_order' => $orders[$semester],
                        'outline_attachment' => $path,
                        'outline_attachment_original_name' => $path ? $item->outline_attachment_original_name : null,
                    ]);
                    $result['copied']++;
                }
                $this->audit->log('study_plan.cloned', 'Study plan cloned.', $target, ['source_id' => $sourceId] + $result);

                return $result;
            });
        } catch (Throwable $exception) {
            $disk->delete($files);
            throw $exception;
        }
    }

    public function lock(int $planId, int $userId): void
    {
        DB::transaction(function () use ($planId, $userId) {
            $plan = SessionProgram::whereKey($planId)->lockForUpdate()->firstOrFail();
            $this->ensureUnlocked($plan);
            if (! $plan->sessionProgramCourses()->exists()) $this->fail('plan', 'Add courses before locking the study plan.');
            $plan->forceFill(['plan_locked_at' => now(), 'plan_locked_by' => $userId])->save();
            $this->audit->log('study_plan.locked', 'Study plan locked.', $plan);
        });
    }

    public function unlock(int $planId): void
    {
        DB::transaction(function () use ($planId) {
            $plan = SessionProgram::whereKey($planId)->lockForUpdate()->firstOrFail();
            if (! $plan->isPlanLocked()) return;
            $plan->forceFill(['plan_locked_at' => null, 'plan_locked_by' => null])->save();
            $this->audit->log('study_plan.unlocked', 'Study plan unlocked.', $plan);
        });
    }

    /** Call with the plan row locked. */
    public function ensureUnlocked(SessionProgram $plan): void
    {
        if ($plan->isPlanLocked()) $this->fail('plan', 'This study plan is locked. Unlock it before changing its courses.');
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
