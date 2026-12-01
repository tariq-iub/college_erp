@php
    $pattern = $item['route_pattern'] ?? $item['route_name'] ?? null;
@endphp

<div @class(['resource-tree-row', 'bg-light' => !empty($item['deleted_at'])]) style="--tree-depth: {{ min($depth, 5) }};">
    <div class="resource-tree-main">
        <span class="resource-tree-icon">
            <i class="bi {{ $item['icon'] ?: 'bi-circle' }}" aria-hidden="true"></i>
        </span>
        <div class="min-w-0">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <strong class="text-gray-9">{{ $item['name'] }}</strong>
                @if (!empty($item['deleted_at'])) <x-status-badge label="Deleted" /> @endif
                @unless ($item['is_active'])
                    <x-status-badge :active="false" />
                @endunless
                @unless ($item['is_visible'])
                    <x-status-badge label="Hidden" />
                @endunless
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                <code>{{ $pattern ?: 'Visual group' }}</code>
                <span class="text-secondary small">Order {{ $item['sort_order'] }}</span>
            </div>
        </div>
    </div>

    <div class="action-group">
        @if (!empty($item['deleted_at']))
        <form method="POST" action="{{ route('admin.menus.restore', $item['id']) }}" onsubmit="return confirm('Restore this menu?')">@csrf<button type="submit" class="action-btn action-success" title="Restore Menu" aria-label="Restore {{ $item['name'] }}"><i class="ti ti-restore" aria-hidden="true"></i></button></form>
        @else
        <a href="{{ route('admin.menus.show', $item['id']) }}" class="action-btn" title="View Menu" aria-label="View {{ $item['name'] }}">
            <i class="ti ti-eye" aria-hidden="true"></i>
        </a>
        <a href="{{ route('admin.menus.edit', $item['id']) }}" class="action-btn" title="Edit Menu" aria-label="Edit {{ $item['name'] }}">
            <i class="ti ti-edit" aria-hidden="true"></i>
        </a>
        @endif
    </div>
</div>

@foreach ($item['children'] ?? [] as $child)
    @include('admin.menus.tree-row', ['item' => $child, 'depth' => $depth + 1])
@endforeach
