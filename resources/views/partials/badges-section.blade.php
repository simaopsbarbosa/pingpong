{{-- Badges Section for Profile Page --}}
<div class="bg-surface border border-surface-highlight rounded-lg p-6">
    <div class="flex items-center justify-between mb-6 border-b border-surface-highlight pb-2">
        <h3 class="text-lg font-bold text-text-primary">Badges</h3>
        <span class="text-sm text-text-tertiary">{{ $user->badges->count() }} earned</span>
    </div>

    @if($user->badges->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($user->badges as $badge)
                <div class="bg-surface-highlight border border-surface-highlight rounded-lg p-4 hover:border-accent/30 transition-colors group">
                    <div class="flex items-start gap-3">
                        {{-- Badge Icon --}}
                        <div class="shrink-0">
                            <div class="w-12 h-12 rounded-full bg-accent/20 flex items-center justify-center group-hover:bg-accent/30 transition-colors">
                                <svg class="w-6 h-6 text-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            </div>
                        </div>

                        {{-- Badge Info --}}
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-semibold text-text-primary mb-1">{{ $badge->name }}</h4>
                            <p class="text-xs text-text-secondary leading-relaxed mb-2">{{ $badge->description }}</p>
                            <p class="text-xs text-text-tertiary">
                                Earned {{ \Carbon\Carbon::parse($badge->pivot->awarded_at)->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="border border-dashed border-surface-highlight rounded-lg p-8 text-center">
            <svg class="w-12 h-12 text-text-tertiary mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
            </svg>
            <p class="text-text-secondary font-medium mb-1">No badges earned yet</p>
            <p class="text-sm text-text-tertiary">
                @if(Auth::id() === $user->id)
                    Keep contributing! Badges are earned by posting questions, answers, and receiving upvotes.
                @else
                    This user hasn't earned any badges yet.
                @endif
            </p>
        </div>
    @endif
</div>
