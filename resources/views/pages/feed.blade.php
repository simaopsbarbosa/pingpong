@extends('layouts.app')

@section('title', 'My Feed')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-800">My Feed</h2>
            <a href="{{ route('questions.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Ask Question
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4">
                <p class="text-green-700">{{ session('success') }}</p>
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
    </div>
@endsection