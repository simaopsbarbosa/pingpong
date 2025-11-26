@extends('layouts.app')

@section('title', 'My Feed')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-800">My Feed</h2>
            
            <div class="flex bg-gray-100 rounded-lg p-1">
                <span class="px-4 py-2 text-sm font-medium text-blue-700 bg-white shadow-sm rounded-md">
                    Newest
                </span>
                
                <a href="{{ route('top') }}" class="px-4 py-2 text-sm font-medium text-gray-600 rounded-md hover:text-gray-900 hover:bg-gray-200 transition-colors">
                    Top
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4">
                <p class="text-green-700">{{ session('success') }}</p>
            </div>
        @endif

        @php
            $followedTagsCount = Auth::user()->followedTags()->count();
            $followedQuestionsCount = Auth::user()->followedQuestions()->count();
        @endphp

        @if($followedTagsCount > 0 || $followedQuestionsCount > 0)
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4">
                <div class="flex items-start">
                    <div class="flex-1">
                        <p class="text-blue-700 font-medium">
                            Personalized Feed Active
                        </p>
                        <p class="text-blue-600 text-sm mt-1">
                            Showing questions from {{ $followedTagsCount }} followed {{ Str::plural('tag', $followedTagsCount) }} 
                            and {{ $followedQuestionsCount }} followed {{ Str::plural('question', $followedQuestionsCount) }}.
                        </p>
                    </div>
                    <a href="{{ route('tags.index') }}" class="text-blue-700 hover:text-blue-900 text-sm font-medium whitespace-nowrap ml-4">
                        Manage Tags →
                    </a>
                </div>
            </div>
        @else
            <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4">
                <div class="flex items-start">
                    <div class="flex-1">
                        <p class="text-yellow-700 font-medium">
                            Follow tags to personalize your feed
                        </p>
                        <p class="text-yellow-600 text-sm mt-1">
                            You're seeing all questions. Follow tags and questions to see more relevant content.
                        </p>
                    </div>
                    <a href="{{ route('tags.index') }}" class="text-yellow-700 hover:text-yellow-900 text-sm font-medium whitespace-nowrap ml-4">
                        Browse Tags →
                    </a>
                </div>
            </div>
        @endif

        <div class="space-y-4">
            @forelse($questions as $question)
                @include('partials.question-card', ['question' => $question])
            @empty
                <div class="bg-gray-50 border rounded-lg p-8 text-center">
                    <p class="text-gray-600 text-lg">No questions yet. Be the first to ask!</p>
                    <a href="{{ route('questions.create') }}" class="text-blue-600 hover:underline mt-2 inline-block">Ask a
                        Question</a>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $questions->links() }}
        </div>
    </div>
@endsection