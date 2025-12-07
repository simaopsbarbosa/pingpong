@extends('layouts.app')

@section('title', 'Create Tag - Admin')

@section('content')
    <div class="max-w-2xl mx-auto space-y-6">
        <!-- Header -->
        <div>
            <h2 class="text-3xl font-bold text-text-primary">Create New Tag</h2>
            <p class="text-text-secondary mt-1">Add a new tag to categorize questions</p>
        </div>

        <!-- Breadcrumb -->
        <nav class="text-sm text-text-secondary">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-accent transition-colors">Admin</a>
            <span class="mx-2">›</span>
            <a href="{{ route('admin.tags.index') }}" class="hover:text-accent transition-colors">Tags</a>
            <span class="mx-2">›</span>
            <span class="text-text-primary">Create</span>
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

        <!-- Create Form -->
        <div class="bg-surface border border-surface-highlight rounded-lg p-6">
            <form method="POST" action="{{ route('admin.tags.store') }}" class="space-y-6">
                @csrf

                <!-- Tag Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-text-secondary mb-1">
                        Tag Name <span class="text-red-500">*</span>
                    </label>
                    <x-input type="text" name="name" id="name" value="{{ old('name') }}" required
                        placeholder="e.g., javascript, python, database" class="@error('name') border-red-500 @enderror" />
                    <p class="text-sm text-text-tertiary mt-1">Tag names are automatically converted to lowercase.</p>
                    @error('name')
                        <p class="text-sm text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Synonyms -->
                <div>
                    <label for="synonyms" class="block text-sm font-medium text-text-secondary mb-1">
                        Synonyms (Optional)
                    </label>
                    <x-input type="text" name="synonyms" id="synonyms" value="{{ old('synonyms') }}"
                        placeholder="e.g., js, ecmascript (comma-separated)" />
                    <p class="text-sm text-text-tertiary mt-1">Enter multiple synonyms separated by commas. Users can search
                        for these synonyms to find this tag.</p>
                </div>

                <!-- Info Box -->
                <div class="bg-blue-900/20 border-l-4 border-blue-500/50 p-4">
                    <div class="flex">
                        <svg class="w-5 h-5 text-blue-400 mr-2 shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="text-sm text-blue-300">
                            <strong>Tag Guidelines:</strong>
                            <ul class="list-disc list-inside mt-1">
                                <li>Use lowercase, descriptive names</li>
                                <li>Avoid spaces (use hyphens if needed)</li>
                                <li>Add synonyms for common variations</li>
                                <li>Check for existing similar tags before creating</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center gap-3 pt-4 border-t border-surface-highlight">
                    <x-button type="submit" variant="primary">
                        Create Tag
                    </x-button>
                    <x-button href="{{ route('admin.tags.index') }}" variant="ghost">
                        Cancel
                    </x-button>
                </div>
            </form>
        </div>
    </div>
@endsection