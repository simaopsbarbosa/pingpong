@extends('layouts.app')

@section('title', 'My Feed')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between border-b border-surface-highlight pb-4">
            <div>
                <h2 class="text-xl font-bold text-text-primary tracking-tight">My Feed</h2>
                <p class="text-text-secondary text-xs mt-1">Questions from the tags you follow and questions you follow</p>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-blue-900/20 border border-blue-900 p-4 text-blue-400 text-sm">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @php
            $user = Auth::user();
            $followedTagsCount = $user ? $user->followedTags()->count() : 0;
            $followedQuestionsCount = $user ? $user->followedQuestions()->count() : 0;
        @endphp

        @if($followedTagsCount > 0 || $followedQuestionsCount > 0)
            <div class="bg-blue-900/10 border border-blue-900/30 p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-400 font-medium text-sm">
                            Personalized Feed Active
                        </p>
                        <p class="text-blue-500/80 text-xs mt-1">
                            Showing questions from {{ $followedTagsCount }} followed
                            {{ Str::plural('tag', $followedTagsCount) }}
                            and {{ $followedQuestionsCount }} followed {{ Str::plural('question', $followedQuestionsCount) }}.
                        </p>
                    </div>
                    <a href="{{ route('tags.index') }}"
                        class="text-blue-400 hover:text-blue-300 text-xs font-medium uppercase tracking-wide">
                        Manage Tags →
                    </a>
                </div>
            </div>
        @else
            <div class="bg-yellow-900/10 border border-yellow-900/30 p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-yellow-500 font-medium text-sm">
                            Personalize your feed
                        </p>
                        <p class="text-yellow-600/80 text-xs mt-1">
                            Follow tags and questions to see relevant content.
                        </p>
                    </div>
                    <a href="{{ route('tags.index') }}"
                        class="text-yellow-500 hover:text-yellow-400 text-xs font-medium uppercase tracking-wide">
                        Browse Tags →
                    </a>
                </div>
            </div>
        @endif

        <div class="space-y-4">
            @forelse($questions as $question)
                @include('partials.question-card', ['question' => $question, 'showAnswerCount' => true])
            @empty
                <div class="border border-dashed border-zinc-800 p-12 text-center">
                    <p class="text-text-secondary mb-4">No results.</p>
                    <x-button href="{{ route('questions.create') }}" variant="primary">
                        Ask a Question
                    </x-button>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $questions->links() }}
        </div>
    </div>
@endsection