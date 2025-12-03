@extends('layouts.app')

@section('title', 'Tag Management - Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-bold text-text-primary">Tag Management</h2>
            <p class="text-text-secondary mt-1">Create, manage, and organize question tags</p>
        </div>
        <a href="{{ route('admin.tags.create') }}" 
           class="bg-accent hover:bg-accent-hover text-zinc-950 font-semibold py-2 px-4 rounded transition-colors">
            + Create New Tag
        </a>
    </div>

    <!-- Search and Filter Form -->
    <div class="bg-surface border border-surface-highlight rounded-lg p-6">
        <form method="GET" action="{{ route('admin.tags.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Search Input -->
                <div class="md:col-span-2">
                    <label for="search" class="block text-sm font-medium text-text-secondary mb-1">
                        Search Tags
                    </label>
                    <input 
                        type="text" 
                        name="search" 
                        id="search"
                        value="{{ request('search') }}"
                        placeholder="Search by tag name or synonym..."
                        class="w-full px-4 py-2 border border-surface-highlight bg-background text-text-primary rounded-lg focus:ring-1 focus:ring-accent focus:border-accent placeholder-zinc-500"
                    >
                </div>

                <!-- Order By -->
                <div>
                    <label for="order_by" class="block text-sm font-medium text-text-secondary mb-1">
                        Order By
                    </label>
                    <select 
                        name="order_by" 
                        id="order_by"
                        class="w-full px-4 py-2 border border-surface-highlight bg-background text-text-primary rounded-lg focus:ring-1 focus:ring-accent focus:border-accent"
                    >
                        <option value="popularity" {{ request('order_by') === 'popularity' ? 'selected' : '' }}>Most Popular</option>
                        <option value="alphabetical" {{ request('order_by') === 'alphabetical' ? 'selected' : '' }}>Alphabetical</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-2">
                <button 
                    type="submit"
                    class="bg-accent hover:bg-accent-hover text-zinc-950 font-semibold py-2 px-6 rounded transition-colors"
                >
                    Search
                </button>
                <a 
                    href="{{ route('admin.tags.index') }}"
                    class="bg-surface-highlight hover:bg-zinc-700 text-text-primary font-semibold py-2 px-6 rounded transition-colors"
                >
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-blue-900/20 border-l-4 border-blue-500 p-4">
            <p class="text-blue-400">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Error Message -->
    @if($errors->any())
        <div class="bg-red-900/20 border-l-4 border-red-500 p-4">
            @foreach($errors->all() as $error)
                <p class="text-red-400">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Tags Table -->
    <div class="bg-surface border border-surface-highlight rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-surface-highlight">
            <thead class="bg-surface-highlight">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-tertiary uppercase tracking-wider">
                        ID
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-tertiary uppercase tracking-wider">
                        Tag Name
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-tertiary uppercase tracking-wider">
                        Questions
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-tertiary uppercase tracking-wider">
                        Synonyms
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-tertiary uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-surface divide-y divide-surface-highlight">
                @forelse($tags as $tag)
                    <tr class="hover:bg-surface-highlight/30 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-text-primary">
                            {{ $tag->id }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 text-sm font-semibold bg-blue-900/30 text-blue-400 rounded-full">
                                {{ $tag->name }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-text-secondary">
                            {{ $tag->questions_count }}
                        </td>
                        <td class="px-6 py-4 text-sm text-text-secondary">
                            @php
                                $synonymCount = $tag->getSynonymsCount();
                            @endphp
                            @if($synonymCount > 0)
                                <span class="text-text-tertiary">{{ $synonymCount }} synonym{{ $synonymCount !== 1 ? 's' : '' }}</span>
                            @else
                                <span class="text-text-tertiary italic">None</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <a href="{{ route('admin.tags.show', $tag) }}" 
                               class="text-accent hover:text-accent-hover hover:underline">
                                View
                            </a>
                            <a href="{{ route('admin.tags.edit', $tag) }}" 
                               class="text-purple-400 hover:text-purple-300 hover:underline">
                                Edit
                            </a>
                            <a href="{{ route('admin.tags.merge.form', $tag) }}" 
                               class="text-purple-400 hover:text-purple-300 hover:underline">
                                Merge
                            </a>
                            <form method="POST" 
                                  action="{{ route('admin.tags.destroy', $tag) }}" 
                                  class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this tag?{{ $tag->questions_count > 0 ? ' It will be removed from ' . $tag->questions_count . ' question(s).' : '' }} This cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-300 hover:underline">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-text-tertiary">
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