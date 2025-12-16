{{-- Badges Display for Profile Card Bottom Right - Pass $user --}}
@if($user->badges->count() > 0)
    <div class="absolute bottom-7 right-7 flex flex-col items-end gap-2">
        <div class="flex">
            @foreach($user->badges->take(5) as $badge)
                <div class="group relative">
                    @include('partials.badges.icon', ['badge' => $badge, 'size' => 'md'])
                    @include('partials.badges.tooltip', ['badge' => $badge])
                </div>
            @endforeach
        </div>
        <a href="{{ route('users.badges', $user->id) }}" class="text-xs font-medium text-accent hover:text-accent-hover uppercase tracking-wide transition-colors whitespace-nowrap">
            All Badges ({{ $user->badges->count() }})
        </a>
    </div>
@endif
