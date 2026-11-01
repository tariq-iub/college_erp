@php
    $pattern = $item['route_pattern'] ?? $item['route_name'] ?? null;
@endphp

<div class="resource-tree-row" style="--tree-depth: {{ min($depth, 5) }};">
    <div class="resource-tree-main">
        <span class="resource-tree-icon">
            <i class="bi {{ $item['icon'] ?: 'bi-circle' }}" aria-hidden="true"></i>
        </span>
        <div class="min-w-0">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <strong class="text-gray-9">{{ $item['name'] }}</strong>
                @unless ($item['is_active'])
                    <span class="status-badge status-inactive">Inactive</span>
                @endunless
                @unless ($item['is_visible'])
                    <span class="meta-chip">Hidden</span>
                @endunless
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                <code>{{ $pattern ?: 'Visual group' }}</code>
                <span class="text-secondary small">Order {{ $item['sort_order'] }}</span>
            </div>
        </div>
    </div>

    <div class="action-group">
        <a href="{{ route('admin.menus.show', $item['id']) }}" class="action-btn" title="View menu" aria-label="View {{ $item['name'] }}">
            <i class="ti ti-eye" aria-hidden="true"></i>
        </a>
        <a href="{{ route('admin.menus.edit', $item['id']) }}" class="action-btn" title="Edit menu" aria-label="Edit {{ $item['name'] }}">
            <i class="ti ti-edit" aria-hidden="true"></i>
        </a>
    </div>
</div>

@foreach ($item['children'] ?? [] as $child)
    @include('admin.menus.tree-row', ['item' => $child, 'depth' => $depth + 1])
@endforeach
