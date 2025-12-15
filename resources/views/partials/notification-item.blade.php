<div id="notification-{{ $notif->id }}" 
     class="group relative border-b border-surface-highlight hover:bg-surface-highlight transition-colors {{ $notif->is_read ? 'opacity-50' : 'bg-surface-highlight/10' }}">
    
    <a href="{{ route('notifications.read', $notif->id) }}" class="block px-4 py-3 pr-16">
        <p class="text-xs text-text-primary font-medium">{{ $notif->content }}</p>
        <p class="text-[10px] text-text-tertiary mt-1">{{ $notif->created_at->diffForHumans() }}</p>
    </a>

    <div class="absolute top-3 right-2 hidden group-hover:flex items-center gap-1 bg-surface rounded shadow-sm border border-surface-highlight p-1">
        
        @if(!$notif->is_read)
        <button type="button" onclick="markNotificationRead(event, {{ $notif->id }})" 
                title="Mark as read"
                class="p-1 text-text-secondary hover:text-green-500 rounded hover:bg-surface-highlight transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </button>
        @endif

        <button type="button" onclick="snoozeNotification(event, {{ $notif->id }})" 
                title="Snooze for 1 hour"
                class="p-1 text-text-secondary hover:text-blue-400 rounded hover:bg-surface-highlight transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </button>
    </div>
</div>