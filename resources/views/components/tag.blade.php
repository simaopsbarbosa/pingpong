@props(['href' => null])

@php
    $classes = 'inline-flex items-center px-2.5 py-0.5 text-xs font-medium bg-accent/10 text-accent hover:bg-accent/20 border border-accent/20 transition-colors uppercase tracking-wide';
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <span {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </span>
@endif