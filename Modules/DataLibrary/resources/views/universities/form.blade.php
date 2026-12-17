@extends('layouts.app')

@section('title', $university->exists ? 'Edit University' : 'Add University')
@section('page-title', $university->exists ? 'Edit University' : 'Add University')

@section('content')
<div class="content">
    <x-page-header :title="$university->exists ? 'Edit University' : 'Add University'" />
    @include('partials.alerts')

    <form method="POST" action="{{ $university->exists ? route('universities.update', $university) : route('universities.store') }}" class="card">
        @csrf
        @if($university->exists)
            @method('PUT')
        @endif
        <div class="card-body">
            <div class="row g-3">
                @foreach([
                    'name' => ['University name', 'text', 200],
                    'code' => ['University code', 'text', 50],
                    'website' => ['Website', 'url', 255],
                    'email' => ['Contact email', 'email', 255],
                    'phone' => ['Contact phone', 'tel', 50],
                    'city' => ['City', 'text', 100],
                    'country' => ['Country', 'text', 100],
                ] as $field => [$label, $type, $maxLength])
                    <div class="col-md-6">
                        <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                        <input class="form-control" id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" maxlength="{{ $field === 'phone' ? 12 : $maxLength }}" @if($field === 'phone') data-mask="phone" inputmode="numeric" placeholder="0300-1234567" @endif value="{{ old($field, $university->$field) }}" @required($field === 'name')>
                    </div>
                @endforeach
                <div class="col-md-6">
                    <label class="form-label" for="is_active">Status</label>
                    <select class="form-select" id="is_active" name="is_active">
                        <option value="1" @selected((string) old('is_active', (int) ($university->is_active ?? true)) === '1')>Active</option>
                        <option value="0" @selected((string) old('is_active', (int) ($university->is_active ?? true)) === '0')>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label" for="address">Address</label>
                    <textarea class="form-control" id="address" name="address" maxlength="2000" rows="3">{{ old('address', $university->address) }}</textarea>
                </div>
            </div>
        </div>
        <div class="card-footer d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('universities.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
