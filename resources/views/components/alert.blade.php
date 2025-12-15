@props(['type' => 'info', 'message'])

@php
    $classes = [
        'success' => 'bg-blue-900/20 border border-blue-500/50 text-blue-400',
        'error' => 'bg-red-900/20 border border-red-500/50 text-red-400',
        'warning' => 'bg-yellow-900/20 border border-yellow-500/50 text-yellow-400',
        'info' => 'bg-gray-900/20 border border-gray-500/50 text-gray-400',
    ];

    $class = $classes[$type] ?? $classes['info'];
@endphp

<div {{ $attributes->merge(['class' => "$class px-4 py-3 rounded relative mb-4"]) }} role="alert">
    <span class="block sm:inline">{{ $message }}</span>
</div>