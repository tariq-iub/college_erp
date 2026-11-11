@props(['active' => null, 'label' => null])

<span {{ $attributes->class([
    'status-badge',
    'status-active' => $active !== null && $active,
    'status-inactive' => $active !== null && ! $active,
    'meta-chip' => $active === null,
]) }}>
    <i @class([
        'ti',
        'ti-circle-check' => $active !== null && $active,
        'ti-circle-x' => $active !== null && ! $active,
        'ti-circle-minus' => $active === null,
    ]) aria-hidden="true"></i>
    {{ $label ?? ($active ? 'Active' : 'Inactive') }}
</span>
