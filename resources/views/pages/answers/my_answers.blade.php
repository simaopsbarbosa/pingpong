@extends('layouts.app')

@section('title', 'My Answers')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-bold text-text-primary">My Answers</h2>
            <a href="{{ route('profile') }}" class="text-accent hover:text-accent-hover transition-colors flex items-center gap-2" title="Back to Profile">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span class="text-sm font-medium">Back to Profile</span>
            </a>
        </div>

        <div class="space-y-4">
            @forelse($answers as $answer)
                <div class="bg-surface border border-surface-highlight rounded-lg p-6 hover:border-accent/30 transition-colors">
                    <div class="mb-3 pb-3 border-b border-surface-highlight">
                        <span class="text-xs font-semibold text-text-tertiary tracking-wide">In Response To:</span>
                        <h3 class="text-lg font-medium text-accent truncate">
                                {{ $answer->question->title }}
                        </h3>
                    </div>

                    <div class="prose max-w-none text-text-primary mb-4">
                        {!! nl2br(Str::limit(e($answer->body), 300)) !!}
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <div class="text-text-tertiary">
                            Answered {{ $answer->created_at->format('M d, Y, g :i a' ) }}
                        </div>

                        <div class="flex items-center gap-3">
                            <a href="{{ route('questions.show', $answer->question_id) }}#answer-container{{ $answer->id }}" 
                               class="text-accent hover:text-accent-hover text-sm font-medium px-3 py-1 border border-accent/30 rounded hover:bg-accent/10 transition-colors">
                                View Context
                            </a>
                            
                            <form action="{{ route('answers.destroy', $answer->id) }}" method="POST" 
                                  onsubmit="return confirm('Delete this answer permanently?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                    class="text-red-400 hover:text-red-300 text-sm font-medium px-3 py-1 border border-red-500/30 rounded hover:bg-red-500/10 transition-colors">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-surface border border-surface-highlight rounded-lg p-12 text-center">
                    <h3 class="text-lg font-medium text-text-primary">You haven't answered any questions yet.</h3>
                    <a href="{{ route('feed') }}" class="text-accent hover:underline mt-2 inline-block">Browse questions to answer</a>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $answers->links() }}
        </div>
    </div>
@endsection
