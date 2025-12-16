{{-- Badge Tooltip - Pass $badge --}}
<div class="absolute bottom-full right-0 mb-2 hidden group-hover:block z-20">
    <div class="bg-zinc-900 border border-surface-highlight rounded-lg p-3 shadow-xl min-w-[200px] max-w-[250px]">
        <div class="text-sm font-semibold text-text-primary mb-1">{{ $badge->name }}</div>
        <div class="text-xs text-text-secondary mb-2">{{ $badge->description }}</div>
        <div class="text-xs text-text-tertiary">Earned {{ \Carbon\Carbon::parse($badge->pivot->awarded_at)->format('M d, Y') }}</div>
    </div>
    <div class="w-3 h-3 bg-zinc-900 border-r border-b border-surface-highlight transform rotate-45 absolute -bottom-1 right-4"></div>
</div>
