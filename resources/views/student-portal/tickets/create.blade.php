@extends('layouts.app')
@section('title','New Support Ticket')
@section('content')
<div class="content"><x-page-header title="New Support Ticket"><x-slot:actions><a class="btn btn-outline-secondary" href="{{ route('student.tickets.index') }}">Back to Tickets</a></x-slot:actions></x-page-header>@include('partials.alerts')<form class="card" method="POST" action="{{ route('student.tickets.store') }}">@csrf<div class="card-header"><h2 class="fs-17 mb-0">Ticket Details</h2></div><div class="card-body"><div class="row g-3"><div class="col-md-6"><label class="form-label" for="category">Category</label><select class="form-select erp-select2" id="category" name="category" required>@foreach(['Finance / Fee','Academics','Admissions','IT / Portal','Other'] as $value)<option @selected(old('category')===$value)>{{ $value }}</option>@endforeach</select></div><div class="col-md-6"><label class="form-label" for="priority">Priority</label><select class="form-select erp-select2" id="priority" name="priority">@foreach(['low','medium','high'] as $value)<option value="{{ $value }}" @selected(old('priority','medium')===$value)>{{ ucfirst($value) }}</option>@endforeach</select></div><div class="col-12"><label class="form-label" for="subject">Subject</label><input class="form-control" id="subject" name="subject" value="{{ old('subject') }}" maxlength="255" required></div><div class="col-12"><label class="form-label" for="description">Description</label><textarea class="form-control" id="description" name="description" rows="5" maxlength="10000" required>{{ old('description') }}</textarea></div></div></div><div class="card-footer"><button class="btn btn-primary" type="submit">Create Ticket</button></div></form></div>
@endsection
@push('css')
<link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">
@endpush
@push('js')
<script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script>
<script>document.addEventListener('DOMContentLoaded', () => $('.erp-select2').select2({width:'100%', selectionCssClass:'form-select erp-select2-selection', dropdownCssClass:'erp-select2-dropdown'}));</script>
@endpush
