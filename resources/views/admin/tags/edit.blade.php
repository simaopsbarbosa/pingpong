@extends('layouts.app')

@section('title', 'Edit Tag - Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center space-x-4">
        <a href="{{ route('admin.tags.show', $tag) }}" 
           class="text-gray-600 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </a>
        <div>
            <h2 class="text-3xl font-bold text-gray-800">Edit Tag: {{ $tag->name }}</h2>
            <p class="text-gray-600 mt-1">Update tag name and synonyms</p>
        </div>
    </div>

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

    <!-- Edit Form -->
    <div class="bg-white border rounded-lg p-6">
        <form method="POST" action="{{ route('admin.tags.update', $tag) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Tag Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                    Tag Name <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="name" 
                    id="name"
                    value="{{ old('name', $tag->name) }}"
                    required
                    placeholder="e.g., javascript, python, docker"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                <p class="text-sm text-gray-500 mt-1">
                    Tag names should be lowercase and unique. They will be used for categorizing questions.
                </p>
            </div>

            <!-- Synonyms -->
            <div>
                <label for="synonyms" class="block text-sm font-medium text-gray-700 mb-1">
                    Synonyms (Optional)
                </label>
                <input 
                    type="text" 
                    name="synonyms" 
                    id="synonyms"
                    value="{{ old('synonyms', $tag->synonyms->pluck('name')->implode(', ')) }}"
                    placeholder="e.g., js, ecmascript (comma-separated)"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                <p class="text-sm text-gray-500 mt-1">
                    Enter alternative names for this tag, separated by commas. These help users find the tag more easily.
                </p>
            </div>

            <!-- Current Statistics -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h3 class="text-sm font-semibold text-gray-700 mb-2">Current Statistics</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-500">Questions Using This Tag</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $tag->questions()->count() }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Followers</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $tag->followers()->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-4">
                <button 
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded"
                >
                    Update Tag
                </button>
                <a 
                    href="{{ route('admin.tags.show', $tag) }}"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 px-6 rounded"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <!-- Warning Section -->
    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4">
        <h3 class="text-yellow-800 font-semibold mb-2">⚠️ Important Notes</h3>
        <ul class="list-disc list-inside text-yellow-700 text-sm space-y-1">
            <li>Changing the tag name will affect all {{ $tag->questions()->count() }} question(s) using this tag</li>
            <li>Consider using the merge feature if you want to combine this with another tag</li>
            <li>Updating synonyms will replace all existing synonyms with the new list</li>
        </ul>
    </div>
</div>
@endsection
