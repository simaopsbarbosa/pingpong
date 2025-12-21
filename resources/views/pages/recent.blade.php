@extends('layouts.primary')

@section('title', 'Recent Questions')

@section('main-title', 'Recent Questions')
@section('main-subtitle', 'The most recent questions in the community')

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