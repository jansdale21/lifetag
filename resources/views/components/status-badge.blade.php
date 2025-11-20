@props(['active' => true, 'activeText' => 'Active', 'inactiveText' => 'Inactive'])

<x-badge :variant="$active ? 'success' : 'default'" icon>
    <svg class="size-3" fill="currentColor" viewBox="0 0 8 8">
        <circle cx="4" cy="4" r="3"></circle>
    </svg>
    {{ $active ? $activeText : $inactiveText }}
</x-badge>
