@extends('layouts.app')

@section('title', 'Tags')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between border-b border-surface-highlight pb-4">
        <div class="flex flex-col w-full">
            <div class="flex items-center justify-between space-x-4">
                <h2 class="text-xl font-bold text-text-primary tracking-tight">All Tags</h2>
                @auth
                <a href="{{ route('feed') }}" class="text-accent hover:text-accent-hover transition-colors flex items-center gap-2" title="Back to Feed">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span class="text-sm font-medium">Back to Feed</span>
                </a>
                @endauth
            </div>
            <p class="text-text-secondary text-xs mt-1">Browse and follow tags to personalize your feed with
                relevant questions.</p>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-blue-900/20 border-l-4 border-blue-500 p-4">
        <p class="text-blue-400">{{ session('success') }}</p>
    </div>
    @endif

    <div class="bg-surface border border-surface-highlight rounded-lg p-6">
        <!-- Search Bar -->
        <div class="mb-6">
            <div class="relative">
                <input type="text" id="tagSearch" placeholder="Search tags..."
                    class="w-full px-4 py-2 pl-10 border border-surface-highlight bg-background text-text-primary rounded-lg focus:ring-1 focus:ring-accent focus:border-accent placeholder-zinc-500">
                <svg class="absolute left-3 top-2.5 w-5 h-5 text-zinc-500" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>

        <div id="tagsContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($tags as $tag)
            <div
                class="border border-surface-highlight rounded-lg p-4 hover:border-accent/50 transition-colors bg-background">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-text-primary mb-2">
                            {{ $tag->name }}
                        </h3>
                        <p class="text-sm text-text-secondary">
                            {{ $tag->questions_count }} {{ Str::plural('question', $tag->questions_count) }}
                        </p>
                    </div>
                    <form action="{{ route('tags.follow', $tag->id) }}" method="POST" class="ml-2 ajax-follow-tag">
                        @csrf
                        @if($tag->is_following)
                        <button type="submit"
                            class="px-3 py-1.5 text-sm font-medium text-text-secondary bg-surface-highlight rounded hover:bg-surface-highlight/80 hover:text-text-primary transition-colors">
                            Following
                        </button>
                        @else
                        <button type="submit"
                            class="px-3 py-1.5 text-sm font-medium text-white bg-accent rounded hover:bg-accent-hover transition-colors">
                            Follow
                        </button>
                        @endif
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <div id="noResults" class="hidden text-center py-8">
            <p class="text-text-secondary">No tags found matching your search.</p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('tagSearch');
        const tagsContainer = document.getElementById('tagsContainer');
        const noResults = document.getElementById('noResults');

        if (searchInput) {
            searchInput.addEventListener('input', function (e) {
                const searchTerm = e.target.value.toLowerCase().trim();
                const tagCards = tagsContainer.querySelectorAll(':scope > div');
                let visibleCount = 0;

                tagCards.forEach(card => {
                    const tagName = card.querySelector('h3').textContent.toLowerCase().trim();
                    if (tagName.includes(searchTerm)) {
                        card.style.display = '';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                // Show/hide no results message
                if (visibleCount === 0 && searchTerm !== '') {
                    noResults.classList.remove('hidden');
                } else {
                    noResults.classList.add('hidden');
                }
            });
        }
    });
</script>
@endpush
@endsection