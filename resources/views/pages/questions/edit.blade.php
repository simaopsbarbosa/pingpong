@extends('layouts.app')

@section('title', 'Edit Question')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-bold text-gray-800">Edit Question</h2>
            <a href="{{ route('questions.show', $question->id) }}" class="text-blue-600 hover:underline">
                ← Back to Question
            </a>
        </div>

        <div class="bg-white border rounded-lg p-6">
            <form method="POST" action="{{ route('questions.update', $question->id) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="block mb-1 font-medium text-gray-700">Title</label>
                    <p class="text-sm text-gray-500 mb-2">Be specific and imagine you're asking a question to another person.</p>
                    <input id="title" type="text" name="title" value="{{ old('title', $question->title) }}" required autofocus
                        class="w-full border-gray-300 p-2 border focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('title')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="body" class="block mb-1 font-medium text-gray-700">Body</label>
                    <p class="text-sm text-gray-500 mb-2">Include all the information someone would need to answer your
                        question.</p>
                    <textarea id="body" name="body" rows="8" required
                        class="w-full border-gray-300 p-2 border focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('body', $question->body) }}</textarea>
                    @error('body')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block mb-1 font-medium text-gray-700">Tags</label>
                    <p class="text-sm text-gray-500 mb-3">Select one or more tags to categorize your question.</p>
                    
                    <!-- Search/Filter Box -->
                    <input type="text" id="tagSearchEdit" placeholder="Search tags..." 
                        class="w-full px-4 py-2 mb-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        onkeyup="filterTags('tagSearchEdit', 'tagContainerEdit')">
                    
                    <!-- Scrollable Tag Container -->
                    <div id="tagContainerEdit" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 p-4 border border-gray-300 rounded-lg bg-gray-50 overflow-y-auto" style="max-height: 400px;">
                        @foreach($allTags as $tag)
                            <label class="tag-item flex items-center space-x-2 cursor-pointer hover:bg-white px-2 py-1.5 rounded transition-colors" data-tag-name="{{ strtolower($tag->name) }}">
                                <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                    {{ in_array($tag->id, old('tags', $selectedTagIds)) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 flex-shrink-0">
                                <span class="text-sm text-gray-700 truncate">{{ $tag->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('tags')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="attachment" class="block mb-1 font-medium text-gray-700">Attachment (Optional)</label>
                    @if($question->attachments->count() > 0)
                        <div class="mb-2 p-3 bg-gray-50 border border-gray-200 rounded">
                            <p class="text-sm text-gray-600 mb-1">Current attachments:</p>
                            @foreach($question->attachments as $attachment)
                                <p class="text-sm text-gray-700">• {{ basename($attachment->file_path) }}</p>
                            @endforeach
                        </div>
                    @endif
                    <input id="attachment" type="file" name="attachment" accept="image/jpeg,image/png,image/gif,image/webp"
                        class="w-full border-gray-300 p-2 border focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <p class="text-sm text-gray-500 mt-1">Upload a new image to replace existing attachments. Supported formats: JPG, PNG, GIF, WEBP. Max size: 2MB</p>
                    @error('attachment')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('questions.show', $question->id) }}"
                        class="px-6 py-2 border border-gray-300 rounded hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        Cancel
                    </a>
                    <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Update Question
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function filterTags(searchInputId, containerId) {
            const input = document.getElementById(searchInputId);
            const filter = input.value.toLowerCase();
            const container = document.getElementById(containerId);
            const labels = container.getElementsByClassName('tag-item');
            
            for (let i = 0; i < labels.length; i++) {
                const tagName = labels[i].getAttribute('data-tag-name');
                if (tagName.includes(filter)) {
                    labels[i].style.display = 'flex';
                } else {
                    labels[i].style.display = 'none';
                }
            }
        }
    </script>
@endsection
