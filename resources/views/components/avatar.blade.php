@props(['name', 'size' => 'md'])

@php
    $sizes = [
        'sm' => 'size-10 text-sm',
        'md' => 'size-12 text-base',
        'lg' => 'size-16 text-xl',
        'xl' => 'size-24 text-3xl',
    ];
    
    $sizeClasses = $sizes[$size] ?? $sizes['md'];
    
    // Generate initials from name
    $nameParts = explode(' ', $name);
    $initials = count($nameParts) >= 2 
        ? strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1))
        : strtoupper(substr($name, 0, 2));
@endphp

<div {{ $attributes->merge(['class' => "flex shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-600 dark:bg-blue-900 dark:text-blue-300 $sizeClasses"]) }}>
    <span class="font-semibold">{{ $initials }}</span>
</div>
