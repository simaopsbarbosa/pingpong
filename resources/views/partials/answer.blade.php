<x-card id="answer-container{{ $answer->id }}">
    <div class="flex items-start gap-4 mb-6">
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
                        <span class="text-text-tertiary">Edited {{ $answer->edited_at->format('F j, Y, g:i a') }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div id="answer-display{{ $answer->id }}">
        <div class="prose prose-invert prose-sm max-w-none text-text-secondary mb-6">
            {!! nl2br(e($answer->body)) !!}
        </div>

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
    </div>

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
        
                <!-- Comments -->
                @include('partials.comments', [
                    'comments' => $answer->paginatedComments ?? $answer->comments,
                    'storeRoute' => route('comments.answer.store', $answer->id)
                ])
            </x-card>
            