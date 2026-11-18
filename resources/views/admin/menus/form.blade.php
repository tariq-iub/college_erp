@extends('layouts.app')

@php($editing = $menu->exists)

@section('title', $editing ? 'Edit Menu' : 'New Menu')
@section('page-title', $editing ? 'Edit Menu' : 'New Menu')

@section('content')
<div class="content">
    <x-page-header
        :title="$editing ? 'Edit Sidebar Menu' : 'Create Sidebar Menu'"
        :subtitle="$editing ? 'Update navigation display and route protection settings.' : 'Add a navigation resource for role-based access.'">
        <x-slot:actions>
            <a href="{{ $editing ? route('admin.menus.show', $menu) : route('admin.menus.index') }}" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <form method="POST" action="{{ $editing ? route('admin.menus.update', $menu) : route('admin.menus.store') }}" novalidate>
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="card" style="max-width: 1000px;">
            <div class="card-header">
                <h2 class="fs-17 mb-1">Menu Configuration</h2>
                <p class="text-secondary small mb-0">Visible items appear in the sidebar; route patterns define the protected route family.</p>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Display name <span class="text-danger" aria-hidden="true">*</span></label>
                        <input id="name"
                               name="name"
                               type="text"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $menu->name) }}"
                               required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="slug" class="form-label">Slug <span class="text-danger" aria-hidden="true">*</span></label>
                        <input id="slug"
                               name="slug"
                               type="text"
                               class="form-control @error('slug') is-invalid @enderror"
                               value="{{ old('slug', $menu->slug) }}"
                               placeholder="activity-logs"
                               required>
                        <div class="form-text">Stable identifier using letters, numbers, dashes, or underscores.</div>
                        @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="parent_id" class="form-label">Parent menu</label>
                        <select id="parent_id" name="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
                            <option value="">No parent — top level</option>
                            @foreach ($parents as $parent)
                                <option value="{{ $parent->id }}" @selected((string) old('parent_id', $menu->parent_id) === (string) $parent->id)>
                                    {{ $parent->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('parent_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="icon" class="form-label">Bootstrap Icon Class</label>
                        @php($selectedIcon = old('icon', $menu->icon))
                        <select id="icon" name="icon" class="form-select erp-select2 @error('icon') is-invalid @enderror">
                            <option value="">No Icon</option>
                            @if ($selectedIcon && !in_array($selectedIcon, $icons, true))
                                <option value="{{ $selectedIcon }}" selected>{{ $selectedIcon }}</option>
                            @endif
                            @foreach ($icons as $icon)
                                <option value="{{ $icon }}" @selected($selectedIcon === $icon)>{{ $icon }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Search by icon name or choose No Icon.</div>
                        @error('icon')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="route_name" class="form-label">Route name</label>
                        <input id="route_name"
                               name="route_name"
                               type="text"
                               class="form-control @error('route_name') is-invalid @enderror"
                               value="{{ old('route_name', $menu->route_name) }}"
                               placeholder="admin.users.index">
                        <div class="form-text">Used to generate the sidebar link.</div>
                        @error('route_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="route_pattern" class="form-label">Protected route pattern</label>
                        <input id="route_pattern"
                               name="route_pattern"
                               type="text"
                               class="form-control @error('route_pattern') is-invalid @enderror"
                               value="{{ old('route_pattern', $menu->route_pattern) }}"
                               placeholder="admin.users.*">
                        <div class="form-text">Wildcard pattern matched by authorization middleware.</div>
                        @error('route_pattern')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="sort_order" class="form-label">Sort order <span class="text-danger" aria-hidden="true">*</span></label>
                        <input id="sort_order"
                               name="sort_order"
                               type="number"
                               min="0"
                               class="form-control @error('sort_order') is-invalid @enderror"
                               value="{{ old('sort_order', $menu->sort_order ?? 0) }}"
                               required>
                        @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="is_active" class="form-label">Authorization status <span class="text-danger" aria-hidden="true">*</span></label>
                        <select id="is_active" name="is_active" class="form-select @error('is_active') is-invalid @enderror" required>
                            <option value="1" @selected((string) old('is_active', $menu->is_active ?? true) === '1')>Active</option>
                            <option value="0" @selected((string) old('is_active', $menu->is_active ?? true) === '0')>Inactive</option>
                        </select>
                        @error('is_active')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="is_visible" class="form-label">Sidebar visibility <span class="text-danger" aria-hidden="true">*</span></label>
                        <select id="is_visible" name="is_visible" class="form-select @error('is_visible') is-invalid @enderror" required>
                            <option value="1" @selected((string) old('is_visible', $menu->is_visible ?? true) === '1')>Visible</option>
                            <option value="0" @selected((string) old('is_visible', $menu->is_visible ?? true) === '0')>Hidden</option>
                        </select>
                        @error('is_visible')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="card-footer d-flex flex-wrap justify-content-end gap-2">
                <a href="{{ $editing ? route('admin.menus.show', $menu) : route('admin.menus.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-device-floppy me-2" aria-hidden="true"></i>{{ $editing ? 'Save Changes' : 'Create Menu' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('css')
<link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">
@endpush

@push('js')
<script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const select = $('#icon');
        function renderIcon(option) {
            const container = $('<span class="icon-option"></span>');
            const icon = $('<i class="bi" aria-hidden="true"></i>');
            icon.addClass(option.id || 'bi-dash-circle');
            return container.append(icon, $('<span></span>').text(option.text));
        }
        select.select2({
            width: '100%',
            dropdownCssClass: 'erp-select2-dropdown',
            selectionCssClass: 'form-select erp-select2-selection',
            templateResult: renderIcon,
            templateSelection: renderIcon,
        });
    });
</script>
@endpush
