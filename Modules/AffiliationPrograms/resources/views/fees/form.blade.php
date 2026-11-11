@extends('layouts.app')
@section('title', 'Fee Template')
@section('page-title', 'Fee Template')
@section('content')
<div class="content">
    <x-page-header :title="$template->exists ? 'Edit Fee Template' : 'Add Fee Template'" />@include('partials.alerts')
    <form class="card" style="max-width:800px" method="POST"
        action="{{ $template->exists ? route('academics.fee-templates.update',$template) : route('academics.fee-templates.store') }}">
        @csrf @if($template->exists) @method('PUT') @endif<div class="card-body">
            <label for="title" class="form-label">Title</label><input id="title" name="title" class="form-control mb-3"
                value="{{ old('title',$template->title) }}" required maxlength="255">
            <label for="remarks" class="form-label">Remarks</label><textarea id="remarks" name="remarks"
                class="form-control mb-3">{{ old('remarks',$template->remarks) }}</textarea>
            <label for="is_active" class="form-label">Status</label><select id="is_active" name="is_active"
                class="form-select mb-3">
                <option value="1" @selected((string)old('is_active',$template->exists ? (int)$template->is_active :
                    1)==='1')>Active</option>
                <option value="0" @selected((string)old('is_active',$template->exists ? (int)$template->is_active :
                    1)==='0')>Inactive</option>
            </select>
        </div>
        <div class="card-footer d-flex flex-wrap gap-2">
            <button class="btn btn-primary">Save</button>
            <a href="{{ route('academics.fee-templates.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
