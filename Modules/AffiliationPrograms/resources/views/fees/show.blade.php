@extends('layouts.app')
@section('title', $template->title)
@section('page-title', 'Fee Template')
@section('content')
<div class="content">
    <x-page-header :title="$template->title">
        <x-slot:actions>
            <a href="{{ route('academics.fee-templates.index') }}" class="btn btn-outline-secondary">Back
            </a>
        </x-slot:actions>
    </x-page-header>@include('partials.alerts')
    @if($template->remarks)<p>{{ $template->remarks }}</p>@endif
    <div class="card">
        <h2 class="card-header">Add Fee Head</h2>
        <form method="POST" action="{{ route('academics.fee-templates.heads.store',$template) }}">
            @csrf
            <div class="card-body">
                <label class="form-label" for="fee_head_id">Fee head</label><select id="fee_head_id" name="fee_head_id"
                    class="form-select mb-2" required>
                    <option value="">Select fee head</option>@foreach($feeHeads as $feeHead)<option
                        value="{{ $feeHead->id }}">{{ $feeHead->title }}</option>@endforeach
                </select>
                <label class="form-label" for="amount">Amount</label><input id="amount" name="amount" type="number"
                    min="0" max="9999999999.99" step="0.01" class="form-control mb-2" required>
                <label class="form-label" for="sort_order">Display order</label><input id="sort_order" name="sort_order"
                    type="number" value="0" class="form-control mb-2" required>
                <label class="form-label" for="is_refundable">Refundable</label><select id="is_refundable"
                    name="is_refundable" class="form-select mb-2">
                    <option value="0">No</option>
                    <option value="1">Yes</option>
                </select>
                <label class="form-label" for="is_optional">Optional</label><select id="is_optional" name="is_optional"
                    class="form-select mb-3">
                    <option value="0">No</option>
                    <option value="1">Yes</option>
                </select>
            </div>
            <div class="card-footer">
                <button class="btn btn-primary">Add Fee Head</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h2 class="card-header">Fee Heads</h2>
        @forelse($template->heads as $head)
        <div class="card-body @unless($loop->last) border-bottom @endunless">
            <h3 class="badge bg-soft-info">{{ $head->feeHead->title }}</h3>
            <div class="row g-2 align-items-center">
                <form id="fee-head-update-{{ $head->id }}" method="POST"
                    action="{{ route('academics.fee-templates.heads.update',[$template,$head]) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="fee_head_id" value="{{ $head->fee_head_id }}">
                </form>
                <div class="col-md-2">
                    <label for="amount_{{ $head->id }}">Amount</label>
                    <input form="fee-head-update-{{ $head->id }}" id="amount_{{ $head->id }}" name="amount"
                        type="number" min="0" max="9999999999.99" step="0.01" class="form-control"
                        value="{{ $head->amount }}" required>
                </div>
                <div class="col-md-2">
                    <label for="order_{{ $head->id }}">Display order</label>
                    <input form="fee-head-update-{{ $head->id }}" id="order_{{ $head->id }}" name="sort_order"
                        type="number" class="form-control" value="{{ $head->sort_order }}" required>
                </div>
                <div class="col-md-2">
                    <label for="refund_{{ $head->id }}">Refundable</label>
                    <select form="fee-head-update-{{ $head->id }}" id="refund_{{ $head->id }}" name="is_refundable"
                        class="form-select">
                        <option value="0" @selected(!$head->is_refundable)>No</option>
                        <option value="1" @selected($head->is_refundable)>Yes</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="optional_{{ $head->id }}">Optional</label>
                    <select form="fee-head-update-{{ $head->id }}" id="optional_{{ $head->id }}" name="is_optional"
                        class="form-select">
                        <option value="0" @selected(!$head->is_optional)>No</option>
                        <option value="1" @selected($head->is_optional)>Yes</option>
                    </select>
                </div>
                <div class="col-md-1 d-flex">
                    <button form="fee-head-update-{{ $head->id }}" class="action-btn action-success w-100"
                        title="Save Fee Head" aria-label="Save Fee Head">
                        <i class="fa fa-save" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="col-md-1 d-flex">
                    <form method="POST" action="{{ route('academics.fee-templates.heads.destroy',[$template,$head]) }}"
                        class="w-100" onsubmit="return confirm('Remove this fee head?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="action-btn action-danger w-100" title="Remove Fee Head"
                            aria-label="Remove {{ $head->feeHead->title }}">
                            <i class="ti ti-trash" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
            <div class="card-body"><p class="mb-0">No fee heads added.</p></div>
        @endforelse
    </div>
</div>
@endsection
