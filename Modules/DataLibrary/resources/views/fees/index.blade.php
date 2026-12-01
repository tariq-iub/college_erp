@extends('layouts.app')
@section('title', 'Fee Templates')
@section('page-title', 'Fee Templates')
@section('content')
<div class="content">
    <x-page-header title="Fee Templates" :show-deleted="true">
        <x-slot:actions><a href="{{ route('academics.fee-templates.create') }}" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Fee
                Template</a></x-slot:actions>
    </x-page-header>@include('partials.alerts')<x-directory-table title="Fee Template Directory" :records="$templates"
        record-label="fee template">
        <x-slot:tools><x-directory-search :action="route('academics.fee-templates.index')" placeholder="Search fee templates" /></x-slot:tools>
        <thead>
            <tr>
                <th scope="col">Title</th>
                <th scope="col">Status</th>
                <th scope="col">Fee Heads</th>
                <th scope="col" class="text-end">Total Amount</th>
                <th scope="col" class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>@forelse($templates as $template)<tr @class(['table-light' => $template->trashed()])>
                <td>@if($template->trashed()) {{ $template->title }} @else <a href="{{ route('academics.fee-templates.show',$template) }}">{{ $template->title }}</a> @endif</td>
                <td>
                    @if($template->trashed()) <x-status-badge label="Deleted" /> @else <x-status-badge :active="$template->is_active" /> @endif
                </td>
                <td>{{ $template->heads_count }}</td>
                <td class="text-end">{{ number_format((float) ($template->total_amount ?? 0), 2) }}</td>
                <td>
                    <div class="action-group">
                        @if($template->trashed())
                        <form method="POST" action="{{ route('academics.fee-templates.restore', $template->id) }}" onsubmit="return confirm('Restore this fee template?')">@csrf<button type="submit" class="action-btn action-success" title="Restore Fee Template" aria-label="Restore {{ $template->title }}"><i class="ti ti-restore" aria-hidden="true"></i></button></form>
                        @else
                        <a href="{{ route('academics.fee-templates.show', $template) }}" class="action-btn"
                            title="View Fee Template" aria-label="View {{ $template->title }}"><i class="ti ti-eye"
                                aria-hidden="true"></i></a>
                        <a href="{{ route('academics.fee-templates.edit', $template) }}" class="action-btn"
                            title="Edit Fee Template" aria-label="Edit {{ $template->title }}"><i class="ti ti-edit"
                                aria-hidden="true"></i></a>
                        <form method="POST" action="{{ route('academics.fee-templates.destroy', $template) }}"
                            onsubmit="return confirm('Delete this template?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn action-danger" title="Delete Fee Template"
                                aria-label="Delete {{ $template->title }}"><i class="ti ti-trash"
                                    aria-hidden="true"></i></button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>@empty
            <x-directory-empty columns="5" title="No Fee Templates Found" icon="ti-receipt" />
            @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection
