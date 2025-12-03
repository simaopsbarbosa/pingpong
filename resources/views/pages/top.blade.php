@extends('layouts.app')

@section('title', 'Top Questions')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between border-b border-surface-highlight pb-4">
            <div>
                <h2 class="text-xl font-bold text-text-primary tracking-tight">Top Questions</h2>
                <p class="text-text-secondary text-xs mt-1">The most discussed topics from the community</p>
            </div>
            
            <div class="flex bg-zinc-900 border border-zinc-800 p-0.5">
                <a href="{{ route('feed') }}" class="px-4 py-1.5 text-xs font-medium text-text-secondary hover:text-text-primary hover:bg-zinc-800 transition-colors uppercase tracking-wide">
                    Newest
                </a>

                <span class="px-4 py-1.5 text-xs font-medium text-zinc-950 bg-accent transition-colors uppercase tracking-wide">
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
    </div>
@endsection