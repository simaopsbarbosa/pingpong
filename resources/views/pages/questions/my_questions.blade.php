@extends('layouts.primary')

@section('title', 'My Questions')

@section('main-title', 'My Questions')
@section('main-subtitle', 'All the questions you have asked')

@section('main-content')
    <div class="space-y-4">
        @forelse($questions as $question)
            <x-card class="hover:border-accent/50 transition-colors group">
                <div class="flex items-start gap-4">
                    <div class="shrink-0">
                        <div class="flex flex-col items-center gap-2">
                            @if(Auth::user()->avatar_url)
                                <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->username }}"
                                    class="w-10 h-10 border border-surface-highlight object-cover">
                            @else
                                <div
                                    class="w-10 h-10 bg-surface-highlight flex items-center justify-center text-accent font-bold text-sm border border-surface-highlight">
                                    {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                                </div>
                            @endif

                            <div class="flex flex-col items-center">
                                <span class="text-sm font-semibold text-text-primary">{{ $question->vote_score }}</span>
                                <span class="text-[10px] text-text-tertiary">{{ $question->total_votes }} votes</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between mb-1">
                            <div class="flex flex-col gap-1 pr-4 flex-1 min-w-0">
                                <h3
                                    class="text-lg font-semibold text-text-primary group-hover:text-accent transition-colors truncate">
                                    <a href="{{ route('questions.show', $question->id) }}">{{ $question->title }}</a>
                                </h3>

                                <div class="flex items-center gap-2 text-xs text-text-secondary">
                                    <span>Asked {{ $question->created_at->diffForHumans() }}</span>
                                    @if($question->accepted_answer_id)
                                        <span
                                            class="bg-green-900/30 text-green-400 text-[10px] font-bold px-1.5 py-0.5 rounded border border-green-500/50 inline-flex items-center gap-1">
                                            Solved
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex flex-col gap-2 shrink-0 ml-2">
                                <x-button :href="route('questions.edit', $question->id)" variant="secondary"
                                    class="py-1! px-2! text-xs!" :disabled="Auth::user()->isBlocked() || Auth::user()->isSuspended()">
                                    Edit
                                </x-button>

                                <form action="{{ route('questions.destroy', $question->id) }}" method="POST"
                                    onsubmit="return confirm('Delete this question permanently?');">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" variant="danger"
                                        class="w-full py-1! px-2! text-xs! !bg-transparent !text-red-400 !border-red-500/30 hover:!bg-red-500/10"
                                        :disabled="Auth::user()->isBlocked()">
                                        Delete
                                    </x-button>
                                </form>
                            </div>
                        </div>

                        <p class="text-sm text-text-secondary line-clamp-2 mb-4 leading-relaxed mt-2">
                            {{ Str::limit($question->body, 200) }}
                        </p>

                        <div class="flex items-center justify-between mt-auto">
                            @if($question->tags && $question->tags->count() > 0)
                                <div class="flex flex-wrap gap-2">
                                    @foreach($question->tags as $tag)
                                        <x-tag>{{ $tag->name }}</x-tag>
                                    @endforeach
                                </div>
                            @else
                                <div></div>
                            @endif

                            <div class="flex items-center gap-4 text-xs font-medium text-text-secondary">
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                        </path>
                                    </svg>
                                    {{ $question->answers_count }} {{ Str::plural('Answer', $question->answers_count) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </x-card>
        @empty
            <div class="bg-surface border border-surface-highlight rounded-lg p-12 text-center">
                <h3 class="text-lg font-medium text-text-primary">You haven't asked any questions yet.</h3>
                <a href="{{ route('questions.create') }}" class="text-accent hover:underline mt-2 inline-block">Ask a
                    Question</a>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $questions->links() }}
    </div>
@endsection