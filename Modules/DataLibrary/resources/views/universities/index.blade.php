@extends('layouts.app')

@section('title', 'University Listing')
@section('page-title', 'University Listing')

@section('content')
<div class="content">
    <x-page-header title="University Listing" :show-deleted="true">
        <x-slot:actions><a href="{{ route('universities.create') }}" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add University</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')

    <x-directory-table title="University Directory" :records="$universities" record-label="university">
        <x-slot:tools><x-directory-search :action="route('universities.index')" placeholder="Search name, code, or location" /></x-slot:tools>
        <thead><tr><th scope="col">University</th><th scope="col">Code</th><th scope="col">Location</th><th scope="col">Contact</th><th scope="col">Status</th><th scope="col" class="text-end">Created</th><th scope="col" class="text-end">Actions</th></tr></thead>
                <tbody>
                    @forelse($universities as $university)
                        <tr @class(['table-light' => $university->trashed()])>
                            <td>{{ $university->name }} @if($university->website)<a class="d-block small" href="{{ $university->website }}">Website</a>@endif</td>
                            <td>{{ $university->code ?? '—' }}</td>
                            <td>{{ implode(', ', array_filter([$university->city, $university->country])) ?: '—' }}</td>
                            <td>
                                @if($university->email)<a class="d-block" href="mailto:{{ $university->email }}">{{ $university->email }}</a>@endif
                                {{ $university->phone ?? ($university->email ? '' : '—') }}
                            </td>
                            <td>@if($university->trashed()) <x-status-badge label="Deleted" /> @else <x-status-badge :active="$university->is_active" /> @endif</td>
                            <td class="text-end text-nowrap">@if($university->created_at)<span class="d-block">{{ $university->created_at->format(setting('date_format', 'd-m-Y')) }}</span><span class="text-secondary small"><i class="ti ti-clock me-1" aria-hidden="true"></i>{{ $university->created_at->format(setting('time_format', 'H:i')) }}</span>@else<span class="text-secondary">—</span>@endif</td>
                            <td>
                                <div class="action-group">
                                    @if ($university->trashed())
                                        <form method="POST" action="{{ route('universities.restore', $university->id) }}" data-confirm-restore="Restore this university?">@csrf<button type="submit" class="action-btn action-success" title="Restore University" aria-label="Restore {{ $university->name }}"><i class="ti ti-restore" aria-hidden="true"></i></button></form>
                                    @else
                                    <a href="{{ route('universities.edit', $university) }}" class="action-btn" title="Edit University" aria-label="Edit {{ $university->name }}">
                                        <i class="ti ti-edit" aria-hidden="true"></i>
                                    </a>
                                    <form method="POST" action="{{ route('universities.destroy', $university) }}" data-confirm-delete="Delete this university?">
                                        @csrf
                                        @method('DELETE')
                                        <button class="action-btn action-danger" type="submit" title="Delete University" aria-label="Delete {{ $university->name }}">
                                            <i class="ti ti-trash" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
            <x-directory-empty columns="7" title="No Universities Found" icon="ti-building" />
        @endforelse
                </tbody>
    </x-directory-table>
</div>
@endsection
