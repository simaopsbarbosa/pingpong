@extends('layouts.app')

@section('title', $user->display_name . "'s Profile")

@section('content')
    <div class="space-y-8">

        <!-- Blocked User Warning -->
        @if($user->isBlocked())
            <div class="bg-red-900/20 border border-red-900 p-4 text-red-400 text-sm">
                @if(Auth::id() === $user->id)
                    <p>Your account is currently blocked. You cannot publish new content, update existing content, or vote.</p>
                @else
                    <p>This account is currently blocked. This user cannot publish new content, update existing content, or vote.
                    </p>
                @endif
            </div>
        @elseif($user->isSuspended())
            <!-- Suspended User Warning -->
            <div class="bg-orange-900/20 border border-orange-900 p-4 text-orange-400 text-sm">
                @if(Auth::id() === $user->id)
                    <p>Your account is currently suspended{{ $user->suspended_until ? ' until ' . $user->suspended_until->format('F j, Y, g:i a') : '' }}. You cannot publish new content, update existing content, or vote during this period.</p>
                @else
                    <p>This account is currently suspended{{ $user->suspended_until ? ' until ' . $user->suspended_until->format('F j, Y, g:i a') : '' }}. This user cannot publish new content, update existing content, or vote during this period.</p>
                @endif
            </div>
        @endif

        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-text-primary tracking-tight flex items-center justify-between">
                <span>
                    @if(Auth::id() === $user->id)
                        My Profile
                    @else
                        {{ $user->display_name }}
                    @endif
                </span>
            </h2>
            @if(Auth::id() === $user->id)
                <x-button href="{{ route('profile.edit') }}" variant="primary">
                    Edit Profile
                </x-button>
            @endif
        </div>

        <!-- Profile Card -->
        <x-card class="!p-8 relative">
            @include('partials.badges.profile-display', ['user' => $user])

            @if(Auth::id() === $user->id)
                <form action="{{ route('logout') }}" method="POST" class="absolute top-4 right-4">
                    @csrf
                    <button type="submit"
                        class="px-4 py-2 bg-transparent border border-red-600 text-red-600 hover:bg-red-600 hover:text-white text-sm font-medium uppercase tracking-wide transition-colors">
                        Logout
                    </button>
                </form>
                {{-- Moderation buttons (moderator/admin only) --}}
            @elseif(Auth::user() != null && (Auth::user()->isModerator() || Auth::user()->isAdmin()))
                @if($user->isBlocked())
                    {{-- Show unblock button for blocked users (admin only) --}}
                    @if(Auth::user()->isAdmin())
                        <form action="{{ route('admin.users.unblock', $user) }}" method="POST" class="absolute top-4 right-4">
                            @csrf
                            @method('PUT')
                            <button type="submit"
                                class="px-4 py-2 bg-transparent border border-green-600 text-green-600 text-sm font-bold rounded hover:bg-green-700 hover:text-white">
                                Unblock User
                            </button>
                        </form>
                    @endif
                @elseif($user->isSuspended())
                    <form action="{{ route('moderator.users.unsuspend', $user->id) }}" method="POST" class="absolute top-4 right-4">
                        @csrf
                        @method('PUT')
                        <button type="submit"
                            class="px-4 py-2 bg-transparent border border-green-600 text-green-600 text-sm font-bold rounded hover:bg-green-700 hover:text-white">
                            Unsuspend User
                        </button>
                    </form>
                @else
                    <div class="absolute top-4 right-4 flex gap-2">
                        <x-button variant="danger" size="sm" class="flex items-center gap-1"
                            onclick="openModal('suspendModal')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            Suspend
                        </x-button>
                        @if(Auth::user()->isAdmin())
                            <x-button variant="danger" size="sm" class="flex items-center gap-1 !bg-red-600 hover:!bg-red-700"
                                onclick="openModal('blockModal')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-ban"><circle cx="12" cy="12" r="10"/><path d="m4.9 4.9 14.2 14.2"/></svg>
                                Block
                            </x-button>
                        @endif
                    </div>

                    {{-- Suspend Modal --}}
                    <x-modal id="suspendModal"
                             title="Suspend {{ $user->display_name }}"
                             submitLabel="Confirm Suspension"
                             variant="danger"
                             submitAction="{{ route('moderator.users.suspend', $user) }}"
                             method="PUT">
                        <div class="mb-4">
                            <label class="block text-sm text-text-secondary mb-1">Reason</label>
                            <textarea name="reason" rows="3" required
                                class="w-full bg-zinc-950 border border-zinc-700 rounded-md p-2 text-sm"></textarea>
                        </div>
                        <div class="mb-6">
                            <label class="block text-sm text-text-secondary mb-1">Suspension duration (days)</label>
                            <input type="number" name="duration" min="1" max="365" required
                                class="w-full bg-zinc-950 border border-zinc-700 rounded-md p-2 text-sm">
                        </div>
                    </x-modal>

                    {{-- Block Modal (admin only) --}}
                    @if(Auth::user()->isAdmin())
                        <x-modal id="blockModal"
                                 title="Block {{ $user->display_name }}"
                                 submitLabel="Confirm Block"
                                 variant="danger"
                                 submitAction="{{ route('admin.users.block', $user) }}"
                                 method="PUT">
                            <p class="text-text-secondary mb-4">
                                Are you sure you want to block this user? They will not be able to publish new content, update existing content, or vote.
                            </p>
                            <p class="text-red-400 text-sm">
                                This is a permanent action until manually unblocked by an admin.
                            </p>
                        </x-modal>
                    @endif
                @endif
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
                            <div class="text-3xl font-bold text-accent">
                                {{ $user->reputation }}
                            </div>
                            <div class="text-xs text-text-tertiary uppercase tracking-widest mt-1">
                                Reputation</div>
                        </div>

                        @if(Auth::id() === $user->id)
                            <a href="{{ route('questions.mine') }}" class="text-center group">
                                <div class="text-3xl font-bold text-text-primary group-hover:text-accent transition-colors">
                                    {{ $questionCount }}
                                </div>
                                <div
                                    class="text-xs text-text-tertiary uppercase tracking-widest mt-1 group-hover:text-text-secondary">
                                    Questions</div>
                            </a>
                            <a href="{{ route('answers.mine') }}" class="text-center group">
                                <div class="text-3xl font-bold text-text-primary group-hover:text-accent transition-colors">
                                    {{ $answerCount }}
                                </div>
                                <div
                                    class="text-xs text-text-tertiary uppercase tracking-widest mt-1 group-hover:text-text-secondary">
                                    Answers</div>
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
                    <a href="{{ route('tags.index') }}"
                        class="text-xs font-medium text-text-secondary hover:text-accent uppercase tracking-wide transition-colors">
                        Manage Tags →
                    </a>
                </div>

                @if($followedTags->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($followedTags as $tag)
                            <div
                                class="bg-zinc-950 border border-surface-highlight p-4 hover:border-accent/50 transition-colors group flex items-center justify-between">
                                <div>
                                    <span class="text-accent font-mono text-sm group-hover:underline">
                                        #{{ $tag->name }}
                                    </span>
                                    <p class="text-xs text-text-tertiary mt-1">
                                        {{ $tag->questions_count }} {{ Str::plural('question', $tag->questions_count) }}
                                    </p>
                                </div>
                                <form action="{{ route('tags.follow', $tag->id) }}" method="POST"
                                    class="ml-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    @csrf
                                    <button type="submit" class="text-text-tertiary hover:text-red-500 transition-colors"
                                        title="Unfollow">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                clip-rule="evenodd" />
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
                <h3 class="text-lg font-bold text-text-primary mb-6 border-b border-surface-highlight pb-2">Followed Questions
                </h3>

                @if($followedQuestions->count() > 0)
                    <div class="space-y-4">
                        @foreach($followedQuestions as $question)
                            <div class="bg-zinc-950 border border-surface-highlight p-4 hover:border-accent/50 transition-colors group">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-base font-semibold text-text-primary mb-2 truncate">
                                            <a href="{{ route('questions.show', $question->id) }}"
                                                class="group-hover:text-accent transition-colors">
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
                                            <span>{{ $question->answers_count }}
                                                {{ Str::plural('answer', $question->answers_count) }}</span>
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
                                                <path fill-rule="evenodd"
                                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                    clip-rule="evenodd" />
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