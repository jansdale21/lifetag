@props([
    'direction' => 'left', // left, right, up, down
    'size' => 5, // Tailwind size class number
])

@php
$paths = [
    'left' => 'M10 19l-7-7m0 0l7-7m-7 7h18',
    'right' => 'M14 5l7 7m0 0l-7 7m7-7H3',
    'up' => 'M5 10l7-7m0 0l7 7m-7-7v18',
    'down' => 'M19 14l-7 7m0 0l-7-7m7 7V3',
];
@endphp

<svg class="size-{{ $size }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" {{ $attributes }}>
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $paths[$direction] }}"></path>
</svg>
