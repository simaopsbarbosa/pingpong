<li id="comment-{{ $comment->id }}"
    class="text-sm group border-b border-surface-highlight/50 pb-2 last:border-0 last:pb-0">
    @php
        $isRestricted = Auth::check() && (Auth::user()->isBlocked() || Auth::user()->isSuspended());
    @endphp
    <div id="comment-display-{{ $comment->id }}" class="flex justify-between items-baseline">
        <div class="text-text-primary">
            <span class="comment-content">{!! nl2br(e($comment->body)) !!}</span>
            <span class="text-text-secondary mx-1">–</span>
            @if($comment->author)
                <a href="{{ route('users.show', $comment->author->id) }}" class="text-accent hover:underline font-medium">
                    {{ $comment->author->display_name }}
                </a>
            @else
                <span class="text-text-tertiary font-medium italic">[deleted]</span>
            @endif
            @if($comment->edited_at && $comment->edited_at->ne($comment->created_at))
                <span class="text-text-tertiary pl-2 comment-timestamp">Edited
                    {{ $comment->edited_at->diffForHumans() }}</span>
            @else
                <span class="text-text-tertiary pl-2 comment-timestamp">Created
                    {{ $comment->created_at->diffForHumans() }}</span>
            @endif
        </div>
        @auth
            <div class="flex gap-2 ml-2 opacity-0 group-hover:opacity-100 transition-opacity">
                @if(Auth::id() !== $comment->author_id)
                    <x-button type="button" onclick="openReportModal('{{ route('comments.report', $comment->id) }}')"
                        variant="ghost"
                        class="!p-0 !text-xs !uppercase !font-bold !tracking-wide !text-text-tertiary hover:!text-red-500"
                        :disabled="$isRestricted">
                        Report
                    </x-button>
                @endif

                @if(Auth::id() === $comment->author_id || Auth::user()->canModerate())
                    <x-button type="button" onclick="toggleCommentEdit({{ $comment->id }})" variant="ghost"
                        class="!p-0 !text-xs !uppercase !font-bold !tracking-wide !text-text-tertiary hover:!text-accent"
                        :disabled="$isRestricted">
                        Edit
                    </x-button>

                    <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" class="ajax-delete-comment flex"
                        data-comment-id="{{ $comment->id }}">
                        @csrf
                        @method('DELETE')
                        <x-button type="submit" variant="ghost"
                            class="!p-0 !text-xs !uppercase !font-bold !tracking-wide !text-red-500 hover:!text-red-400"
                            :disabled="$isRestricted">
                            Delete
                        </x-button>
                    </form>
                @endif
            </div>
        @endauth
    </div>

    @if(Auth::id() === $comment->author_id || optional(Auth::user())->canModerate())
        <div id="comment-form-{{ $comment->id }}"
            class="{{ $errors->has('body') && old('comment_id') == $comment->id ? '' : 'hidden' }} mt-2">

            <form action="{{ route('comments.update', $comment->id) }}" method="POST" class="ajax-update-comment"
                data-comment-id="{{ $comment->id }}">
                @csrf
                @method('PUT') <input type="hidden" name="comment_id" value="{{ $comment->id }}">

                <div class="flex gap-2 items-baseline">
                    <textarea name="body" rows="1" required maxlength="300"
                        class="flex-1 bg-zinc-950 border border-zinc-800 text-text-primary px-3 py-2 text-sm focus:border-accent focus:ring-0 transition-colors min-h-[38px]">{{ old('comment_id') == $comment->id ? old('body') : $comment->body }}</textarea>

                    <div class="flex flex-row gap-2">
                        <button type="submit"
                            class="text-xs uppercase font-bold text-accent hover:text-white mx-2 px-2 py-1 border border-transparent hover:border-accent transition-colors">
                            Save
                        </button>
                        <button type="button" onclick="toggleCommentEdit({{ $comment->id }})"
                            class="text-xs text-text-tertiary hover:text-text-primary uppercase font-bold tracking-wide px-2 py-1">
                            Cancel
                        </button>
                    </div>
                </div>

                @if(old('comment_id') == $comment->id)
                    @error('body')
                        <span class="text-red-500 text-xs block mt-1">{{ $message }}</span>
                    @enderror
                @endif
            </form>
        </div>
    @endif
</li>