<x-card class="hover:border-accent/50 transition-colors group">
    <div class="flex items-start gap-4">
        <!-- Author Avatar -->
        <div class="shrink-0">
            <div class="flex flex-col items-center gap-2">
            @if($question->author && $question->author->avatar_url)
                <img src="{{ $question->author->avatar_url }}" alt="{{ $question->author->username }}"
                class="w-10 h-10 border border-surface-highlight object-cover">
            @else
                <div
                class="w-10 h-10 bg-surface-highlight flex items-center justify-center text-accent font-bold text-sm border border-surface-highlight">
                {{ $question->author ? strtoupper(substr($question->author->username, 0, 1)) : '?' }}
                </div>
            @endif
            
            <!-- Vote Score and Count -->
            <div class="flex flex-col items-center">
                <span class="text-sm font-semibold text-text-primary">{{ $question->vote_score }}</span>
                <span class="text-[10px] text-text-tertiary">{{ $question->total_votes }} votes</span>
            </div>
            </div>
        </div>

        <!-- Content -->
        <div class="flex-1 min-w-0">
            <div class="flex items-center justify-between mb-1">
                <div class="flex items-center gap-3 flex-1 min-w-0">
                    <h3
                        class="text-lg font-semibold text-text-primary group-hover:text-accent transition-colors truncate">
                        <a href="{{ route('questions.show', $question->id) }}">{{ $question->title }}</a>
                    </h3>
                    @if($question->accepted_answer_id)
                        <span class="bg-green-900/30 text-green-400 text-xs font-bold px-2 py-0.5 rounded border border-green-500/50 inline-flex items-center gap-1 shrink-0 -mb-0.5">
                            Solved
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="w-3 h-3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 12l5 5L20 6" />
                            </svg>
                        </span>
                    @endif
                </div>
                <span class="text-xs text-text-secondary shrink-0 ml-2">{{ $question->created_at->diffForHumans() }}</span>
            </div>

            <p class="text-xs text-text-secondary mb-3">
                Posted by
                @if($question->author)
                    <a href="{{ route('users.show', $question->author->id) }}"
                        class="font-medium text-text-primary hover:text-accent transition-colors">
                        {{ $question->author->display_name }}
                    </a>
                @else
                    <span class="font-medium text-text-tertiary">[deleted]</span>
                @endif
            </p>

            <p class="text-sm text-text-secondary line-clamp-3 mb-4 leading-relaxed">
                {{ Str::limit($question->body, 200) }}
            </p>

            <!-- Tags -->
            <div class="flex items-center justify-between mt-4">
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
                    @if($question->attachments_count > 0)
                        <span class="flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13">
                                </path>
                            </svg>
                            {{ $question->attachments_count }} Attachment{{ $question->attachments_count > 1 ? 's' : '' }}
                        </span>
                    @endif

                    @if($showAnswerCount ?? false)
                        <span class="{{ $question->answers_count > 0 ?: '' }} flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                </path>
                            </svg>
                            {{ $question->answers_count }} {{ Str::plural('Answer', $question->answers_count) }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-card>