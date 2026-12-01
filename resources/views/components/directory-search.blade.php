@props(['action', 'placeholder' => 'Search records'])

<form method="GET" action="{{ $action }}" class="d-flex flex-wrap align-items-center gap-2 ms-auto" role="search">
    {{ $slot }}
    @if (request()->boolean('show_deleted'))<input type="hidden" name="show_deleted" value="1">@endif
    @if (request()->filled('search'))
        <a href="{{ $action }}{{ request()->boolean('show_deleted') ? '?show_deleted=1' : '' }}" class="btn btn-outline-secondary">Clear</a>
    @endif
    <div class="position-relative">
        <label for="directory-search" class="visually-hidden">Search Directory</label>
        <i class="ti ti-search position-absolute top-50 translate-middle-y ms-3 text-secondary" aria-hidden="true"></i>
        <input id="directory-search" type="search" name="search" value="{{ is_string(request('search')) ? request('search') : '' }}" class="form-control ps-5" placeholder="{{ $placeholder }}">
    </div>
    <button type="submit" class="btn btn-primary"><i class="ti ti-search me-2" aria-hidden="true"></i>Search</button>
</form>
