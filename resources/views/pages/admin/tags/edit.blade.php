@extends('layouts.app')

@section('title', 'Edit Tag - Admin')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Header -->
    <div>
        <h2 class="text-3xl font-bold text-gray-800">Edit Tag: {{ $tag->name }}</h2>
        <p class="text-gray-600 mt-1">Update tag details and manage synonyms</p>
    </div>

    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-600">Admin</a>
        <span class="mx-2">›</span>
        <a href="{{ route('admin.tags.index') }}" class="hover:text-blue-600">Tags</a>
        <span class="mx-2">›</span>
        <a href="{{ route('admin.tags.show', $tag) }}" class="hover:text-blue-600">{{ $tag->name }}</a>
        <span class="mx-2">›</span>
        <span class="text-gray-900">Edit</span>
    </nav>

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

    <!-- Edit Tag Name Form -->
    <div class="bg-white border rounded-lg p-6">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Tag Information</h3>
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
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                >
                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Buttons -->
            <div class="flex gap-3">
                <button 
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded"
                >
                    Update Tag Name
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

    <!-- Manage Synonyms -->
    <div class="bg-white border rounded-lg p-6">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Manage Synonyms</h3>

        <!-- Current Synonyms -->
        @php
            $synonyms = $tag->getSynonyms();
        @endphp

        @if($synonyms->isNotEmpty())
            <div class="mb-6">
                <h4 class="text-sm font-medium text-gray-700 mb-2">Current Synonyms</h4>
                <div class="flex flex-wrap gap-2">
                    @foreach($synonyms as $synonym)
                        <div class="bg-gray-100 px-3 py-1 rounded-full flex items-center gap-2">
                            <span class="text-sm text-gray-700">{{ $synonym }}</span>
                            <form method="POST" action="{{ route('admin.tags.synonyms.remove', $tag) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="synonym" value="{{ $synonym }}">
                                <button 
                                    type="submit" 
                                    class="text-red-600 hover:text-red-800"
                                    onclick="return confirm('Remove synonym \'{{ $synonym }}\'?');"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <p class="text-gray-500 italic mb-6">No synonyms added yet.</p>
        @endif

        <!-- Add Synonym Form -->
        <form method="POST" action="{{ route('admin.tags.synonyms.add', $tag) }}" class="space-y-4">
            @csrf
            <div>
                <label for="synonym" class="block text-sm font-medium text-gray-700 mb-1">
                    Add New Synonym
                </label>
                <div class="flex gap-2">
                    <input 
                        type="text" 
                        name="synonym" 
                        id="synonym"
                        placeholder="e.g., js for javascript"
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                    <button 
                        type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-6 rounded"
                    >
                        Add Synonym
                    </button>
                </div>
                <p class="text-sm text-gray-500 mt-1">Synonyms help users find this tag using alternative names.</p>
            </div>
        </form>
    </div>
</div>
@endsection
