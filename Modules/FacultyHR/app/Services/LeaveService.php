<?php

namespace Modules\FacultyHR\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\FacultyHR\Models\Employee;
use Modules\FacultyHR\Models\LeaveRequest;
use Modules\FacultyHR\Models\LeaveType;
use Modules\IdentityAccess\Services\AuditService;

/**
 * Staff leave. Every calendar day counts, as in payroll, and one request stays within one year.
 *
 * The employee is locked before each change, so that two requests cannot use the same days.
 */
class LeaveService
{
    public function __construct(private AuditService $audit) {}

    /** @param  array{leave_type_id: int, starts_on: string, ends_on: string, half_day: bool, reason: string}  $data */
    public function request(int $employeeId, array $data, int $userId): LeaveRequest
    {
        return DB::transaction(function () use ($employeeId, $data, $userId) {
            $employee = Employee::whereKey($employeeId)->lockForUpdate()->firstOrFail();
            if ($employee->status === 'inactive') $this->fail('employee_id', 'This employee is inactive.');
            $type = LeaveType::where('is_active', true)->find($data['leave_type_id']) ?? $this->fail('leave_type_id', 'Select an active leave type.');
            [$from, $to] = [Carbon::parse($data['starts_on']), Carbon::parse($data['ends_on'])];
            if ($from->year !== $to->year) $this->fail('ends_on', 'Send a separate request for each year.');
            if ($data['half_day'] && ! $from->equalTo($to)) $this->fail('half_day', 'Half-day leave is for one day only.');
            if (LeaveRequest::where('employee_id', $employeeId)->whereIn('status', ['pending', 'approved'])->whereDate('starts_on', '<=', $to)->whereDate('ends_on', '>=', $from)->exists()) $this->fail('starts_on', 'There is already a leave request for these dates.');
            $days = $data['half_day'] ? 0.5 : $from->diffInDays($to) + 1;
            $this->checkBalance($type, $employeeId, $from->year, $days, ['pending', 'approved']);

            return LeaveRequest::create(['employee_id' => $employeeId, 'leave_type_id' => $type->id, 'starts_on' => $from, 'ends_on' => $to, 'days' => $days, 'reason' => $data['reason'], 'status' => 'pending', 'requested_by' => $userId]);
        });
    }

    public function approve(int $requestId, int $userId): void
    {
        DB::transaction(function () use ($requestId, $userId) {
            $request = $this->lock($requestId, ['pending']);
            if ($request->employee->user_id === $userId) $this->fail('leave', 'You cannot decide your own leave. Ask another person with access.');
            $this->checkBalance($request->type, $request->employee_id, $request->starts_on->year, $request->days, ['approved']);
            $request->update(['status' => 'approved', 'is_paid' => $request->type->is_paid, 'decided_by' => $userId]);
            $this->audit->log('leave.approved', 'Leave approved.', $request, ['employee' => $request->employee->employee_code, 'from' => $request->starts_on->toDateString(), 'to' => $request->ends_on->toDateString()]);
        });
    }

    /** Reject a pending request, or withdraw leave that was approved. */
    public function refuse(int $requestId, string $note, int $userId): void
    {
        DB::transaction(function () use ($requestId, $note, $userId) {
            $request = $this->lock($requestId, ['pending', 'approved']);
            if ($request->employee->user_id === $userId) $this->fail('leave', 'You cannot decide your own leave. Ask another person with access.');
            $request->update(['status' => $request->status === 'pending' ? 'rejected' : 'cancelled', 'decision_note' => $note, 'decided_by' => $userId]);
            $this->audit->log('leave.'.$request->status, 'Leave '.$request->status.'.', $request, ['employee' => $request->employee->employee_code, 'reason' => $note]);
        });
    }

    /** An employee takes back a request that is not decided yet. */
    public function cancelOwn(int $requestId, int $employeeId): void
    {
        DB::transaction(function () use ($requestId, $employeeId) {
            $request = $this->lock($requestId, ['pending']);
            abort_if($request->employee_id !== $employeeId, 404);
            $request->update(['status' => 'cancelled']);
        });
    }

    /**
     * Approved days used and days left for each active type in a year. "left" is null without a limit.
     *
     * @return array<int, object{name: string, is_paid: bool, used: float, left: ?float}>
     */
    public function balances(int $employeeId, int $year): array
    {
        $used = LeaveRequest::where('employee_id', $employeeId)->where('status', 'approved')->whereYear('starts_on', $year)->groupBy('leave_type_id')->selectRaw('leave_type_id, SUM(days) AS total')->pluck('total', 'leave_type_id');

        return LeaveType::where('is_active', true)->orderBy('name')->get()->map(fn ($type) => (object) ['name' => $type->name, 'is_paid' => $type->is_paid, 'used' => (float) ($used[$type->id] ?? 0), 'left' => $type->days_per_year === null ? null : max(0, $type->days_per_year - (float) ($used[$type->id] ?? 0))])->all();
    }

    private function checkBalance(LeaveType $type, int $employeeId, int $year, float $days, array $statuses): void
    {
        if ($type->days_per_year === null) return;
        $left = $type->days_per_year - (float) LeaveRequest::where('employee_id', $employeeId)->where('leave_type_id', $type->id)->whereIn('status', $statuses)->whereYear('starts_on', $year)->sum('days');
        if ($days > $left) $this->fail('leave_type_id', "Only {$left} days of {$type->name} are left in {$year}, and this needs {$days}.");
    }

    private function lock(int $requestId, array $statuses): LeaveRequest
    {
        Employee::withTrashed()->whereIn('id', LeaveRequest::whereKey($requestId)->select('employee_id'))->lockForUpdate()->firstOrFail();
        $request = LeaveRequest::with(['employee', 'type'])->whereKey($requestId)->lockForUpdate()->firstOrFail();
        if (! in_array($request->status, $statuses, true)) $this->fail('leave', 'This request is already decided.');

        return $request;
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
