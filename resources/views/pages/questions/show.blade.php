@extends('layouts.primary')

@section('title', $question->title)

@section('main-title', 'Question Discussion')
@section('main-subtitle', 'View details and contribute to the conversation')

@section('main-content')
        <div class="flex items-center justify-between mb-6">
            <a href="{{ Auth::check() ? route('feed') : route('top') }}"
                class="text-text-secondary hover:text-accent text-sm font-medium transition-colors uppercase tracking-wide flex items-center gap-2">
                <span>←</span> Back
            </a>
        </div>

        <x-card>
            <!-- Header -->
            <div class="flex items-start gap-4 mb-8">
                <div class="flex flex-col">
                    <div class="shrink-0">
                        @if($question->author && $question->author->avatar_url)
                            <img src="{{ $question->author->avatar_url }}" alt="{{ $question->author->username }}"
                                class="w-12 h-12 border border-surface-highlight object-cover">
                        @else
                            <div
                                class="w-12 h-12 bg-surface-highlight flex items-center justify-center text-accent font-bold text-lg border border-surface-highlight">
                                {{ $question->author ? strtoupper(substr($question->author->username, 0, 1)) : '?' }}
                            </div>
                        @endif
                    </div>
                    @php
                        $userVote = Auth::check() ? $question->userVote(Auth::id()) : null;
                        $isRestricted = Auth::check() && (Auth::user()->isBlocked() || Auth::user()->isSuspended());
                    @endphp
                    @if(Auth::check())
                        <div class="flex flex-col items-center mt-2 w-12" data-vote-type="question" data-vote-id="{{ $question->id }}">
                            <button class="vote-btn upvote {{ $isRestricted ? 'text-gray-400 cursor-not-allowed' : ($userVote && $userVote->is_positive ? 'text-green-500' : 'text-text-secondary') }} {{ !$isRestricted ? '[&:not(.no-hover)]:hover:text-blue-500' : '' }} transition-all duration-150" 
                                data-vote-positive="true" {{ $isRestricted ? 'disabled' : '' }}>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-8 h-8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
                                </svg>
                            </button>
                            <span class="text-sm font-semibold text-text-primary vote-score">{{ $question->vote_score }}</span>
                            <button class="vote-btn downvote {{ $isRestricted ? 'text-gray-400 cursor-not-allowed' : ($userVote && !$userVote->is_positive ? 'text-red-500' : 'text-text-secondary') }} {{ !$isRestricted ? '[&:not(.no-hover)]:hover:text-blue-500' : '' }} transition-all duration-150" 
                                data-vote-positive="false" {{ $isRestricted ? 'disabled' : '' }}>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-8 h-8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </button>
                            <span class="text-xs text-text-tertiary vote-total">{{ $question->total_votes }} votes</span>
                        </div>
                    @else
                        <div class="flex flex-col items-center mt-2 w-12">
                            <button class="vote-btn upvote text-gray-400 cursor-not-allowed" disabled>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-8 h-8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
                                </svg>
                            </button>
                            <span class="text-sm font-semibold text-text-primary vote-score">{{ $question->vote_score }}</span>
                            <button class="vote-btn downvote text-gray-400 cursor-not-allowed" disabled>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-8 h-8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </button>
                            <span class="text-xs text-text-tertiary vote-total">{{ $question->total_votes }} votes</span>
                        </div>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex flex-col md:flex-row md:items-start justify-between gap-4 mb-2">
                        <div class="flex items-center gap-3 flex-wrap">
                            <h1 class="text-2xl font-bold text-text-primary leading-tight">{{ $question->title }}</h1>
                            @if($question->accepted_answer_id)
                                <span class="bg-green-900/30 text-green-400 text-sm font-bold px-2.5 py-1 rounded border border-green-500/50 inline-flex items-center gap-1.5 shrink-0 mb-1" id="solved-badge">
                                    Solved
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="w-3.5 h-3.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 12l5 5L20 6" />
                                    </svg>
                                </span>
                            @endif
                        </div>

                        <div class="flex gap-2 shrink-0">
                            @php
                                $isFollowing = Auth::check() && Auth::user()->followedQuestions()->where('question_id', $question->id)->exists();
                            @endphp
                            <form action="{{ route('questions.follow', $question->id) }}" method="POST"
                                class="ajax-follow-question" data-question-id="{{ $question->id }}">
                                @csrf
                                @if($isFollowing)
                                    <button type="submit"
                                        class="px-3 py-1.5 text-sm font-medium text-text-secondary bg-surface-highlight rounded hover:bg-surface-highlight/80 hover:text-text-primary transition-colors flex items-center gap-1.5"
                                        title="Unfollow question">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                        </svg>
                                        Following
                                    </button>
                                @else
                                    <button type="submit"
                                        class="px-3 py-1.5 text-sm font-medium text-white bg-accent rounded hover:bg-accent-hover transition-colors flex items-center gap-1.5"
                                        title="Follow question">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Follow
                                    </button>
                                @endif
                            </form>
                            
                            @if(Auth::check() && Auth::id() !== $question->author_id)
                                <x-button type="button" 
                                    onclick="openReportModal('{{ route('questions.report', $question->id) }}')"
                                    variant="secondary"
                                    class="py-1! px-3! text-xs! hover:text-red-500 hover:border-red-500">
                                    Report
                                </x-button>
                            @endif

                            <x-button type="button"
                                onclick="navigator.clipboard.writeText('{{ route('questions.show', $question->id) }}').then(() => { 
                                    window.dispatchEvent(new CustomEvent('copied-to-clipboard', { detail: { message: 'Link copied!' } })); 
                                    const toast = document.createElement('div');
                                    toast.textContent = 'Link copied!';
                                    toast.className = 'copied-toast fixed top-12 left-1/2 -translate-x-1/2 bg-accent text-white px-4 py-2 rounded-lg shadow-lg z-50 opacity-100 transition-opacity duration-200';
                                    document.body.appendChild(toast);
                                    setTimeout(() => { toast.classList.add('opacity-0'); }, 1800);
                                    setTimeout(() => { toast.remove(); }, 2000);
                                });"
                                variant="secondary"
                                class="py-1! px-3! text-xs! flex items-center gap-1">
                                Share
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 8a3 3 0 10-2.977-2.63l-4.94 2.47a3 3 0 100 4.319l4.94 2.47a3 3 0 10.895-1.79l-4.94-2.47a3 3 0 002.082-2.829z" /></svg>
                            </x-button>

                            @if(Auth::id() === $question->author_id || optional(Auth::user())->canModerate())
                                <x-button href="{{ route('questions.edit', $question->id) }}" variant="secondary"
                                    class="py-1! px-3! text-xs! flex items-center gap-1"
                                    :disabled="$isRestricted">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 112.828 2.828L11.828 15.828a2 2 0 01-2.828 0L9 13zm-6 6h6" /></svg>
                                    Edit
                                </x-button>
                                <form action="{{ route('questions.destroy', $question->id) }}" method="POST"
                                    class="ajax-delete-question"
                                    onsubmit="return confirm('Are you sure you want to delete this question?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-flex items-center justify-center px-3 py-1 text-xs font-medium text-red-500 border border-red-900/30 hover:bg-red-900/20 transition-colors uppercase tracking-wider h-full gap-1"
                                        :disabled="$isRestricted">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2" /></svg>
                                        Delete
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div
                        class="flex flex-col items-start text-xs text-text-secondary gap-2 border-b border-surface-highlight pb-4 mb-6">
                        <span>Posted by
                            @if($question->author)
                                <a href="{{ route('users.show', $question->author->id) }}"
                                    class="font-medium text-text-primary hover:text-accent transition-colors">
                                    {{ $question->author->display_name }}
                                </a>
                            @else
                                <span class="font-medium text-text-tertiary">[deleted]</span>
                            @endif
                        </span>
                        <div class="flex items-center gap-2 text-text-tertiary">
                            <span>{{ $question->created_at->diffForHumans() }}</span>
                            @if($question->edited_at && $question->edited_at->ne($question->created_at))
                                <span class="text-zinc-600">•</span>
                                <span class="italic">edited {{ $question->edited_at->diffForHumans() }}</span>
                            @endif
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="prose prose-invert max-w-none text-text-primary mb-8">
                        {!! nl2br(e($question->body)) !!}
                    </div>

                    <!-- Tags -->
                    @if($question->tags->count() > 0)
                        <div>
                            <div class="flex flex-wrap gap-2">
                                @foreach($question->tags as $tag)
                                    <x-tag>{{ $tag->name }}</x-tag>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Attachments -->
                    @if($question->attachments->count() > 0)
                        <div class="border-t border-surface-highlight mt-6 pt-6">
                            <h3 class="text-sm font-semibold text-text-secondary uppercase tracking-wider mb-4">Attachments</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach($question->attachments as $attachment)
                                    @php
                                        $extension = pathinfo($attachment->file_path, PATHINFO_EXTENSION);
                                        $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                    @endphp

                                    <div
                                        class="border border-surface-highlight bg-zinc-950 p-1 group hover:border-accent/50 transition-colors">
                                        @if($isImage)
                                            <a href="{{ $attachment->file_url }}" target="_blank">
                                                <img src="{{ $attachment->file_url }}" alt="Attachment"
                                                    class="w-full h-48 object-contain bg-zinc-950">
                                            </a>
                                        @else
                                            <div class="p-4 flex items-center gap-3 h-full">
                                                <svg class="w-8 h-8 text-text-secondary group-hover:text-accent transition-colors"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                    </path>
                                                </svg>
                                                <div class="flex-1 truncate">
                                                    <a href="{{ $attachment->file_url }}" target="_blank"
                                                        class="text-text-primary hover:text-accent font-medium text-sm transition-colors block truncate">
                                                        {{ basename($attachment->file_path) }}
                                                    </a>
                                                    <p class="text-xs text-text-secondary uppercase mt-0.5">{{ $extension }} File</p>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Comments -->
            @include('partials.comments', [
                'comments' => $questionComments,
                'storeRoute' => route('comments.question.store', $question->id)
            ])
        </x-card>

        <div class="mt-12">
            <div class="flex items-center gap-2 mb-6">
                <h3 class="text-xl font-bold text-text-primary" id="answers-count">
                    {{ $question->answers->count() }}
                </h3>
                <span class="text-lg text-text-secondary font-normal" id="answers-label">{{ Str::plural('Answer', $question->answers->count()) }}</span>
            </div>

            <div class="space-y-6" id="answers-list">
                @foreach($answers as $answer)
                    @include('partials.answer', ['answer' => $answer, 'question' => $question])
                @endforeach
            </div>
        </div>


        <div class="mt-8 border-t border-surface-highlight pt-8">
            <h3 class="text-lg font-bold text-text-primary mb-4">Your Answer</h3>

            @if(Auth::check() && !Auth::user()->isBlocked() && !Auth::user()->isSuspended())
                <form action="{{ route('answers.store', $question->id) }}" method="POST" class="ajax-post-answer">
                    @csrf
                    <div class="mb-4">
                        <textarea name="body" rows="5" required
                            class="w-full bg-zinc-950 border border-zinc-800 text-text-primary p-4 focus:border-accent focus:ring-0 transition-colors text-sm placeholder-zinc-700"
                            placeholder="Type your answer here..."></textarea>
                        @error('body')
                            <span class="text-red-500 text-xs mt-1 block uppercase tracking-wide">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <x-button type="submit" variant="primary">
                            Post Answer
                        </x-button>
                    </div>
                </form>
            @elseif(Auth::check() && (Auth::user()->isBlocked() || Auth::user()->isSuspended()))
                <div class="bg-red-900/20 border border-red-900 p-4 text-red-400 text-sm">
                    You are forbidden from answering questions.
                </div>
            @else
                <div class="bg-surface-highlight/20 border border-surface-highlight p-6 text-center">
                    <p class="text-text-secondary mb-4">You must be logged in to answer this question.</p>
                    <div class="flex justify-center gap-4">
                        <x-button href="{{ route('login') }}" variant="primary">Log In</x-button>
                        <x-button href="{{ route('register') }}" variant="secondary">Sign Up</x-button>
                    </div>
                </div>
            @endif
        </div>
@endsection