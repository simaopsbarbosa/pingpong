@extends('layouts.app')

@section('title', $question->title)

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('feed') }}" class="text-blue-600 hover:underline">
                ← Back to Feed
            </a>
        </div>

        <div class="bg-white border rounded-lg p-6 shadow-sm">
            <!-- Header -->
            <div class="flex items-start gap-4 mb-6">
                <div class="shrink-0">
                    @if($question->author && $question->author->avatar_url)
                        <img src="{{ $question->author->avatar_url }}"
                            alt="{{ $question->author->username }}" class="w-12 h-12 rounded-full border border-gray-200">
                    @else
                        <div
                            class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-lg">
                            {{ $question->author ? strtoupper(substr($question->author->username, 0, 1)) : '?' }}
                        </div>
                    @endif
                </div>

                <div class="flex-1">
                    <div class="flex justify-between items-start gap-3">
                        <h1 class="text-2xl font-bold text-gray-900 mb-1 flex-1">{{ $question->title }}</h1>
                        <div class="flex gap-2 shrink-0">
                            @php
                                $isFollowing = Auth::user()->followedQuestions()->where('question_id', $question->id)->exists();
                            @endphp
                            <form action="{{ route('questions.follow', $question->id) }}" method="POST">
                                @csrf
                                @if($isFollowing)
                                    <button type="submit" 
                                        class="px-3 py-1.5 text-sm font-medium text-gray-700 bg-gray-200 rounded hover:bg-gray-300 transition-colors flex items-center gap-1.5"
                                        title="Unfollow question">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                        </svg>
                                        Following
                                    </button>
                                @else
                                    <button type="submit" 
                                        class="px-3 py-1.5 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700 transition-colors flex items-center gap-1.5"
                                        title="Follow question">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Follow
                                    </button>
                                @endif
                            </form>
                            @if(Auth::id() === $question->author_id || Auth::user()->canModerate())
                                <a href="{{ route('questions.edit', $question->id) }}"
                                    class="text-blue-600 hover:text-blue-800 text-sm font-medium px-3 py-1 border border-blue-200 rounded hover:bg-blue-50 transition-colors">
                                    Edit
                                </a>
                                <form action="{{ route('questions.destroy', $question->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this question?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-red-600 hover:text-red-800 text-sm font-medium px-3 py-1 border border-red-200 rounded hover:bg-red-50 transition-colors">
                                        Delete
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center text-sm text-gray-500 gap-4">
                        <span>Posted by 
                            @if($question->author)
                                <a href="{{ route('users.show', $question->author->id) }}" class="font-medium text-gray-800 hover:underline hover:text-blue-600">
                                    {{ $question->author->display_name }}
                                </a>
                            @else
                                <span class="font-medium text-gray-800">[deleted]</span>
                            @endif
                        </span>
                        <span>{{ $question->created_at->format('F j, Y, g:i a') }}</span>
                    </div>
                </div>
            </div>

            <!-- Body -->
            <div class="prose max-w-none text-gray-800 mb-6">
                {!! nl2br(e($question->body)) !!}
            </div>

            <!-- Tags -->
            @if($question->tags->count() > 0)
                <div class="mb-6">
                    <div class="flex flex-wrap gap-2">
                        @foreach($question->tags as $tag)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 border border-blue-200">
                                {{ $tag->name }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Attachments -->
            @if($question->attachments->count() > 0)
                <div class="border-t pt-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Attachments</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($question->attachments as $attachment)
                            @php
                                $extension = pathinfo($attachment->file_path, PATHINFO_EXTENSION);
                                $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                            @endphp

                            <div class="border rounded-lg overflow-hidden">
                                @if($isImage)
                                    <a href="{{ asset('storage/' . $attachment->file_path) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $attachment->file_path) }}" alt="Attachment"
                                            class="w-full h-auto max-h-96 object-contain bg-gray-50">
                                    </a>
                                @else
                                    <div class="p-4 flex items-center gap-3">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                            </path>
                                        </svg>
                                        <div class="flex-1 truncate">
                                            <a href="{{ asset('storage/' . $attachment->file_path) }}" target="_blank"
                                                class="text-blue-600 hover:underline font-medium">
                                                Download Attachment
                                            </a>
                                            <p class="text-xs text-gray-500 uppercase">{{ $extension }} File</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
        <div class="mt-8">
            <h3 class="text-xl font-bold text-gray-900 mb-4">
                {{ $question->answers->count() }} {{ Str::plural('Answer', $question->answers->count()) }}
            </h3>

            <div class="space-y-6">
                @foreach($question->answers as $answer)
                    <div class="bg-white border rounded-lg p-6 shadow-sm" id="answer-container{{ $answer->id }}">
                        
                        <div class="flex items-start gap-4 mb-6">
                            <div class="shrink-0">
                                @if($answer->author && $answer->author->avatar_url)
                                    <img src="{{ $answer->author->avatar_url }}"
                                        alt="{{ $answer->author->username }}" 
                                        class="w-12 h-12 rounded-full border border-gray-200">
                                @else
                                    <div class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-lg">
                                        {{ $answer->author ? strtoupper(substr($answer->author->username, 0, 1)) : '?' }}
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <h4 class="text-lg font-bold text-gray-900 mb-1">
                                        @if($answer->author)
                                            <a href="{{ route('users.show', $answer->author->id) }}" class="hover:underline hover:text-blue-600">
                                                {{ $answer->author->display_name }}
                                            </a>
                                        @else
                                            [deleted]
                                        @endif
                                    </h4>
                                    
                                    <div class="flex items-center text-sm text-gray-500 gap-4">
                                        @if($answer->edited_at != $answer->created_at)
                                            <span> Edited {{ $answer->edited_at->format('F j, Y, g:i a') }}</span>
                                        @else 
                                            <span> {{ $answer->created_at->format('F j, Y, g:i a') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="answer-display{{ $answer->id }}">
                            <div class="prose max-w-none text-gray-800 mb-4">
                                {!! nl2br(e($answer->body)) !!}
                            </div>

                            @if(Auth::id() === $answer->author_id || Auth::user()->canModerate())
                                <div class="flex items-center gap-4 mt-2">
                                    <button type="button" onclick="toggleAnswerEdit({{ $answer->id }})" 
                                            class="text-blue-600 hover:text-blue-800 text-sm font-medium px-3 py-1 border border-blue-200 rounded hover:bg-blue-50 transition-colors">
                                        Edit
                                    </button>   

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
                            @endif
                        </div>

                            @if(Auth::id() === $answer->author_id || Auth::user()->canModerate())
                                <div id="answer-form{{ $answer->id }}" class="hidden">
                                    <form action="{{ route('answers.update', $answer->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        
                                        <textarea name="body" rows="6" required
                                            class="w-full border-gray-300 rounded-lg p-3 border focus:ring-2 focus:ring-blue-500 shadow-sm"
                                        >{{ $answer->body }}</textarea>

                                        <div class="flex items-center gap-2 mt-3 justify-end">
                                            <button type="button" onclick="toggleAnswerEdit({{ $answer->id }})" 
                                                class="px-3 py-1.5 text-sm font-medium text-gray-600 hover:text-gray-800 border rounded hover:bg-gray-50">
                                                Cancel
                                            </button>
                                            <button type="submit" 
                                                class="px-4 py-1.5 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700 shadow-sm">
                                                Update
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
    

        <div class="mt-8 bg-white border rounded-lg p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Your Answer</h3>
            
            <form action="{{ route('answers.store', $question->id) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <textarea 
                        name="body" 
                        rows="5" 
                        required
                        class="w-full border-gray-300 rounded-lg p-3 border focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm"
                        placeholder="Type your answer here. Be helpful and polite!"></textarea>
                    @error('body')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 font-medium shadow-sm transition-colors">
                        Post Answer
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection