@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null
])

@php
    $baseClasses = 'inline-flex items-center justify-center px-4 py-2 text-sm font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-950 focus:ring-accent disabled:opacity-50 disabled:cursor-not-allowed uppercase tracking-wider';
    
    $variants = [
        'primary' => 'bg-accent text-zinc-950 hover:bg-accent-hover hover:text-white border border-transparent',
        'secondary' => 'bg-transparent text-text-primary border border-zinc-700 hover:bg-zinc-800',
        'danger' => 'bg-red-600 text-white hover:bg-red-700 border border-transparent focus:ring-red-500',
        'ghost' => 'bg-transparent text-text-secondary hover:text-text-primary hover:bg-zinc-800',
    ];

    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif