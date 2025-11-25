@extends('layouts.app')

@section('title', 'My Questions')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-bold text-gray-800">My Questions</h2>
            <a href="{{ route('profile') }}" class="text-blue-600 hover:underline">
                ← Back to Profile
            </a>
        </div>

        <div class="space-y-4">
            @forelse($questions as $question)
                <div class="bg-white border rounded-lg p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <h3 class="text-xl font-bold text-blue-600 hover:underline">
                                    <a href="{{ route('questions.show', $question->id) }}">{{ $question->title }}</a>
                                </h3>
                                @if($question->accepted_answer_id)
                                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded border border-green-200">Solved</span>
                                @else
                                    <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded border border-gray-200">Open</span>
                                @endif
                            </div>
                            
                            <div class="flex flex-wrap gap-1.5 mb-3">
                                @foreach($question->tags as $tag)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-700 border border-blue-200">
                                        {{ $tag->name }}
                                    </span>
                                @endforeach
                            </div>

                            <div class="flex items-center gap-6 text-sm text-gray-600">
                                <div class="flex items-center gap-1" title="Answers">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                                    <span class="font-semibold">{{ $question->answers_count }}</span> Answers
                                </div>
                                <div class="text-gray-500">
                                    Asked {{ $question->created_at->format('M d, Y') }}
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col gap-2 ml-4">
                            <a href="{{ route('questions.edit', $question->id) }}" 
                               class="text-center text-gray-600 hover:text-blue-600 text-sm font-medium px-3 py-1 border border-gray-200 rounded hover:bg-gray-50 transition-colors">
                                Edit
                            </a>
                            
                            <form action="{{ route('questions.destroy', $question->id) }}" method="POST" 
                                  onsubmit="return confirm('Delete this question permanently?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                    class="w-full text-center text-red-600 hover:text-red-800 text-sm font-medium px-3 py-1 border border-red-200 rounded hover:bg-red-50 transition-colors">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-gray-50 border rounded-lg p-12 text-center">
                    <h3 class="text-lg font-medium text-gray-900">You haven't asked any questions yet.</h3>
                    <a href="{{ route('questions.create') }}" class="text-blue-600 hover:underline mt-2 inline-block">Ask a Question</a>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $questions->links() }}
        </div>
    </div>
@endsection
