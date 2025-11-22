@extends('layouts.app')

@section('title', 'Create Tag - Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center space-x-4">
        <a href="{{ route('admin.tags.index') }}" 
           class="text-gray-600 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </a>
        <div>
            <h2 class="text-3xl font-bold text-gray-800">Create New Tag</h2>
            <p class="text-gray-600 mt-1">Add a new tag to the taxonomy</p>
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

    <!-- Create Form -->
    <div class="bg-white border rounded-lg p-6">
        <form method="POST" action="{{ route('admin.tags.store') }}" class="space-y-6">
            @csrf

            <!-- Tag Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                    Tag Name <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="name" 
                    id="name"
                    value="{{ old('name') }}"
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
                    value="{{ old('synonyms') }}"
                    placeholder="e.g., js, ecmascript (comma-separated)"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                <p class="text-sm text-gray-500 mt-1">
                    Enter alternative names for this tag, separated by commas. These help users find the tag more easily.
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-4">
                <button 
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded"
                >
                    Create Tag
                </button>
                <a 
                    href="{{ route('admin.tags.index') }}"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 px-6 rounded"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <!-- Help Section -->
    <div class="bg-blue-50 border-l-4 border-blue-500 p-4">
        <h3 class="text-blue-800 font-semibold mb-2">Tag Management Tips</h3>
        <ul class="list-disc list-inside text-blue-700 text-sm space-y-1">
            <li>Use lowercase for consistency across the platform</li>
            <li>Add synonyms to help users find the tag with different search terms</li>
            <li>You can merge duplicate tags later if needed</li>
            <li>Tags help organize and categorize questions for better searchability</li>
        </ul>
    </div>
</div>
@endsection
