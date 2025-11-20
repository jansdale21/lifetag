@props(['status'])

@php
    $variant = match($status) {
        'pending' => 'warning',
        'approved' => 'primary',
        'completed' => 'success',
        'cancelled' => 'danger',
        default => 'default',
    };
@endphp

<x-badge :variant="$variant">
    {{ ucfirst($status) }}
</x-badge>
