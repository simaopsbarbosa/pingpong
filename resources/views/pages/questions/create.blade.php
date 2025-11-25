@extends('layouts.app')

@section('title', 'Ask a Question')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-bold text-gray-800">Ask a Question</h2>
            <a href="{{ route('feed') }}" class="text-blue-600 hover:underline">
                ← Back to Feed
            </a>
        </div>

        <div class="bg-white border rounded-lg p-6">
            <form method="POST" action="{{ route('questions.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <label for="title" class="block mb-1 font-medium text-gray-700">Title</label>
                    <p class="text-sm text-gray-500 mb-2">Be specific and imagine you’re asking a question to another
                        person.</p>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required autofocus
                        class="w-full border-gray-300 p-2 border focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="e.g. How do I filter an array in JavaScript?">
                    @error('title')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="body" class="block mb-1 font-medium text-gray-700">Body</label>
                    <p class="text-sm text-gray-500 mb-2">Include all the information someone would need to answer your
                        question.</p>
                    <textarea id="body" name="body" rows="10" required
                        class="w-full border-gray-300 p-2 border focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Explain your problem...">{{ old('body') }}</textarea>
                    @error('body')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="tags" class="block mb-1 font-medium text-gray-700">Tags</label>
                    <p class="text-sm text-gray-500 mb-2">Select tags to categorize your question (hold Ctrl/Cmd to select multiple).</p>
                    <select id="tags" name="tags[]" multiple size="8"
                        class="w-full border-gray-300 p-2 border focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @foreach($allTags as $tag)
                            <option value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', [])) ? 'selected' : '' }}>
                                {{ $tag->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('tags')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="attachment" class="block mb-1 font-medium text-gray-700">Attachment (Optional)</label>
                    <input id="attachment" type="file" name="attachment" accept="image/jpeg,image/png,image/gif,image/webp"
                        class="w-full border-gray-300 p-2 border focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <p class="text-sm text-gray-500 mt-1">Supported formats: JPG, PNG, GIF, WEBP. Max size: 2MB</p>
                    @error('attachment')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-end">
                    <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Post Question
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection