@extends('layouts.app')

@section('title', $user->display_name . "'s Badges")

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-text-primary">{{ $user->display_name }}'s Badges</h2>
                <p class="text-text-secondary mt-1">{{ $user->badges->count() }} badges earned</p>
            </div>
            <x-button href="{{ route('users.show', $user->id) }}" variant="secondary">
                ← Back to Profile
            </x-button>
        </div>

        <!-- Badges Grid -->
        @if($user->badges->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach($user->badges as $badge)
                    <x-card class="!p-6 hover:border-accent/30 transition-colors group">
                        <div class="flex flex-col items-center text-center">
                            {{-- Badge Icon --}}
                            <div class="w-20 h-20 rounded-full bg-accent/20 flex items-center justify-center group-hover:bg-accent/30 transition-colors mb-4">
                                <svg class="w-10 h-10 text-accent" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            </div>

                            {{-- Badge Info --}}
                            <h3 class="text-lg font-bold text-text-primary mb-2">{{ $badge->name }}</h3>
                            <p class="text-sm text-text-secondary leading-relaxed mb-4">{{ $badge->description }}</p>
                            
                            {{-- Earned Date --}}
                            <div class="mt-auto pt-4 border-t border-surface-highlight w-full">
                                <div class="text-xs text-text-tertiary">
                                    <span class="font-semibold">Earned on:</span><br>
                                    {{ \Carbon\Carbon::parse($badge->pivot->awarded_at)->format('F d, Y') }}
                                </div>
                                <div class="text-xs text-text-tertiary mt-1">
                                    ({{ \Carbon\Carbon::parse($badge->pivot->awarded_at)->diffForHumans() }})
                                </div>
                            </div>
                        </div>
                    </x-card>
                @endforeach
            </div>
        @else
            <x-card class="!p-12">
                <div class="text-center">
                    <svg class="w-16 h-16 text-text-tertiary mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                    <h3 class="text-xl font-bold text-text-primary mb-2">No Badges Yet</h3>
                    <p class="text-text-secondary">
                        @if(Auth::id() === $user->id)
                            Keep contributing to the community to earn badges!
                        @else
                            {{ $user->display_name }} hasn't earned any badges yet.
                        @endif
                    </p>
                </div>
            </x-card>
        @endif

        <!-- Badge Categories Info -->
        <x-card class="!p-6 bg-blue-900/10 border-blue-900/30">
            <h3 class="text-lg font-semibold text-blue-400 mb-3">How to Earn Badges</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-blue-200">
                <div>
                    <span class="font-semibold">First Question</span> - Post your first question
                </div>
                <div>
                    <span class="font-semibold">First Answer</span> - Post your first answer
                </div>
                <div>
                    <span class="font-semibold">Good Question</span> - Question receives 10 upvotes
                </div>
                <div>
                    <span class="font-semibold">Helpful Answer</span> - Answer receives 10 upvotes
                </div>
                <div>
                    <span class="font-semibold">Commentator</span> - Leave 10 comments
                </div>
            </div>
        </x-card>
    </div>
@endsection
