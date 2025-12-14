<a href="{{ route('notifications.read', $notif->id) }}" 
   class="block px-4 py-3 border-b border-surface-highlight hover:bg-surface-highlight transition-colors bg-surface-highlight/10">
    <p class="text-xs text-text-primary font-medium">{{ $notif->content }}</p>
    <p class="text-[10px] text-text-tertiary mt-1">Just now</p>
</a>