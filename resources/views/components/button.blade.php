@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null,
    'disabled' => false,
])

@php
    $baseClasses = 'inline-flex items-center justify-center px-4 py-2 text-sm font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-950 focus:ring-accent uppercase tracking-wider disabled:opacity-50 disabled:cursor-not-allowed press-effect';
    
    $variants = [
        'primary' => 'bg-accent text-white hover:bg-accent-hover hover:text-white border border-transparent',
        'secondary' => 'bg-transparent text-text-primary border border-zinc-700 hover:bg-zinc-800',
        'danger' => 'bg-red-600 text-white hover:bg-red-700 border border-transparent focus:ring-red-500',
        'ghost' => 'bg-transparent text-text-secondary hover:text-text-primary hover:bg-zinc-800',
        'disabled' => '!bg-zinc-900 !text-zinc-600 !border-zinc-800 cursor-not-allowed',
    ];

    // If disabled is true, we might want to force the 'disabled' variant style, 
    // or just rely on disabled: opacity. 
    // The user explicitly asked for a disabled variant or similar to avoid conditional tailwind.
    // So if disabled is true, we override the variant class with the disabled one IF we want to strictly follow "variant".
    // However, keeping the original variant (e.g. primary) visible but dimmed is often better UI.
    // But the previous "gray" implementation suggests a specific look.
    // I will adhere to the "gray" look for disabled buttons as implemented in previous turns (text-zinc-600, bg-zinc-900).
    
    $variantClass = $disabled ? $variants['disabled'] : ($variants[$variant] ?? $variants['primary']);
    
    $classes = $baseClasses . ' ' . $variantClass;
@endphp

@if($href && !$disabled)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif