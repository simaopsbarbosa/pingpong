@props(['padding' => 'p-6'])

<div {{ $attributes->merge(['class' => "bg-surface border border-surface-highlight " . $padding]) }}>
    {{ $slot }}
</div>