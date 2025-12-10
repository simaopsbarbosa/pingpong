<div class="mt-6 border-t border-surface-highlight pt-4">
    @if($comments->count() > 0)
        <ul class="space-y-3 mb-4">
            @foreach($comments as $comment)
                <li id="comment-{{ $comment->id }}" class="text-sm group border-b border-surface-highlight/50 pb-2 last:border-0 last:pb-0">
                    <div id="comment-display-{{ $comment->id }}" class="flex justify-between items-start">
                    <div class="text-text-primary">
                        {!! nl2br(e($comment->body)) !!}
                        <span class="text-text-secondary mx-1">–</span>
                        <a href="{{ route('users.show', $comment->author->id) }}" class="text-accent hover:underline font-medium">
                            {{ $comment->author->display_name }}
                        </a>
                        @if($comment->edited_at && $comment->edited_at->ne($comment->created_at))
                            <span class="text-text-tertiary">Edited {{ $comment->edited_at->diffForHumans() }}</span>
                        @else
                            <span class="text-text-tertiary">Created {{ $comment->created_at->diffForHumans() }}</span>    
                        @endif
                    </div>
                    @if(Auth::id() === $comment->author_id || optional(Auth::user())->canModerate())
                            <div class="flex gap-2 ml-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button type="button" onclick="toggleCommentEdit({{ $comment->id }})" 
                                        class="text-text-tertiary hover:text-accent text-xs uppercase font-bold tracking-wide">
                                    Edit
                                </button>

                                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" 
                                      onsubmit="return confirm('Delete this comment?');" class="flex">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-400 text-xs font-bold uppercase tracking-wide">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>

                   @if(Auth::id() === $comment->author_id || optional(Auth::user())->canModerate())
                        <div id="comment-form-{{ $comment->id }}" 
                             class="{{ $errors->has('body') && old('comment_id') == $comment->id ? '' : 'hidden' }} mt-2">
                            
                            <form action="{{ route('comments.update', $comment->id) }}" method="POST">
                                @csrf
                                @method('PUT') <input type="hidden" name="comment_id" value="{{ $comment->id }}">
                                
                                <div class="flex gap-2 items-start">
                                    <textarea name="body" rows="1" required maxlength="300"
                                        class="flex-1 bg-zinc-950 border border-zinc-800 text-text-primary px-3 py-2 text-sm focus:border-accent focus:ring-0 transition-colors min-h-[38px]"
                                    >{{ old('comment_id') == $comment->id ? old('body') : $comment->body }}</textarea>
                                    
                                    <div class="flex flex-col gap-1">
                                        <button type="submit" class="text-xs uppercase font-bold text-accent hover:text-white px-2 py-1 border border-transparent hover:border-accent transition-colors">
                                            Save
                                        </button>
                                        <button type="button" onclick="toggleCommentEdit({{ $comment->id }})" 
                                                class="text-xs text-text-tertiary hover:text-text-primary">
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
            @endforeach
        </ul>
                        
        @if($comments instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator && $comments->hasPages())
            <div class="mb-4 flex justify-center text-xs">
                {{ $comments->links('partials.simple-pagination') }}
            </div>
        @endif
    @endif

    @auth
        <form action="{{ $storeRoute }}" method="POST" class="mt-2">
            @csrf
            <div class="flex gap-2 items-start">
                <textarea name="body" rows="1" required maxlength="300"
                    class="flex-1 bg-zinc-950 border border-zinc-800 text-text-primary px-3 py-2 text-sm focus:border-accent focus:ring-0 transition-colors placeholder-zinc-700 min-h-[38px]"
                    placeholder="Add a comment..."></textarea>
                <button type="submit" class="text-xs uppercase font-bold text-accent hover:text-white px-3 py-2 border border-transparent hover:border-accent transition-colors shrink-0">
                    Add Comment
                </button>
            </div>
        </form>
    @else
        <div class="mt-2 text-xs text-text-tertiary">
            <a href="{{ route('login') }}" class="text-accent hover:underline">Log in</a> to add a comment.
        </div>
    @endauth
</div>
