<x-directory-table title="Affiliation History" :records="$affiliations" record-label="record" class="mb-4">
    <x-slot:tools>
        <a href="{{ route('session-programs.affiliations.create', $sessionProgram) }}" class="btn btn-primary"><i class="ti ti-plus" aria-hidden="true"></i> Add Affiliation Record</a>
    </x-slot:tools>
    <thead>
    <tr>
        <th scope="col">Record</th>
        <th scope="col">Validity</th>
        <th scope="col" class="text-end">Approved Seats</th>
        <th scope="col" class="text-end">Fee Paid</th>
        <th scope="col">Letters</th>
        <th scope="col">Status</th>
        <th scope="col" class="text-end">Created</th>
        <th scope="col" class="text-end">Actions</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($affiliations as $record)
        <tr @class(['table-light' => $record->trashed()])>
            <td>
                <span class="fw-bold">{{ $record::TYPES[$record->type] ?? $record->type }}</span>
                <span class="d-block small text-muted">{{ $record->reference_number ?: 'No reference number' }}</span>
                @if ($record->remarks)<span class="d-block small text-muted text-wrap">{{ $record->remarks }}</span>@endif
            </td>
            <td>{{ $record->valid_from ? format_date($record->valid_from) : '—' }}<span class="d-block small text-muted">{{ $record->valid_until ? 'Until '.format_date($record->valid_until) : 'No end date' }}</span>@if ($record->renewal_due_on)<span class="d-block small text-muted">Renewal due {{ format_date($record->renewal_due_on) }}</span>@endif</td>
            <td class="text-end">{{ $record->approved_seats ? number_format($record->approved_seats) : '—' }}</td>
            <td class="text-end">{{ $record->fee_paid !== null ? format_currency($record->fee_paid) : '—' }}</td>
            <td>
                @forelse ($record->media->sortByDesc('id') as $letter)
                    <a class="d-block" href="{{ $letter->url }}" target="_blank" rel="noopener">{{ $loop->first ? 'View Letter' : 'Earlier Letter' }}</a>
                    <span class="d-block small text-muted">{{ $letter->created_at ? format_date($letter->created_at) : '' }}</span>
                @empty
                    —
                @endforelse
            </td>
            <td>@if ($record->trashed())<x-status-badge label="Deleted" />@else<x-status-badge :active="$record->badge()" :label="Str::headline($record->state())" />@endif</td>
            <td class="text-end">{{ $record->created_at ? format_date($record->created_at) : '—' }}@if ($record->created_at)<span class="d-block small text-muted">{{ format_time($record->created_at) }}</span>@endif</td>
            <td class="text-end">
                <div class="action-group">
                    @if ($record->trashed())
                        <form method="POST" action="{{ route('session-programs.affiliations.restore', [$sessionProgram, $record->id]) }}" data-confirm-restore="Restore this affiliation record?">@csrf<button type="submit" class="action-btn action-success" title="Restore Affiliation Record" aria-label="Restore Affiliation Record"><i class="ti ti-restore" aria-hidden="true"></i></button></form>
                    @else
                        <a href="{{ route('session-programs.affiliations.edit', [$sessionProgram, $record->id]) }}" class="action-btn" title="Edit Affiliation Record" aria-label="Edit Affiliation Record"><i class="ti ti-edit" aria-hidden="true"></i></a>
                        <form method="POST" action="{{ route('session-programs.affiliations.destroy', [$sessionProgram, $record->id]) }}" data-confirm-delete="Move this affiliation record to trash?">@csrf @method('DELETE')<button type="submit" class="action-btn action-danger" title="Delete Affiliation Record" aria-label="Delete Affiliation Record"><i class="ti ti-trash" aria-hidden="true"></i></button></form>
                    @endif
                </div>
            </td>
        </tr>
    @empty
        <x-directory-empty columns="8" title="No Affiliation Records Found" icon="ti-certificate-off" />
    @endforelse
    </tbody>
</x-directory-table>
