@extends('layouts.app')

@section('title', 'Top Questions')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Top Questions</h2>
                <p class="text-gray-500">The most discussed topics from the community</p>
            </div>
            
            <div class="flex bg-gray-100 rounded-lg p-1">
                <a href="{{ route('feed') }}" class="px-4 py-2 text-sm font-medium text-gray-600 rounded-md hover:text-gray-900 hover:bg-gray-200 transition-colors">
                    Newest
                </a>

                <span class="px-4 py-2 text-sm font-medium text-blue-700 bg-white shadow-sm rounded-md">
                    Top
                </span>
            </div>
        </div>

        <div class="space-y-4">
            @forelse($questions as $question)
                @include('partials.question-card', [
                    'question' => $question, 
                    'showAnswerCount' => true
                ])
            @empty
                <div class="bg-gray-50 border rounded-lg p-8 text-center">
                    <p class="text-gray-600 text-lg">No questions found.</p>
                    <a href="{{ route('questions.create') }}" class="text-blue-600 hover:underline mt-2 inline-block">
                        Ask a Question
                    </a>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $questions->links() }}
        </div>
    </div>
@endsection