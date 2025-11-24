@extends('layouts.app')

@section('title', 'My Answers')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-bold text-gray-800">My Answers</h2>
            <a href="{{ route('profile') }}" class="text-blue-600 hover:underline">
                ← Back to Profile
            </a>
        </div>

        <div class="space-y-4">
            @forelse($answers as $answer)
                <div class="bg-white border rounded-lg p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="mb-3 pb-3 border-b border-gray-100">
                        <span class="text-xs font-semibold text-gray-500 tracking-wide">In Response To:</span>
                        <h3 class="text-lg font-medium text-blue-600 truncate">
                                {{ $answer->question->title }}
                        </h3>
                    </div>

                    <div class="prose max-w-none text-gray-800 mb-4">
                        {!! nl2br(Str::limit(e($answer->body), 300)) !!}
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <div class="text-gray-500">
                            Answered {{ $answer->created_at->format('M d, Y, g :i a' ) }}
                        </div>

                        <div class="flex items-center gap-3">
                            <a href="{{ route('questions.show', $answer->question_id) }}#answer-container{{ $answer->id }}" 
                               class="text-blue-600 hover:text-blue-800 text-sm font-medium px-3 py-1 border border-blue-200 rounded hover:bg-blue-50 transition-colors">
                                View Context
                            </a>
                            
                            <form action="{{ route('answers.destroy', $answer->id) }}" method="POST" 
                                  onsubmit="return confirm('Delete this answer permanently?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                    class="text-red-600 hover:text-red-800 text-sm font-medium px-3 py-1 border border-red-200 rounded hover:bg-red-50 transition-colors">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-gray-50 border rounded-lg p-12 text-center">
                    <h3 class="text-lg font-medium text-gray-900">You haven't answered any questions yet.</h3>
                    <a href="{{ route('feed') }}" class="text-blue-600 hover:underline mt-2 inline-block">Browse questions to answer</a>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $answers->links() }}
        </div>
    </div>
@endsection