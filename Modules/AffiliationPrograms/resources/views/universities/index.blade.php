@extends('layouts.app')

@section('title', 'University Listing')
@section('page-title', 'University Listing')

@section('content')
<div class="content">
    <x-page-header title="University Listing">
        <x-slot:actions><a href="{{ route('universities.create') }}" class="btn btn-primary">Add University</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')

    <x-directory-table title="University Directory" :records="$universities" record-label="university">
        <thead><tr><th scope="col">University</th><th scope="col">Code</th><th scope="col">Location</th><th scope="col">Contact</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th></tr></thead>
                <tbody>
                    @forelse($universities as $university)
                        <tr>
                            <td>{{ $university->name }} @if($university->website)<a class="d-block small" href="{{ $university->website }}">Website</a>@endif</td>
                            <td>{{ $university->code ?? '—' }}</td>
                            <td>{{ implode(', ', array_filter([$university->city, $university->country])) ?: '—' }}</td>
                            <td>
                                @if($university->email)<a class="d-block" href="mailto:{{ $university->email }}">{{ $university->email }}</a>@endif
                                {{ $university->phone ?? ($university->email ? '' : '—') }}
                            </td>
                            <td><x-status-badge :active="$university->is_active" /></td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('universities.edit', $university) }}" class="action-btn" title="Edit University" aria-label="Edit {{ $university->name }}">
                                        <i class="ti ti-edit" aria-hidden="true"></i>
                                    </a>
                                    <form method="POST" action="{{ route('universities.destroy', $university) }}" onsubmit="return confirm('Delete this university?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="action-btn action-danger" type="submit" title="Delete University" aria-label="Delete {{ $university->name }}">
                                            <i class="ti ti-trash" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
            <x-directory-empty columns="6" title="No Universities Found" icon="ti-building" />
        @endforelse
                </tbody>
    </x-directory-table>
</div>
@endsection
