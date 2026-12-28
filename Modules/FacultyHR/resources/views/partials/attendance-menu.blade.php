<li class="dropdown">
    <button class="page-control w-auto px-2 gap-1 dropdown-toggle text-nowrap" type="button"
            data-bs-toggle="dropdown" data-bs-boundary="viewport" aria-expanded="false"
            aria-label="Attendance" title="Attendance">
        <i class="ti ti-clock-check" aria-hidden="true"></i>
        <span class="d-none d-md-inline">Attendance</span>
    </button>
    <div class="dropdown-menu dropdown-menu-end shadow">
        <div class="dropdown-header">
            @if($attendance?->check_out)
                Checked Out · {{ format_time($attendance->check_out) }}
            @elseif($attendance?->check_in)
                Checked In · {{ format_time($attendance->check_in) }}
            @else
                Not Checked In
            @endif
        </div>
        <form method="POST" action="{{ route('attendance.self') }}">
            @csrf
            <button class="dropdown-item" name="action" value="in" @disabled($attendance?->check_in)>Check In</button>
            <button class="dropdown-item" name="action" value="out" @disabled(! $attendance?->check_in || $attendance?->check_out)>Check Out</button>
        </form>
    </div>
</li>
