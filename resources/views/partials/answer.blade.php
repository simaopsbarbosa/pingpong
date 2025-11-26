<div class="bg-white border rounded-lg p-6 shadow-sm" id="answer-container{{ $answer->id }}">

    <div class="flex items-start gap-4 mb-6">
        <div class="shrink-0">
            @if($answer->author && $answer->author->avatar_url)
                <img src="{{ $answer->author->avatar_url }}" alt="{{ $answer->author->username }}"
                    class="w-12 h-12 rounded-full border border-gray-200">
            @else
                <div
                    class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-lg">
                    {{ $answer->author ? strtoupper(substr($answer->author->username, 0, 1)) : '?' }}
                </div>
            @endif
        </div>

        <div class="flex-1">
            <div class="flex justify-between items-start">
                <h4 class="text-lg font-bold text-gray-900 mb-1">
                    @if($answer->author)
                        <a href="{{ route('users.show', $answer->author->id) }}"
                            class="hover:underline hover:text-blue-600">
                            {{ $answer->author->display_name }}
                        </a>
                    @else
                        [deleted]
                    @endif
                </h4>

                <div class="flex items-center text-sm text-gray-500 gap-4">
                    @if($answer->edited_at != $answer->created_at)
                        <span> Edited {{ $answer->edited_at->format('F j, Y, g:i a') }}</span>
                    @else
                        <span> {{ $answer->created_at->format('F j, Y, g:i a') }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div id="answer-display{{ $answer->id }}">
        <div class="prose max-w-none text-gray-800 mb-4">
            {!! nl2br(e($answer->body)) !!}
        </div>

        @if(Auth::id() === $answer->author_id || Auth::user()->canModerate())
            <div class="flex items-center gap-4 mt-2">
                <button type="button" onclick="toggleAnswerEdit({{ $answer->id }})"
                    class="text-blue-600 hover:text-blue-800 text-sm font-medium px-3 py-1 border border-blue-200 rounded hover:bg-blue-50 transition-colors">
                    Edit
                </button>

                <form action="{{ route('answers.destroy', $answer->id) }}" method="POST" class="ajax-delete-answer"
                    data-answer-id="{{ $answer->id }}" onsubmit="return confirm('Delete this answer permanently?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="text-red-600 hover:text-red-800 text-sm font-medium px-3 py-1 border border-red-200 rounded hover:bg-red-50 transition-colors">
                        Delete
                    </button>
                </form>
            </div>
        @endif
    </div>

    @if(Auth::id() === $answer->author_id || Auth::user()->canModerate())
        <div id="answer-form{{ $answer->id }}" class="hidden">
            <form action="{{ route('answers.update', $answer->id) }}" method="POST" class="ajax-update-answer"
                data-answer-id="{{ $answer->id }}">
                @csrf
                @method('PUT')

                <textarea name="body" rows="6" required
                    class="w-full border-gray-300 rounded-lg p-3 border focus:ring-2 focus:ring-blue-500 shadow-sm">{{ $answer->body }}</textarea>

                <div class="flex items-center gap-2 mt-3 justify-end">
                    <button type="button" onclick="toggleAnswerEdit({{ $answer->id }})"
                        class="px-3 py-1.5 text-sm font-medium text-gray-600 hover:text-gray-800 border rounded hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-1.5 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700 shadow-sm">
                        Update
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>