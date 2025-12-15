<x-card id="answer-container{{ $answer->id }}">
    <div class="flex items-start gap-4">
        @php
            $userAnswerVote = Auth::check() ? $answer->userVote(Auth::id()) : null;
        @endphp
        <div class="flex flex-col items-center pt-1" data-vote-type="answer" data-vote-id="{{ $answer->id }}">
            <button
                class="vote-btn upvote {{ $userAnswerVote && $userAnswerVote->is_positive ? 'text-green-500' : 'text-text-secondary' }} [&:not(.no-hover)]:hover:text-blue-500 transition-all duration-150"
                data-vote-positive="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" class="w-7 h-7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
                </svg>
            </button>
            <div class="flex flex-col items-center py-1">
                <span class="text-s font-semibold text-text-primary vote-score">{{ $answer->vote_score }}</span>
                <span class="text-[10px] text-text-tertiary vote-total">{{ $answer->total_votes }} votes</span>
            </div>
            <button
                class="vote-btn downvote {{ $userAnswerVote && !$userAnswerVote->is_positive ? 'text-red-500' : 'text-text-secondary' }} [&:not(.no-hover)]:hover:text-blue-500 transition-all duration-150"
                data-vote-positive="false">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" class="w-7 h-7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>
        </div>

        <div class="flex-1">
            <div class="flex items-start gap-3 mb-4">
                <div class="shrink-0">
                    @if($answer->author && $answer->author->avatar_url)
                        <img src="{{ $answer->author->avatar_url }}" alt="{{ $answer->author->username }}"
                            class="w-10 h-10 border border-surface-highlight object-cover">
                    @else
                        <div
                            class="w-10 h-10 bg-surface-highlight flex items-center justify-center text-accent font-bold text-sm border border-surface-highlight">
                            {{ $answer->author ? strtoupper(substr($answer->author->username, 0, 1)) : '?' }}
                        </div>
                    @endif
                </div>
                <div class="flex-1">
                    <div class="flex justify-between items-start">
                        <h4 class="text-sm font-bold text-text-primary mb-1">
                            @if($answer->author)
                                <a href="{{ route('users.show', $answer->author->id) }}"
                                    class="hover:text-accent transition-colors">
                                    {{ $answer->author->display_name }}
                                </a>
                            @else
                                <span class="text-text-tertiary">[deleted]</span>
                            @endif
                        </h4>

                        <div class="text-xs text-text-secondary flex flex-col items-end">
                            <span>Created {{ $answer->created_at->format('F j, Y, g:i a') }}</span>
                            @if($answer->edited_at && $answer->edited_at->ne($answer->created_at))
                                <span class="text-text-tertiary">Edited
                                    {{ $answer->edited_at->format('F j, Y, g:i a') }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div id="answer-display{{ $answer->id }}">
                <div class="prose prose-invert prose-sm max-w-none text-text-secondary mb-6">
                    {!! nl2br(e($answer->body)) !!}
                </div>
            </div>

<<<<<<< HEAD
                @auth
                    <div class="flex items-center gap-3 mt-2 border-t border-surface-highlight pt-4">
                        @if(Auth::id() !== $answer->author_id)
                            <button type="button" onclick="openReportModal('{{ route('answers.report', $answer->id) }}')"
                                class="text-xs font-medium text-text-secondary hover:text-red-500 transition-colors uppercase tracking-wide">
                                Report
                            </button>
                        @endif

                        @if(Auth::id() === $answer->author_id || optional(Auth::user())->canModerate())
                            <button type="button" onclick="toggleAnswerEdit({{ $answer->id }})"
                                class="text-xs font-medium text-text-secondary hover:text-accent transition-colors uppercase tracking-wide">
                                Edit
                            </button>

                            <form action="{{ route('answers.destroy', $answer->id) }}" method="POST"
                                class="ajax-delete-answer inline-flex" data-answer-id="{{ $answer->id }}"
                                onsubmit="return confirm('Delete this answer permanently?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-xs font-medium text-red-500 hover:text-red-400 transition-colors uppercase tracking-wide">
                                    Delete
                                </button>
                            </form>
                        @endif
                    </div>
                @endauth
            </div>
=======
            {{-- Action Bar (Report, Edit, Delete) --}}
            @auth
                <div class="flex items-center gap-3 mt-2 border-t border-surface-highlight pt-4">
                    @if(Auth::id() !== $answer->author_id)
                        <button type="button" 
                            onclick="openReportModal('{{ route('answers.report', $answer->id) }}')"
                            class="text-xs font-medium text-text-secondary hover:text-red-500 transition-colors uppercase tracking-wide">
                            Report
                        </button>
                    @endif

                    @if(Auth::id() === $answer->author_id || Auth::user()->canModerate())
                        <button type="button" onclick="toggleAnswerEdit({{ $answer->id }})"
                            class="text-xs font-medium text-text-secondary hover:text-accent transition-colors uppercase tracking-wide">
                            Edit
                        </button>

                        <form action="{{ route('answers.destroy', $answer->id) }}" method="POST"
                            class="ajax-delete-answer inline-flex" data-answer-id="{{ $answer->id }}"
                            onsubmit="return confirm('Delete this answer permanently?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-xs font-medium text-red-500 hover:text-red-400 transition-colors uppercase tracking-wide">
                                Delete
                            </button>
                        </form>
                    @endif
                </div>
            @endauth
>>>>>>> 840d1ec7cdf15d3d0c60d8b16a828a541abfebe1

            {{-- Hidden Edit Form --}}
            @if(Auth::id() === $answer->author_id || optional(Auth::user())->canModerate())
                <div id="answer-form{{ $answer->id }}" class="hidden mt-4">
                    <form action="{{ route('answers.update', $answer->id) }}" method="POST" class="ajax-update-answer"
                        data-answer-id="{{ $answer->id }}">
                        @csrf
                        @method('PUT')

                        <textarea name="body" rows="6" required
                            class="w-full bg-zinc-950 border border-zinc-800 text-text-primary p-4 focus:border-accent focus:ring-0 transition-colors text-sm mb-4 resize-y">{{ $answer->body }}</textarea>

                        <div class="flex items-center gap-3 justify-end">
                            <x-button type="button" onclick="toggleAnswerEdit({{ $answer->id }})" variant="ghost">
                                Cancel
                            </x-button>
                            <x-button type="submit" variant="primary">
                                Update
                            </x-button>
                        </div>
                    </form>
                </div>
            @endif
<<<<<<< HEAD

            <!-- Comments -->
=======
            
            {{-- Comments Section --}}
>>>>>>> 840d1ec7cdf15d3d0c60d8b16a828a541abfebe1
            @include('partials.comments', [
                'comments' => $answer->paginatedComments ?? $answer->comments,
                'storeRoute' => route('comments.answer.store', $answer->id)
            ])
        </div>
    </div>
</x-card>