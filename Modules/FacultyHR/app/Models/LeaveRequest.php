<?php

namespace Modules\FacultyHR\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    public const STATUSES = ['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'cancelled' => 'Cancelled'];

    protected $fillable = ['employee_id', 'leave_type_id', 'starts_on', 'ends_on', 'days', 'reason', 'status', 'is_paid', 'decision_note', 'requested_by', 'decided_by'];

    protected function casts(): array
    {
        return ['starts_on' => 'date', 'ends_on' => 'date', 'days' => 'float', 'is_paid' => 'boolean'];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class)->withTrashed();
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id');
    }

    public function badge(): ?bool
    {
        return ['approved' => true, 'rejected' => false, 'cancelled' => false][$this->status] ?? null;
    }
}
