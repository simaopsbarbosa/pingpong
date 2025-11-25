<div class="bg-white border rounded-lg p-6 hover:shadow-md transition-shadow">
    <div class="flex items-start gap-4">
        <!-- Author Avatar -->
        <div class="shrink-0">
            @if($question->author && $question->author->avatar_url)
                <img src="{{ $question->author->avatar_url }}" alt="{{ $question->author->username }}"
                    class="w-10 h-10 rounded-full border border-gray-200">
            @else
                <div
                    class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-sm">
                    {{ $question->author ? strtoupper(substr($question->author->username, 0, 1)) : '?' }}
                </div>
            @endif
        </div>

        <!-- Content -->
        <div class="flex-1">
            <div class="flex items-center justify-between mb-1">
                <h3 class="text-xl font-bold text-blue-600 hover:underline">
                    <a href="{{ route('questions.show', $question->id) }}">{{ $question->title }}</a>
                </h3>
                <span class="text-sm text-gray-500">{{ $question->created_at->diffForHumans() }}</span>
            </div>

            <p class="text-sm text-gray-600 mb-2">
                Posted by
                @if($question->author)
                    <a href="{{ route('users.show', $question->author->id) }}"
                        class="font-medium text-gray-800 hover:underline hover:text-blue-600">
                        {{ $question->author->display_name }}
                    </a>
                @else
                    <span class="font-medium text-gray-800">[deleted]</span>
                @endif
            </p>

            <p class="text-gray-700 line-clamp-3">
                {{ Str::limit($question->body, 200) }}
            </p>

            <!-- Tags -->
            @if($question->tags && $question->tags->count() > 0)
                <div class="mt-3 flex flex-wrap gap-1.5">
                    @foreach($question->tags as $tag)
                        <span
                            class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-700 border border-blue-200">
                            {{ $tag->name }}
                        </span>
                    @endforeach
                </div>
            @endif

            @if($question->attachments_count > 0)
                <div class="mt-3 text-sm text-gray-500">
                    {{ $question->attachments_count }} {{ Str::plural('Attachment', $question->attachments_count) }}
                </div>
            @endif
        </div>
    </div>
</div>