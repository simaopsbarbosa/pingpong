@extends('layouts.app')

@section('title', 'Merge Tag - Admin')

@section('content')
    <div class="max-w-2xl mx-auto space-y-6">
        <!-- Header -->
        <div>
            <h2 class="text-3xl font-bold text-text-primary">Merge Tag: {{ $tag->name }}</h2>
            <p class="text-text-secondary mt-1">Combine this tag with another and transfer all questions</p>
        </div>

        <!-- Breadcrumb -->
        <nav class="text-sm text-text-secondary">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-accent transition-colors">Admin</a>
            <span class="mx-2">›</span>
            <a href="{{ route('admin.tags.index') }}" class="hover:text-accent transition-colors">Tags</a>
            <span class="mx-2">›</span>
            <a href="{{ route('admin.tags.show', $tag) }}" class="hover:text-accent transition-colors">{{ $tag->name }}</a>
            <span class="mx-2">›</span>
            <span class="text-text-primary">Merge</span>
        </nav>

        <!-- Error Messages -->
        @if($errors->any())
            <div class="bg-red-900/20 border-l-4 border-red-500/50 p-4">
                <ul class="list-disc list-inside text-red-200">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Source Tag Info -->
        <div class="bg-blue-900/20 border-l-4 border-blue-500/50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-blue-300 mb-2">Source Tag</h3>
            <div class="space-y-2">
                <p class="text-blue-200">
                    <strong>Tag Name:</strong>
                    <span class="px-3 py-1 bg-blue-900/50 text-blue-100 rounded-full text-sm font-semibold ml-2">
                        {{ $tag->name }}
                    </span>
                </p>
                <p class="text-blue-200">
                    <strong>Questions:</strong> {{ $tag->questions_count }}
                </p>
                @php
                    $synonyms = $tag->getSynonyms();
                @endphp
                @if($synonyms->isNotEmpty())
                    <p class="text-blue-200">
                        <strong>Synonyms:</strong> {{ $synonyms->implode(', ') }}
                    </p>
                @endif
            </div>
        </div>

        <!-- Warning Box -->
        <div class="bg-yellow-900/20 border-l-4 border-yellow-500/50 p-4">
            <div class="flex">
                <svg class="w-5 h-5 text-yellow-500 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                    </path>
                </svg>
                <div class="text-sm text-yellow-200">
                    <strong>What happens when you merge:</strong>
                    <ul class="list-disc list-inside mt-1">
                        <li>All questions tagged with <strong>{{ $tag->name }}</strong> will be tagged with the target tag
                        </li>
                        <li>All synonyms from <strong>{{ $tag->name }}</strong> will be moved to the target tag</li>
                        <li>The tag name <strong>{{ $tag->name }}</strong> will become a synonym of the target tag</li>
                        <li>The <strong>{{ $tag->name }}</strong> tag will be deleted</li>
                        <li>This action cannot be undone</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Merge Form -->
        <div class="bg-surface border border-surface-highlight rounded-lg p-6">
            <h3 class="text-xl font-semibold text-text-primary mb-4">Select Target Tag</h3>
            <form method="POST" action="{{ route('admin.tags.merge', $tag) }}" class="space-y-6">
                @csrf

                <!-- Target Tag Selection -->
                <div>
                    <label for="target_tag_id" class="block text-sm font-medium text-text-secondary mb-1">
                        Merge into Tag <span class="text-red-500">*</span>
                    </label>
                    <select name="target_tag_id" id="target_tag_id" required
                        class="flex h-10 w-full bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm text-text-primary focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent rounded-none @error('target_tag_id') border-red-500 @enderror">
                        <option value="">-- Select a tag --</option>
                        @foreach($availableTags as $availableTag)
                            <option value="{{ $availableTag->id }}" {{ old('target_tag_id') == $availableTag->id ? 'selected' : '' }}>
                                {{ $availableTag->name }} ({{ $availableTag->questions_count }} questions)
                            </option>
                        @endforeach
                    </select>
                    <p class="text-sm text-text-tertiary mt-1">
                        Choose the tag that will remain after the merge. All questions and synonyms will be transferred to
                        this tag.
                    </p>
                    @error('target_tag_id')
                        <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Info Box -->
                <div class="bg-zinc-900 border border-zinc-800 rounded-lg p-4">
                    <p class="text-sm text-text-secondary">
                        <strong>Tip:</strong> Before merging, consider which tag name is more commonly used or more
                        descriptive.
                        You may want to merge into the tag with more questions or better visibility.
                    </p>
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center gap-3 pt-4 border-t border-surface-highlight">
                    <button type="submit"
                        class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-zinc-950 focus:ring-purple-500 bg-purple-600 text-white hover:bg-purple-700 uppercase tracking-wider border border-transparent"
                        onclick="return confirm('Are you sure you want to merge \'{{ $tag->name }}\' into the selected tag? This action cannot be undone.');">
                        Merge Tags
                    </button>
                    <x-button href="{{ route('admin.tags.show', $tag) }}" variant="ghost">
                        Cancel
                    </x-button>
                </div>
            </form>
        </div>

        <!-- Preview Section (if no tags available) -->
        @if($availableTags->isEmpty())
            <div class="bg-red-900/20 border-l-4 border-red-500/50 p-4">
                <p class="text-red-200">
                    <strong>No tags available for merging.</strong>
                    There are no other tags in the system. You cannot merge this tag.
                </p>
            </div>
        @endif
    </div>
@endsection