@extends('layouts.primary')

@section('title', 'Recent Questions')

@section('main-title', 'Recent Questions')
@section('main-subtitle', 'The most recent questions in the community')

@section('header-actions')
    <a href="{{ route('questions.random') }}"
        class="inline-flex items-center px-3 py-2 text-sm text-text-secondary hover:text-accent uppercase tracking-wide font-medium">
        <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
        </svg>
        Random
    </a>
@endsection

@section('main-content')
    <div class="space-y-4">
            @forelse($questions as $question)
                @include('partials.question-card', [
                    'question' => $question,
                    'showAnswerCount' => true
                ])
            @empty
                <div class="border border-dashed border-zinc-800 p-12 text-center">
                    <p class="text-text-secondary mb-4">No questions found.</p>
                    <x-button href="{{ route('questions.create') }}" variant="primary">
                        Ask a Question
                    </x-button>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $questions->links() }}
        </div>
@endsection