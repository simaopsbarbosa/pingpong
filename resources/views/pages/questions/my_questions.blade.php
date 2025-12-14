@extends('layouts.app')

@section('title', 'My Questions')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-bold text-text-primary">My Questions</h2>
            <a href="{{ route('profile') }}" class="text-accent hover:text-accent-hover transition-colors flex items-center gap-2" title="Back to Profile">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span class="text-sm font-medium">Back to Profile</span>
            </a>
        </div>

        <div class="space-y-4">
            @forelse($questions as $question)
                <div class="bg-surface border border-surface-highlight rounded-lg p-6 hover:border-accent/30 transition-colors">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <h3 class="text-xl font-bold text-accent hover:underline">
                                    <a href="{{ route('questions.show', $question->id) }}">{{ $question->title }}</a>
                                </h3>
                                @if($question->accepted_answer_id)
                                    <span class="bg-blue-900/30 text-blue-400 text-xs font-medium px-2.5 py-0.5 rounded border border-blue-500/50">Solved</span>
                                @else
                                    <span class="bg-surface-highlight text-text-secondary text-xs font-medium px-2.5 py-0.5 rounded border border-surface-highlight">Open</span>
                                @endif
                            </div>
                            
                            <div class="flex flex-wrap gap-1.5 mb-3">
                                @foreach($question->tags as $tag)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-accent/10 text-accent border border-accent/20">
                                        {{ $tag->name }}
                                    </span>
                                @endforeach
                            </div>

                            <div class="flex items-center gap-6 text-sm text-text-secondary">
                                <div class="flex items-center gap-1" title="Answers">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                                    <span class="font-semibold">{{ $question->answers_count }}</span> Answers
                                </div>
                                <div class="text-text-tertiary">
                                    Asked {{ $question->created_at->format('M d, Y') }}
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col gap-2 ml-4">
                            <a href="{{ route('questions.edit', $question->id) }}" 
                               class="text-center text-text-secondary hover:text-accent text-sm font-medium px-3 py-1 border border-surface-highlight rounded hover:bg-surface-highlight/50 transition-colors">
                                Edit
                            </a>
                            
                            <form action="{{ route('questions.destroy', $question->id) }}" method="POST" 
                                  onsubmit="return confirm('Delete this question permanently?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                    class="w-full text-center text-red-400 hover:text-red-300 text-sm font-medium px-3 py-1 border border-red-500/30 rounded hover:bg-red-500/10 transition-colors">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-surface border border-surface-highlight rounded-lg p-12 text-center">
                    <h3 class="text-lg font-medium text-text-primary">You haven't asked any questions yet.</h3>
                    <a href="{{ route('questions.create') }}" class="text-accent hover:underline mt-2 inline-block">Ask a Question</a>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $questions->links() }}
        </div>
    </div>
@endsection