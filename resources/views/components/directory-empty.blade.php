@props(['columns', 'title', 'icon' => 'ti-list-search'])

<tr>
    <td colspan="{{ $columns }}" class="empty-state">
        <i class="ti {{ $icon }}" aria-hidden="true"></i>
        <strong class="d-block text-gray-9">{{ $title }}</strong>
        @if ($slot->isNotEmpty())
            <div class="mt-1">{{ $slot }}</div>
        @endif
    </td>
</tr>
