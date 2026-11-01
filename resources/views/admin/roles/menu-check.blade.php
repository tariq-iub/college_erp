@php
    $assigned = $role->menus->contains('id', $item['id']);
    $pattern = $item['route_pattern'] ?? $item['route_name'] ?? null;
@endphp

<label class="menu-check-row d-block" style="--tree-depth: {{ min($depth, 5) }};" for="menu-{{ $item['id'] }}">
    <span class="form-check d-flex align-items-start gap-3 mb-0">
        <input id="menu-{{ $item['id'] }}"
               class="form-check-input ms-0 flex-shrink-0"
               type="checkbox"
               name="menus[]"
               value="{{ $item['id'] }}"
               @checked($assigned)>
        <span class="form-check-label flex-grow-1 min-w-0">
            <span class="d-flex flex-wrap align-items-center gap-2">
                <strong class="text-gray-9">
                    <i class="bi {{ $item['icon'] ?: 'bi-circle' }} me-1" aria-hidden="true"></i>{{ $item['name'] }}
                </strong>
                @if (! $item['is_active'])
                    <span class="status-badge status-inactive">Inactive</span>
                @endif
                @if (! $item['is_visible'])
                    <span class="meta-chip">Hidden</span>
                @endif
            </span>
            <small class="text-secondary d-block mt-1">
                {{ $pattern ?: 'Visual navigation group' }}
            </small>
        </span>
    </span>
</label>

@foreach ($item['children'] ?? [] as $child)
    @include('admin.roles.menu-check', [
        'item' => $child,
        'role' => $role,
        'depth' => $depth + 1,
    ])
@endforeach
