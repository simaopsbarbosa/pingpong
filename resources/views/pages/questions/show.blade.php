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
                        <img src="{{ asset('storage/' . $question->author->avatar_url) }}"
                            alt="{{ $question->author->username }}" class="w-12 h-12 rounded-full border border-gray-200">
                    @else
                        <div
                            class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-lg">
                            {{ $question->author ? strtoupper(substr($question->author->username, 0, 1)) : '?' }}
                        </div>
                    @endif
                </div>

                <div class="flex-1">
                    <div class="flex justify-between items-start">
                        <h1 class="text-2xl font-bold text-gray-900 mb-1">{{ $question->title }}</h1>
                        @if(Auth::id() === $question->author_id)
                            <form action="{{ route('questions.destroy', $question->id) }}" method="POST" class="ml-4"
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
                    <div class="flex items-center text-sm text-gray-500 gap-4">
                        <span>Posted by <span
                                class="font-medium text-gray-800">{{ $question->author ? $question->author->display_name : 'Unknown User' }}</span></span>
                        <span>{{ $question->created_at->format('F j, Y, g:i a') }}</span>
                    </div>
                </div>
            </div>

            <!-- Body -->
            <div class="prose max-w-none text-gray-800 mb-8">
                {!! nl2br(e($question->body)) !!}
            </div>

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
    </div>
@endsection