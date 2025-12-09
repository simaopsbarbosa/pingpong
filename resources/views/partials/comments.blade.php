<div class="mt-6 border-t border-surface-highlight pt-4">
    @if($comments->count() > 0)
        <ul class="space-y-3 mb-4">
            @foreach($comments as $comment)
                <li class="text-sm group border-b border-surface-highlight/50 pb-2 last:border-0 last:pb-0">
                    <div class="text-text-primary">
                        {!! nl2br(e($comment->body)) !!}
                        <span class="text-text-secondary mx-1">–</span>
                        <a href="{{ route('users.show', $comment->author->id) }}" class="text-accent hover:underline font-medium">
                            {{ $comment->author->display_name }}
                        </a>
                        <span class="text-text-tertiary text-xs ml-1" title="{{ $comment->created_at }}">
                            {{ $comment->created_at->diffForHumans() }}
                        </span>
                    </div>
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
