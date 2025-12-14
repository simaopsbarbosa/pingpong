@extends('layouts.app')

@section('title', 'Edit Question')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-text-primary tracking-tight">Edit Question</h2>
            <a href="{{ route('questions.show', $question->id) }}" class="text-accent hover:text-accent-hover transition-colors flex items-center gap-2" title="Back to Question">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span class="text-sm font-medium uppercase tracking-wide">Back to Question</span>
            </a>
        </div>

        <x-card>
            <form method="POST" action="{{ route('questions.update', $question->id) }}" enctype="multipart/form-data"
                class="space-y-8">
                @csrf
                @method('PUT')

                <div class="space-y-2">
                    <label for="title" class="block text-sm font-medium text-text-primary uppercase tracking-wide">Title</label>
                    <p class="text-xs text-text-secondary">Be specific and imagine you're asking a question to another person.</p>
                    <input id="title" type="text" name="title" value="{{ old('title', $question->title) }}" required
                        autofocus
                        class="w-full bg-zinc-950 border border-zinc-800 text-text-primary px-4 py-2.5 focus:border-accent focus:ring-0 transition-colors placeholder-zinc-700">
                    @error('title')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="body" class="block text-sm font-medium text-text-primary uppercase tracking-wide">Body</label>
                    <p class="text-xs text-text-secondary">Include all the information someone would need to answer your question.</p>
                    <textarea id="body" name="body" rows="8" required
                        class="w-full bg-zinc-950 border border-zinc-800 text-text-primary px-4 py-2.5 focus:border-accent focus:ring-0 transition-colors placeholder-zinc-700">{{ old('body', $question->body) }}</textarea>
                    @error('body')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-text-primary uppercase tracking-wide">Tags</label>
                    <p class="text-xs text-text-secondary">Select one or more tags to categorize your question.</p>

                    <!-- Search/Filter Box -->
                    <input type="text" id="tagSearchEdit" placeholder="Filter tags..."
                        class="w-full bg-zinc-950 border border-zinc-800 text-text-primary px-4 py-2 mb-3 focus:border-accent focus:ring-0 transition-colors placeholder-zinc-700 text-sm"
                        onkeyup="filterTags('tagSearchEdit', 'tagContainerEdit')">

                    <!-- Scrollable Tag Container -->
                    <div id="tagContainerEdit"
                        class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 p-4 border border-zinc-800 bg-zinc-950/50 overflow-y-auto custom-scrollbar"
                        style="max-height: 300px;">
                        @foreach($allTags as $tag)
                            <label
                                class="tag-item flex items-center gap-3 cursor-pointer hover:bg-zinc-900 px-3 py-2 transition-colors border border-transparent hover:border-zinc-800 group"
                                data-tag-name="{{ strtolower($tag->name) }}">
                                <input type="checkbox" name="tags[]" value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', $selectedTagIds)) ? 'checked' : '' }}
                                    class="bg-zinc-900 border-zinc-700 text-accent focus:ring-accent/50 focus:ring-offset-zinc-950 rounded-none w-4 h-4 transition-colors">
                                <span class="text-sm text-text-secondary group-hover:text-text-primary truncate font-mono">{{ $tag->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('tags')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="attachment" class="block text-sm font-medium text-text-primary uppercase tracking-wide">Attachment (Optional)</label>
                    @if($question->attachments->count() > 0)
                        <div class="mb-2 p-3 bg-zinc-900/50 border border-zinc-800">
                            <p class="text-xs text-text-secondary mb-2 uppercase tracking-wider">Current attachments:</p>
                            @foreach($question->attachments as $attachment)
                                <p class="text-sm text-text-primary flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 bg-accent inline-block"></span>
                                    {{ basename($attachment->file_path) }}
                                </p>
                            @endforeach
                        </div>
                    @endif
                    <input id="attachment" type="file" name="attachment" accept="image/jpeg,image/png,image/gif,image/webp"
                        class="w-full bg-zinc-950 border border-zinc-800 text-text-secondary file:mr-4 file:py-2 file:px-4 file:border-0 file:text-xs file:font-semibold file:bg-zinc-900 file:text-accent hover:file:bg-zinc-800 transition-colors cursor-pointer text-sm">
                    <p class="text-xs text-text-secondary mt-1">Upload a new image to replace existing attachments. Supported formats: JPG, PNG, GIF, WEBP. Max size: 2MB</p>
                    @error('attachment')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-4 pt-4 border-t border-surface-highlight">
                    <x-button href="{{ route('questions.show', $question->id) }}" variant="ghost">
                        Cancel
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Update Question
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection