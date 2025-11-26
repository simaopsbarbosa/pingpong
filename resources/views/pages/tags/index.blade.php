@extends('layouts.app')

@section('title', 'Tags')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-800">All Tags</h2>
            <a href="{{ route('feed') }}" class="text-blue-600 hover:underline">
                ← Back to Feed
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4">
                <p class="text-green-700">{{ session('success') }}</p>
            </div>
        @endif

        <div class="bg-white border rounded-lg p-6 shadow-sm">
            <p class="text-gray-600 mb-6">Follow tags to personalize your feed with relevant questions.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($tags as $tag)
                    <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                    {{ $tag->name }}
                                </h3>
                                <p class="text-sm text-gray-600">
                                    {{ $tag->questions_count }} {{ Str::plural('question', $tag->questions_count) }}
                                </p>
                            </div>
                            <form action="{{ route('tags.follow', $tag->id) }}" method="POST" class="ml-2">
                                @csrf
                                @if($tag->is_following)
                                    <button type="submit" 
                                        class="px-3 py-1.5 text-sm font-medium text-gray-700 bg-gray-200 rounded hover:bg-gray-300 transition-colors">
                                        Following
                                    </button>
                                @else
                                    <button type="submit" 
                                        class="px-3 py-1.5 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700 transition-colors">
                                        Follow
                                    </button>
                                @endif
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
