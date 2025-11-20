@props(['role'])

@php
    $variant = match($role) {
        'admin' => 'purple',
        'parent' => 'primary',
        default => 'default',
    };
@endphp

<x-badge :variant="$variant">
    {{ ucfirst($role) }}
</x-badge>
