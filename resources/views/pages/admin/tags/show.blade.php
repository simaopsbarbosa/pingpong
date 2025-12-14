@extends('layouts.app')

@section('title', 'Tag Details - Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <h2 class="text-3xl font-bold text-text-primary">Tag: {{ $tag->name }}</h2>
            <p class="text-text-secondary mt-1">View tag details, questions, and synonyms</p>
        </div>
        <div class="flex gap-2">
            <x-button href="{{ route('admin.tags.edit', $tag) }}" variant="secondary">
                Edit Tag
            </x-button>
            <x-button href="{{ route('admin.tags.merge.form', $tag) }}" class="bg-purple-600 hover:bg-purple-700 text-white border-transparent">
                Merge Tag
            </x-button>
        </div>
    </div>

    <!-- Breadcrumb -->
    <nav class="text-sm text-text-secondary">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-accent transition-colors">Admin</a>
        <span class="mx-2">›</span>
        <a href="{{ route('admin.tags.index') }}" class="hover:text-accent transition-colors">Tags</a>
        <span class="mx-2">›</span>
        <span class="text-text-primary">{{ $tag->name }}</span>
    </nav>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-green-900/20 border-l-4 border-green-500/50 p-4">
            <p class="text-green-300">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Error Messages -->
    @if($errors->any())
        <div class="bg-red-900/20 border-l-4 border-red-500/50 p-4">
            @foreach($errors->all() as $error)
                <p class="text-red-300">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Tag Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-blue-900/20 border-l-4 border-blue-500/50 rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-blue-400 font-medium">Total Questions</p>
                    <p class="text-3xl font-bold text-blue-200 mt-2">{{ $tag->questions_count }}</p>
                </div>
                <svg class="w-12 h-12 text-blue-400/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-green-900/20 border-l-4 border-green-500/50 rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-green-400 font-medium">Synonyms</p>
                    <p class="text-3xl font-bold text-green-200 mt-2">{{ $tag->getSynonymsCount() }}</p>
                </div>
                <svg class="w-12 h-12 text-green-400/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-purple-900/20 border-l-4 border-purple-500/50 rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-purple-400 font-medium">Tag ID</p>
                    <p class="text-3xl font-bold text-purple-200 mt-2">{{ $tag->id }}</p>
                </div>
                <svg class="w-12 h-12 text-purple-400/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Tag Information Card -->
    <div class="bg-surface border border-surface-highlight rounded-lg p-6">
        <h3 class="text-xl font-semibold text-text-primary mb-4">Tag Information</h3>
        <div class="space-y-3">
            <div>
                <span class="text-sm font-medium text-text-secondary">Tag Name:</span>
                <span class="ml-2 px-3 py-1 text-sm font-semibold bg-blue-900/50 text-blue-200 rounded-full">
                    {{ $tag->name }}
                </span>
            </div>
            <div>
                <span class="text-sm font-medium text-text-secondary">Synonyms:</span>
                @php
                    $synonyms = $tag->getSynonyms();
                @endphp
                @if($synonyms->isNotEmpty())
                    <div class="mt-2 flex flex-wrap gap-2">
                        @foreach($synonyms as $synonym)
                            <span class="px-3 py-1 text-sm bg-zinc-800 text-text-primary rounded-full">
                                {{ $synonym }}
                            </span>
                        @endforeach
                    </div>
                @else
                    <span class="ml-2 text-sm text-text-tertiary italic">None</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Questions -->
    <div class="bg-surface border border-surface-highlight rounded-lg p-6">
        <h3 class="text-xl font-semibold text-text-primary mb-4">Recent Questions with This Tag</h3>
        @if($recentQuestions->isNotEmpty())
            <div class="space-y-4">
                @foreach($recentQuestions as $question)
                    <div class="border-l-4 border-blue-500/50 pl-4 py-2">
                        <a href="{{ route('questions.show', $question->id) }}" 
                           class="text-blue-400 hover:text-blue-300 font-medium transition-colors">
                            {{ $question->title }}
                        </a>
                        <div class="text-sm text-text-tertiary mt-1">
                            by {{ $question->author?->username ?? '[deleted]' }} 
                            • {{ $question->created_at->diffForHumans() }}
                        </div>
                    </div>
                @endforeach
            </div>
            @if($tag->questions_count > 5)
                <div class="mt-4 text-center">
                    <a href="{{ route('search', ['tag' => $tag->name]) }}" 
                       class="text-blue-400 hover:text-blue-300 font-medium transition-colors">
                        View all {{ $tag->questions_count }} questions →
                    </a>
                </div>
            @endif
        @else
            <p class="text-text-tertiary italic">No questions have been tagged with this tag yet.</p>
        @endif
    </div>

    <!-- Danger Zone -->
    <div class="bg-red-900/10 border border-red-900/30 rounded-lg p-6">
        <h3 class="text-xl font-semibold text-red-400 mb-4">Danger Zone</h3>
        <div class="space-y-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <p class="font-medium text-text-primary">Merge this tag</p>
                    <p class="text-sm text-text-secondary">Combine this tag with another tag and move all questions.</p>
                </div>
                <x-button href="{{ route('admin.tags.merge.form', $tag) }}" class="bg-purple-600 hover:bg-purple-700 text-white border-transparent">
                    Merge Tag
                </x-button>
            </div>
            <hr class="border-red-900/30">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <p class="font-medium text-text-primary">Delete this tag</p>
                    <p class="text-sm text-text-secondary">
                        @if($tag->questions_count > 0)
                            Permanently delete this tag and remove it from {{ $tag->questions_count }} question(s). This action cannot be undone.
                        @else
                            Permanently delete this tag. This action cannot be undone.
                        @endif
                    </p>
                </div>
                <form method="POST" action="{{ route('admin.tags.destroy', $tag) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <x-button 
                        type="submit"
                        variant="danger"
                        onclick="return confirm('Are you sure you want to delete this tag?{{ $tag->questions_count > 0 ? ' It will be removed from ' . $tag->questions_count . ' question(s).' : '' }} This action cannot be undone.');"
                    >
                        Delete Tag
                    </x-button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
