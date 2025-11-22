@extends('layouts.app')

@section('title', 'Tag Management - Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-bold text-gray-800">Tag Management</h2>
            <p class="text-gray-600 mt-1">Create, edit, merge, and manage question tags</p>
        </div>
        <a href="{{ route('admin.tags.create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
            + Create New Tag
        </a>
    </div>

    <!-- Search and Sort Form -->
    <div class="bg-white border rounded-lg p-6">
        <form method="GET" action="{{ route('admin.tags.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Search Input -->
                <div class="md:col-span-2">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">
                        Search Tags
                    </label>
                    <input 
                        type="text" 
                        name="search" 
                        id="search"
                        value="{{ request('search') }}"
                        placeholder="Search by tag name or synonyms..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                </div>

                <!-- Order By Filter -->
                <div>
                    <label for="order_by" class="block text-sm font-medium text-gray-700 mb-1">
                        Order By
                    </label>
                    <select 
                        name="order_by" 
                        id="order_by"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="name" {{ request('order_by') === 'name' ? 'selected' : '' }}>Name</option>
                        <option value="questions" {{ request('order_by') === 'questions' ? 'selected' : '' }}>Questions Count</option>
                        <option value="followers" {{ request('order_by') === 'followers' ? 'selected' : '' }}>Followers Count</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-2">
                <button 
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded"
                >
                    Search
                </button>
                <a 
                    href="{{ route('admin.tags.index') }}"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 px-6 rounded"
                >
                    Clear
                </a>
            </div>
        </form>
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

    <!-- Tags Table -->
    <div class="bg-white border rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        ID
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Tag Name
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Synonyms
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Questions
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Followers
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($tags as $tag)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $tag->id }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded">
                                {{ $tag->name }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            @if($tag->synonyms->count() > 0)
                                <div class="flex flex-wrap gap-1">
                                    @foreach($tag->synonyms->take(3) as $synonym)
                                        <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded">
                                            {{ $synonym->name }}
                                        </span>
                                    @endforeach
                                    @if($tag->synonyms->count() > 3)
                                        <span class="text-xs text-gray-500">
                                            +{{ $tag->synonyms->count() - 3 }} more
                                        </span>
                                    @endif
                                </div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $tag->questions_count }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $tag->followers_count }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <a href="{{ route('admin.tags.show', $tag) }}" 
                               class="text-blue-600 hover:text-blue-900">
                                View
                            </a>
                            <a href="{{ route('admin.tags.edit', $tag) }}" 
                               class="text-indigo-600 hover:text-indigo-900">
                                Edit
                            </a>
                            <a href="{{ route('admin.tags.merge.form', $tag) }}" 
                               class="text-purple-600 hover:text-purple-900">
                                Merge
                            </a>
                            <form method="POST" 
                                  action="{{ route('admin.tags.destroy', $tag) }}" 
                                  class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this tag? This action cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            No tags found matching your criteria.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $tags->withQueryString()->links() }}
    </div>
</div>
@endsection
