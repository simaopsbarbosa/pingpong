@extends('layouts.app')

@section('title', $user->display_name . "'s Profile")

@section('content')
    <div class="space-y-8">
        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-blue-900/20 border border-blue-900 p-4 text-blue-400 text-sm">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-text-primary tracking-tight">
                @if(Auth::id() === $user->id)
                    My Profile
                @else
                    {{ $user->display_name }}'s Profile
                @endif
            </h2>
            @if(Auth::id() === $user->id)
                <x-button href="{{ route('profile.edit') }}" variant="primary">
                    Edit Profile
                </x-button>
            @endif
        </div>

        <!-- Profile Card -->
        <x-card class="!p-8 relative">
            <!-- Badges Display (Top Right) -->
            @if($user->badges->count() > 0)
                <div class="absolute top-6 right-6 flex flex-col items-end gap-2">
                    <div class="flex -space-x-2">
                        @foreach($user->badges->take(5) as $badge)
                            <div class="group relative">
                                <div class="w-10 h-10 rounded-full bg-accent/20 border-2 border-surface flex items-center justify-center hover:bg-accent/30 transition-all hover:scale-110 hover:z-10 cursor-pointer">
                                    <svg class="w-5 h-5 text-accent" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                </div>
                                <!-- Tooltip -->
                                <div class="absolute bottom-full right-0 mb-2 hidden group-hover:block z-20">
                                    <div class="bg-zinc-900 border border-surface-highlight rounded-lg p-3 shadow-xl min-w-[200px] max-w-[250px]">
                                        <div class="text-sm font-semibold text-text-primary mb-1">{{ $badge->name }}</div>
                                        <div class="text-xs text-text-secondary mb-2">{{ $badge->description }}</div>
                                        <div class="text-xs text-text-tertiary">Earned {{ \Carbon\Carbon::parse($badge->pivot->awarded_at)->format('M d, Y') }}</div>
                                    </div>
                                    <div class="w-3 h-3 bg-zinc-900 border-r border-b border-surface-highlight transform rotate-45 absolute -bottom-1 right-4"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <a href="{{ route('users.badges', $user->id) }}" class="text-xs font-medium text-accent hover:text-accent-hover uppercase tracking-wide transition-colors whitespace-nowrap">
                        All Badges ({{ $user->badges->count() }})
                    </a>
                </div>
            @endif

            <div class="flex flex-col md:flex-row items-start gap-8">
                <!-- Avatar -->
                <div class="shrink-0">
                    @if($user->avatar_url)
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->username }}"
                            class="w-32 h-32 border-2 border-surface-highlight object-cover bg-zinc-950">
                    @else
                        <div
                            class="w-32 h-32 bg-zinc-950 flex items-center justify-center text-accent text-4xl font-bold border-2 border-surface-highlight">
                            {{ strtoupper(substr($user->username, 0, 1)) }}
                        </div>
                    @endif
                </div>

                <!-- User Info -->
                <div class="flex-1 min-w-0">
                    <h3 class="text-3xl font-bold text-text-primary mb-1">{{ $user->display_name }}</h3>
                    <p class="text-lg text-text-tertiary font-mono mb-6">@<span class="">{{ $user->username }}</span></p>

                    @if($user->bio)
                        <p class="text-text-secondary max-w-2xl leading-relaxed mb-6">{{ $user->bio }}</p>
                    @else
                        <p class="text-text-tertiary italic mb-6">No bio provided yet.</p>
                    @endif

                    <!-- Stats -->
                    <div class="flex gap-8 border-t border-surface-highlight pt-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-accent">{{ $user->reputation }}</div>
                            <div class="text-xs text-text-tertiary uppercase tracking-widest mt-1">Reputation</div>
                        </div>
                        
                        @if(Auth::id() === $user->id)
                            <a href="{{ route('questions.mine') }}" class="text-center group">
                                <div class="text-3xl font-bold text-text-primary group-hover:text-accent transition-colors">{{ $questionCount }}</div>
                                <div class="text-xs text-text-tertiary uppercase tracking-widest mt-1 group-hover:text-text-secondary">Questions</div>
                            </a>
                            <a href="{{ route('answers.mine') }}" class="text-center group">
                                <div class="text-3xl font-bold text-text-primary group-hover:text-accent transition-colors">
                                    {{ $answerCount }}
                                </div>
                                <div class="text-xs text-text-tertiary uppercase tracking-widest mt-1 group-hover:text-text-secondary">Answers</div>
                            </a>
                        @else
                            <div class="text-center">
                                <div class="text-3xl font-bold text-text-primary">{{ $questionCount }}</div>
                                <div class="text-xs text-text-tertiary uppercase tracking-widest mt-1">Questions</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-text-primary">
                                    {{ $answerCount }}
                                </div>
                                <div class="text-xs text-text-tertiary uppercase tracking-widest mt-1">Answers</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </x-card>

        <!-- Additional Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @if(Auth::id() === $user->id)
            <x-card class="!p-4">
                <h4 class="text-xs font-semibold text-text-tertiary uppercase tracking-wider mb-2">Email</h4>
                <p class="text-text-primary font-mono">{{ $user->email }}</p>
            </x-card>
            @endif
            
            <x-card class="!p-4">
                <h4 class="text-xs font-semibold text-text-tertiary uppercase tracking-wider mb-2">Role</h4>
                <p class="text-text-primary capitalize">{{ $user->role }}</p>
            </x-card>
        </div>

        @if(Auth::id() === $user->id)
            <!-- Followed Tags Section -->
            <div class="pt-4">
                <div class="flex items-center justify-between mb-6 border-b border-surface-highlight pb-2">
                    <h3 class="text-lg font-bold text-text-primary">Followed Tags</h3>
                    <a href="{{ route('tags.index') }}" class="text-xs font-medium text-text-secondary hover:text-accent uppercase tracking-wide transition-colors">
                        Manage Tags →
                    </a>
                </div>
                
                @if($followedTags->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($followedTags as $tag)
                            <div class="bg-zinc-950 border border-surface-highlight p-4 hover:border-accent/50 transition-colors group flex items-center justify-between">
                                <div>
                                    <span class="text-accent font-mono text-sm group-hover:underline">
                                        #{{ $tag->name }}
                                    </span>
                                    <p class="text-xs text-text-tertiary mt-1">
                                        {{ $tag->questions_count }} {{ Str::plural('question', $tag->questions_count) }}
                                    </p>
                                </div>
                                <form action="{{ route('tags.follow', $tag->id) }}" method="POST" class="ml-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    @csrf
                                    <button type="submit" 
                                        class="text-text-tertiary hover:text-red-500 transition-colors"
                                        title="Unfollow">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="border border-dashed border-zinc-800 p-8 text-center">
                        <p class="text-text-secondary text-sm">You're not following any tags yet.</p>
                        <a href="{{ route('tags.index') }}" class="text-accent hover:underline mt-2 inline-block text-sm">
                            Browse Tags
                        </a>
                    </div>
                @endif
            </div>

            <!-- Followed Questions Section -->
            <div class="pt-8">
                <h3 class="text-lg font-bold text-text-primary mb-6 border-b border-surface-highlight pb-2">Followed Questions</h3>
                
                @if($followedQuestions->count() > 0)
                    <div class="space-y-4">
                        @foreach($followedQuestions as $question)
                            <div class="bg-zinc-950 border border-surface-highlight p-4 hover:border-accent/50 transition-colors group">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-base font-semibold text-text-primary mb-2 truncate">
                                            <a href="{{ route('questions.show', $question->id) }}" class="group-hover:text-accent transition-colors">
                                                {{ $question->title }}
                                            </a>
                                        </h4>
                                        
                                        @if($question->tags->count() > 0)
                                            <div class="flex flex-wrap gap-2 mb-3">
                                                @foreach($question->tags as $tag)
                                                    <x-tag>{{ $tag->name }}</x-tag>
                                                @endforeach
                                            </div>
                                        @endif
                                        
                                        <div class="flex items-center gap-3 text-xs text-text-tertiary">
                                            <span>{{ $question->answers_count }} {{ Str::plural('answer', $question->answers_count) }}</span>
                                            <span class="text-zinc-700">•</span>
                                            <span>{{ $question->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                    
                                    <form action="{{ route('questions.follow', $question->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                            class="text-text-tertiary hover:text-red-500 transition-colors shrink-0 opacity-0 group-hover:opacity-100"
                                            title="Unfollow">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="border border-dashed border-zinc-800 p-8 text-center">
                        <p class="text-text-secondary text-sm">You're not following any questions yet.</p>
                        <p class="text-xs text-text-tertiary mt-1">Visit question pages and click "Follow" to track them here.</p>
                    </div>
                @endif
            </div>
        @endif

        <!-- Recent Activity Section -->
        <div class="pt-8">
            <h3 class="text-lg font-bold text-text-primary mb-4 border-b border-surface-highlight pb-2">Recent Activity</h3>
            <div class="bg-zinc-900/50 border border-zinc-800 p-4">
                <p class="text-text-secondary text-sm">Activity feed coming soon...</p>
            </div>
        </div>
    </div>
@endsection