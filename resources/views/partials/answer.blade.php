@php
    $questionObj = $question ?? $answer->question;
    $userAnswerVote = Auth::check() ? $answer->userVote(Auth::id()) : null;
    $isQuestionAuthor = Auth::check() && Auth::id() === $questionObj->author_id;
    $isAccepted = $questionObj->accepted_answer_id === $answer->id;
    $canAccept = false;
    if (Auth::check()) {
        $user = Auth::user();
        $canAccept = $isQuestionAuthor || $user->canModerate();
    }
    $isRestricted = Auth::check() && (Auth::user()->isBlocked() || Auth::user()->isSuspended());
@endphp

<x-card id="answer-{{ $answer->id }}" tabindex="-1" class="animate-fade-in-up scroll-mt-24 transition
        {{ $isAccepted ? 'border-2 border-green-500/50 bg-green-900/5' : '' }}
        {{ isset($highlightedAnswerId) && $highlightedAnswerId === $answer->id ?
    'ring-2 ring-accent ring-offset-2 bg-accent/10' : '' }}">


    {{-- Header: Author + Accept Button --}}
    <div class="flex items-center justify-between mb-4 pb-4 border-b border-surface-highlight">
        <div class="flex items-center gap-3">
            {{-- Avatar --}}
            <a href="{{ $answer->author ? route('users.show', $answer->author->id) : '#' }}" class="shrink-0">
                @if($answer->author && $answer->author->avatar_url)
                    <img src="{{ $answer->author->avatar_url }}" alt="{{ $answer->author->username }}"
                        class="w-10 h-10 border border-surface-highlight object-cover hover:border-accent transition-colors">
                @else
                    <div
                        class="w-10 h-10 bg-surface-highlight flex items-center justify-center text-accent font-bold text-sm border border-surface-highlight hover:border-accent transition-colors">
                        {{ $answer->author ? strtoupper(substr($answer->author->username, 0, 1)) : '?' }}
                    </div>
                @endif
            </a>

            {{-- Author Info --}}
            <div class="flex flex-col">
                <span class="text-sm font-semibold text-text-primary">
                    @if($answer->author)
                        <a href="{{ route('users.show', $answer->author->id) }}"
                            class="hover:text-accent transition-colors">
                            {{ $answer->author->display_name }}
                        </a>
                    @else
                        <span class="text-text-tertiary">[deleted]</span>
                    @endif
                </span>
                <div class="flex items-center gap-2 text-xs text-text-tertiary">
                    <span>{{ $answer->created_at->diffForHumans() }}</span>
                    @if($answer->edited_at && $answer->edited_at->ne($answer->created_at))
                        <span class="text-zinc-600">•</span>
                        <span class="italic">edited {{ $answer->edited_at->diffForHumans() }}</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Accept Button (for question author/moderators) --}}
        <div class="flex items-center gap-2">
            @if($isAccepted && !$canAccept)
                <span
                    class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-green-400 bg-green-900/30 rounded border border-green-500/50">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 12l5 5L20 6" />
                    </svg>
                    Accepted Answer
                </span>
            @endif

            @if($canAccept)
                    <button type="button"
                        class="accept-answer-btn flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded border transition-all duration-200
                                                        {{ $isAccepted
                ? 'bg-green-900/30 text-green-400 border-green-500/50 hover:bg-green-900/50'
                : 'bg-surface-highlight text-text-secondary border-surface-highlight hover:bg-accent/10 hover:text-accent hover:border-accent/50' }}"
                        data-answer-id="{{ $answer->id }}" data-accepted="{{ $isAccepted ? 'true' : 'false' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 12l5 5L20 6" />
                        </svg>
                        {{ $isAccepted ? 'Accepted' : 'Accept' }}
                    </button>
            @endif
        </div>
    </div>

    {{-- Main Content: Vote + Body --}}
    <div class="flex gap-4">
        {{-- Vote Controls --}}
        <div class="flex flex-col items-center shrink-0" data-vote-type="answer" data-vote-id="{{ $answer->id }}">
            @if(Auth::check())
                <button
                    class="vote-btn upvote {{ $isRestricted ? 'text-gray-400 cursor-not-allowed' : ($userAnswerVote && $userAnswerVote->is_positive ? 'text-green-500' : 'text-text-secondary') }} {{ !$isRestricted ? '[&:not(.no-hover)]:hover:text-blue-500' : '' }} transition-all duration-150"
                    data-vote-positive="true" {{ $isRestricted ? 'disabled' : '' }}>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" class="w-8 h-8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
                    </svg>
                </button>
                <span class="text-sm font-semibold text-text-primary vote-score">{{ $answer->vote_score }}</span>
                <button
                    class="vote-btn downvote {{ $isRestricted ? 'text-gray-400 cursor-not-allowed' : ($userAnswerVote && !$userAnswerVote->is_positive ? 'text-red-500' : 'text-text-secondary') }} {{ !$isRestricted ? '[&:not(.no-hover)]:hover:text-blue-500' : '' }} transition-all duration-150"
                    data-vote-positive="false" {{ $isRestricted ? 'disabled' : '' }}>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" class="w-8 h-8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <span class="text-xs text-text-tertiary vote-total">{{ $answer->total_votes }} votes</span>
            @else
                <button class="vote-btn upvote text-gray-400 cursor-not-allowed" disabled>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" class="w-8 h-8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
                    </svg>
                </button>
                <span class="text-sm font-semibold text-text-primary vote-score">{{ $answer->vote_score }}</span>
                <button class="vote-btn downvote text-gray-400 cursor-not-allowed" disabled>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" class="w-8 h-8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <span class="text-xs text-text-tertiary vote-total">{{ $answer->total_votes }} votes</span>
            @endif
        </div>

        {{-- Answer Body --}}
        <div class="flex-1 min-w-0">
            {{-- Display Mode --}}
            <div id="answer-display{{ $answer->id }}">
                <div class="prose prose-invert prose-sm max-w-none text-text-secondary leading-relaxed">
                    {!! nl2br(e($answer->body)) !!}
                </div>
            </div>

            {{-- Edit Form (hidden by default) --}}
            @if(Auth::id() === $answer->author_id || optional(Auth::user())->canModerate())
                <div id="answer-form{{ $answer->id }}" class="hidden">
                    <form action="{{ route('answers.update', $answer->id) }}" method="POST" class="ajax-update-answer"
                        data-answer-id="{{ $answer->id }}">
                        @csrf
                        @method('PUT')

                        <textarea name="body" rows="6" required
                            class="w-full bg-zinc-950 border border-zinc-800 text-text-primary p-4 focus:border-accent focus:ring-0 transition-colors text-sm mb-4 resize-y rounded">{{ $answer->body }}</textarea>

                        <div class="flex items-center gap-3 justify-end">
                            <button type="button" onclick="toggleAnswerEdit({{ $answer->id }})"
                                class="px-4 py-2 text-sm font-medium text-text-secondary hover:text-text-primary transition-colors">
                                Cancel
                            </button>
                            <x-button type="submit" variant="primary">
                                Save Changes
                            </x-button>
                        </div>
                    </form>
                </div>
            @endif

            {{-- Action Bar --}}
            @auth
                <div class="flex items-center gap-4 mt-4 pt-4 border-t border-surface-highlight/50">
                    @if(Auth::id() !== $answer->author_id)
                        <button type="button" onclick="openReportModal('{{ route('answers.report', $answer->id) }}')"
                            class="flex items-center gap-1.5 text-xs font-medium text-text-tertiary hover:text-red-400 transition-colors {{ $isRestricted ? 'opacity-50 pointer-events-none' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9" />
                            </svg>
                            Report
                        </button>
                    @endif

                    {{-- Share Link Button --}}
                    <button type="button" onclick="navigator.clipboard.writeText('{{ route('questions.show', $question->id) }}#answer-{{ $answer->id }}')
                 .then(() => window.showToast('Link copied!'))
                 .catch(() => window.showToast('Failed to copy link', 'error'))"
                        class="flex items-center gap-1 text-xs font-medium text-text-tertiary hover:text-accent transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 8a3 3 0 10-2.977-2.63l-4.94 2.47a3 3 0 100 4.319l4.94 2.47a3 3 0 10.895-1.79l-4.94-2.47a3 3 0 002.082-2.829z" />
                                </svg>
                        Share
                    </button>




                    @if(Auth::id() === $answer->author_id || optional(Auth::user())->canModerate())
                        <button type="button" onclick="toggleAnswerEdit({{ $answer->id }})"
                            class="flex items-center gap-1.5 text-xs font-medium text-text-tertiary hover:text-accent transition-colors {{ $isRestricted ? 'opacity-50 pointer-events-none' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit
                        </button>

                        <form action="{{ route('answers.destroy', $answer->id) }}" method="POST"
                            class="ajax-delete-answer inline-flex" data-answer-id="{{ $answer->id }}"
                            onsubmit="return confirm('Delete this answer permanently?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="flex items-center gap-1.5 text-xs font-medium text-text-tertiary hover:text-red-400 transition-colors {{ $isRestricted ? 'opacity-50 pointer-events-none' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Delete
                            </button>
                        </form>
                    @endif
                </div>
            @endauth

            {{-- Comments Section --}}
            <div class="mt-6">
                @include('partials.comments', [
                    'comments' => $answer->paginatedComments ?? $answer->comments,
                    'storeRoute' => route('comments.answer.store', $answer->id)
                ])
            </div>
        </div>
    </div>
</x-card>