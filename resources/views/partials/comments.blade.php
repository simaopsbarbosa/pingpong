<div class="mt-6 border-t border-surface-highlight pt-4">
    <ul class="space-y-3 mb-4" id="comments-list-{{ $parentId ?? 'default' }}">
        @foreach($comments as $comment)
            @include('partials.comment-item', ['comment' => $comment])
        @endforeach
    </ul>

    @if($comments instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator && $comments->hasPages())
        <div class="mb-4 flex justify-center text-xs">
            {{ $comments->links('partials.simple-pagination') }}
        </div>
    @endif

    @if(Auth::check() && !Auth::user()->isBlocked() && !Auth::user()->isSuspended())
        <form action="{{ $storeRoute }}" method="POST" class="mt-2 ajax-post-comment">
            @csrf
            <div class="flex gap-2 items-start">
                <textarea name="body" rows="1" required maxlength="300"
                    class="flex-1 bg-zinc-950 border border-zinc-800 text-text-primary px-3 py-2 text-sm focus:border-accent focus:ring-0 transition-colors placeholder-zinc-700 min-h-[38px]"
                    placeholder="Add a comment...">{{ old('body') }}</textarea>
                <button type="submit" class="text-xs uppercase font-bold text-accent hover:text-white px-3 py-2 border border-transparent hover:border-accent transition-colors shrink-0">
                    Add Comment
                </button>
            </div>
        </form>
    @elseif(Auth::check() && (Auth::user()->isBlocked() || Auth::user()->isSuspended()))
        <div class="mt-2 text-xs text-red-400">
            You are forbidden from commenting.
        </div>
    @else
        <div class="mt-2 text-xs text-text-tertiary">
            <a href="{{ route('login') }}" class="text-accent hover:underline">Log in</a> to add a comment.
        </div>
    @endif
</div>