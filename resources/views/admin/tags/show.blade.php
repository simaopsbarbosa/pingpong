@extends('layouts.app')

@section('title', 'Tag Details - Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.tags.index') }}" 
               class="text-gray-600 hover:text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-3xl font-bold text-gray-800">
                    <span class="px-3 py-2 bg-blue-100 text-blue-800 rounded">{{ $tag->name }}</span>
                </h2>
                <p class="text-gray-600 mt-1">Tag Details and Management</p>
            </div>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.tags.edit', $tag) }}" 
               class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded">
                Edit Tag
            </a>
            <a href="{{ route('admin.tags.merge.form', $tag) }}" 
               class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded">
                Merge Tag
            </a>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 p-4">
            <p class="text-green-700">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Error Messages -->
    @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 p-4">
            <ul class="list-disc list-inside text-red-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white border rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Questions</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $tag->questions_count }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white border rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Followers</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $tag->followers_count }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white border rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Synonyms</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $tag->synonyms->count() }}</p>
                </div>
                <div class="p-3 bg-purple-100 rounded-full">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Synonyms Section -->
    <div class="bg-white border rounded-lg p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-semibold text-gray-800">Synonyms</h3>
        </div>

        @if($tag->synonyms->count() > 0)
            <div class="space-y-2 mb-4">
                @foreach($tag->synonyms as $synonym)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                        <span class="px-2 py-1 bg-gray-200 text-gray-700 rounded">
                            {{ $synonym->name }}
                        </span>
                        <form method="POST" 
                              action="{{ route('admin.tags.synonyms.remove', [$tag, $synonym->name]) }}"
                              class="inline"
                              onsubmit="return confirm('Remove this synonym?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 text-sm">
                                Remove
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 mb-4">No synonyms defined for this tag.</p>
        @endif

        <!-- Add Synonym Form -->
        <form method="POST" action="{{ route('admin.tags.synonyms.add', $tag) }}" class="flex gap-2">
            @csrf
            <input 
                type="text" 
                name="synonym" 
                placeholder="Add a new synonym..."
                required
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            >
            <button 
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded"
            >
                Add Synonym
            </button>
        </form>
    </div>

    <!-- Recent Questions Using This Tag -->
    <div class="bg-white border rounded-lg p-6">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Recent Questions</h3>

        @if($recentQuestions->count() > 0)
            <div class="space-y-4">
                @foreach($recentQuestions as $question)
                    <div class="p-4 border-l-4 border-blue-500 bg-gray-50 rounded">
                        <h4 class="font-semibold text-gray-900 mb-1">
                            {{ $question->title }}
                        </h4>
                        <p class="text-sm text-gray-600">
                            Created: {{ $question->created_at }}
                        </p>
                    </div>
                @endforeach
            </div>

            @if($tag->questions_count > 10)
                <p class="text-sm text-gray-500 mt-4">
                    Showing 10 of {{ $tag->questions_count }} questions using this tag.
                </p>
            @endif
        @else
            <p class="text-gray-500">No questions are currently using this tag.</p>
        @endif
    </div>

    <!-- Danger Zone -->
    <div class="bg-white border border-red-300 rounded-lg p-6">
        <h3 class="text-xl font-semibold text-red-800 mb-4">⚠️ Danger Zone</h3>
        
        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 bg-red-50 rounded">
                <div>
                    <p class="font-semibold text-gray-900">Delete this tag</p>
                    <p class="text-sm text-gray-600">
                        @if($tag->questions_count > 0)
                            Cannot delete: This tag is used by {{ $tag->questions_count }} question(s). Merge it instead.
                        @else
                            Permanently delete this tag. This action cannot be undone.
                        @endif
                    </p>
                </div>
                <form method="POST" 
                      action="{{ route('admin.tags.destroy', $tag) }}"
                      onsubmit="return confirm('Are you absolutely sure? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button 
                        type="submit"
                        @if($tag->questions_count > 0) disabled @endif
                        class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        Delete Tag
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
