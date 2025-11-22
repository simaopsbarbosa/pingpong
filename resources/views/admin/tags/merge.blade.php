@extends('layouts.app')

@section('title', 'Merge Tag - Admin')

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
            <h2 class="text-3xl font-bold text-gray-800">Merge Tag</h2>
            <p class="text-gray-600 mt-1">Merge <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded font-mono">{{ $tag->name }}</span> into another tag</p>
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

    <!-- Information Card -->
    <div class="bg-blue-50 border-l-4 border-blue-500 p-4">
        <h3 class="text-blue-800 font-semibold mb-2">ℹ️ How Tag Merging Works</h3>
        <ul class="list-disc list-inside text-blue-700 text-sm space-y-1">
            <li>All questions using <strong>{{ $tag->name }}</strong> will be transferred to the target tag</li>
            <li>All followers of <strong>{{ $tag->name }}</strong> will be transferred to the target tag</li>
            <li><strong>{{ $tag->name }}</strong> will become a synonym of the target tag</li>
            <li>All existing synonyms of <strong>{{ $tag->name }}</strong> will be transferred to the target tag</li>
            <li>The tag <strong>{{ $tag->name }}</strong> will be permanently deleted</li>
        </ul>
    </div>

    <!-- Source Tag Statistics -->
    <div class="bg-white border rounded-lg p-6">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Source Tag Statistics</h3>
        <div class="grid grid-cols-3 gap-6">
            <div class="text-center">
                <p class="text-3xl font-bold text-gray-900">{{ $tag->questions()->count() }}</p>
                <p class="text-sm text-gray-500">Questions</p>
            </div>
            <div class="text-center">
                <p class="text-3xl font-bold text-gray-900">{{ $tag->followers()->count() }}</p>
                <p class="text-sm text-gray-500">Followers</p>
            </div>
            <div class="text-center">
                <p class="text-3xl font-bold text-gray-900">{{ $tag->synonyms->count() }}</p>
                <p class="text-sm text-gray-500">Synonyms</p>
            </div>
        </div>
    </div>

    <!-- Merge Form -->
    <div class="bg-white border rounded-lg p-6">
        <form method="POST" action="{{ route('admin.tags.merge', $tag) }}" class="space-y-6">
            @csrf

            <!-- Target Tag Selection -->
            <div>
                <label for="target_tag_id" class="block text-sm font-medium text-gray-700 mb-1">
                    Select Target Tag <span class="text-red-500">*</span>
                </label>
                <select 
                    name="target_tag_id" 
                    id="target_tag_id"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                >
                    <option value="">-- Choose a tag to merge into --</option>
                    @foreach($availableTags as $availableTag)
                        <option value="{{ $availableTag->id }}" {{ old('target_tag_id') == $availableTag->id ? 'selected' : '' }}>
                            {{ $availableTag->name }}
                            @if($availableTag->questions()->count() > 0)
                                ({{ $availableTag->questions()->count() }} questions)
                            @endif
                        </option>
                    @endforeach
                </select>
                <p class="text-sm text-gray-500 mt-1">
                    Choose which tag should receive all content from <strong>{{ $tag->name }}</strong>
                </p>
            </div>

            <!-- Confirmation Checkbox -->
            <div class="bg-yellow-50 border border-yellow-300 rounded-lg p-4">
                <div class="flex items-start">
                    <input 
                        type="checkbox" 
                        id="confirm_merge" 
                        name="confirm_merge"
                        required
                        class="mt-1 mr-3"
                    >
                    <label for="confirm_merge" class="text-sm text-yellow-800">
                        <strong>I understand that this action cannot be undone.</strong>
                        The tag <strong>{{ $tag->name }}</strong> will be permanently deleted and all its data will be transferred to the target tag.
                    </label>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-4">
                <button 
                    type="submit"
                    class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-6 rounded"
                >
                    Merge Tags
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

    <!-- Warning -->
    <div class="bg-red-50 border-l-4 border-red-500 p-4">
        <h3 class="text-red-800 font-semibold mb-2">⚠️ Warning</h3>
        <p class="text-red-700 text-sm">
            This is a destructive operation that cannot be reversed. Make sure you are merging into the correct target tag before proceeding.
        </p>
    </div>
</div>
@endsection
