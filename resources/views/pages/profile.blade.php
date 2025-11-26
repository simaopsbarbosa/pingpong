@extends('layouts.app')

@section('title', $user->display_name . "'s Profile")

@section('content')
    <div class="space-y-6">
        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4">
                <p class="text-green-700">{{ session('success') }}</p>
            </div>
        @endif

        <div class="flex items-start justify-between">
            <h2 class="text-3xl font-bold text-gray-800">
                @if(Auth::id() === $user->id)
                    My Profile
                @else
                    {{ $user->display_name }}'s Profile
                @endif
            </h2>
            @if(Auth::id() === $user->id)
            <a href="{{ route('profile.edit') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Edit Profile
            </a>
            @endif
        </div>

        <!-- Profile Card -->
        <div class="bg-gray-50 border rounded-lg p-6">
            <div class="flex items-start gap-6">
                <!-- Avatar -->
                <div class="shrink-0">
                    @if($user->avatar_url)
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->username }}"
                            class="w-24 h-24 rounded-full border-4 border-white shadow-md">
                    @else
                        <div
                            class="w-24 h-24 rounded-full bg-blue-500 flex items-center justify-center text-white text-3xl font-bold border-4 border-white shadow-md">
                            {{ strtoupper(substr($user->username, 0, 1)) }}
                        </div>
                    @endif
                </div>

                <!-- User Info -->
                <div class="flex-1">
                    <h3 class="text-2xl font-bold text-gray-900">{{ $user->display_name }}</h3>
                    <p class="text-gray-600 text-lg">@<span class="font-medium">{{ $user->username }}</span></p>

                    @if($user->bio)
                        <p class="mt-3 text-gray-700">{{ $user->bio }}</p>
                    @else
                        <p class="mt-3 text-gray-500 italic">No bio provided yet.</p>
                    @endif

                    <!-- Stats -->
                    <div class="mt-4 flex gap-6">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600">{{ $user->reputation }}</div>
                            <div class="text-sm text-gray-600">Reputation</div>
                        </div>
                        
                        @if(Auth::id() === $user->id)
                            <a href="{{ route('questions.mine') }}" class="text-center hover:bg-gray-100 rounded p-1 transition-colors group">
                                <div class="text-2xl font-bold text-gray-800 group-hover:text-blue-600">{{ $questionCount }}</div>
                                <div class="text-sm text-gray-600 group-hover:text-gray-800">Questions</div>
                            </a>
                            <a href="{{ route('answers.mine') }}" class="text-center hover:bg-gray-100 rounded p-1 transition-colors group">
                                <div class="text-2xl font-bold text-blue-600 group-hover:text-blue-800">
                                    {{ $answerCount }}
                                </div>
                                <div class="text-sm text-gray-600 group-hover:text-gray-800">Answers</div>
                            </a>
                        @else
                            <div class="text-center p-1">
                                <div class="text-2xl font-bold text-gray-800">{{ $questionCount }}</div>
                                <div class="text-sm text-gray-600">Questions</div>
                            </div>
                            <div class="text-center p-1">
                                <div class="text-2xl font-bold text-blue-600">
                                    {{ $answerCount }}
                                </div>
                                <div class="text-sm text-gray-600">Answers</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @if(Auth::id() === $user->id)
            <div class="bg-white border rounded-lg p-4">
                <h4 class="font-semibold text-gray-700 mb-2">Email</h4>
                <p class="text-gray-900">{{ $user->email }}</p>
            </div>
            @endif
            
            <div class="bg-white border rounded-lg p-4">
                <h4 class="font-semibold text-gray-700 mb-2">Role</h4>
                <p class="text-gray-900 capitalize">{{ $user->role }}</p>
            </div>
        </div>

        @if(Auth::id() === $user->id)
            <!-- Followed Tags Section -->
            <div class="border-t pt-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-bold text-gray-800">Followed Tags</h3>
                    <a href="{{ route('tags.index') }}" class="text-blue-600 hover:underline text-sm font-medium">
                        Manage Tags →
                    </a>
                </div>
                
                @if($followedTags->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                        @foreach($followedTags as $tag)
                            <div class="bg-white border rounded-lg p-3 hover:shadow-md transition-shadow">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                            {{ $tag->name }}
                                        </span>
                                        <p class="text-xs text-gray-500 mt-2">
                                            {{ $tag->questions_count }} {{ Str::plural('question', $tag->questions_count) }}
                                        </p>
                                    </div>
                                    <form action="{{ route('tags.follow', $tag->id) }}" method="POST" class="ml-2">
                                        @csrf
                                        <button type="submit" 
                                            class="text-gray-400 hover:text-red-600 transition-colors"
                                            title="Unfollow">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-gray-50 border rounded-lg p-6 text-center">
                        <p class="text-gray-600">You're not following any tags yet.</p>
                        <a href="{{ route('tags.index') }}" class="text-blue-600 hover:underline mt-2 inline-block">
                            Browse Tags
                        </a>
                    </div>
                @endif
            </div>

            <!-- Followed Questions Section -->
            <div class="border-t pt-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Followed Questions</h3>
                
                @if($followedQuestions->count() > 0)
                    <div class="space-y-3">
                        @foreach($followedQuestions as $question)
                            <div class="bg-white border rounded-lg p-4 hover:shadow-md transition-shadow">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                            <a href="{{ route('questions.show', $question->id) }}" class="hover:text-blue-600">
                                                {{ $question->title }}
                                            </a>
                                        </h4>
                                        
                                        @if($question->tags->count() > 0)
                                            <div class="flex flex-wrap gap-2 mb-2">
                                                @foreach($question->tags as $tag)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        {{ $tag->name }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                        
                                        <div class="flex items-center gap-4 text-sm text-gray-500">
                                            <span>{{ $question->answers_count }} {{ Str::plural('answer', $question->answers_count) }}</span>
                                            <span>•</span>
                                            <span>{{ $question->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                    
                                    <form action="{{ route('questions.follow', $question->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                            class="text-gray-400 hover:text-red-600 transition-colors shrink-0"
                                            title="Unfollow">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-gray-50 border rounded-lg p-6 text-center">
                        <p class="text-gray-600">You're not following any questions yet.</p>
                        <p class="text-sm text-gray-500 mt-2">Visit question pages and click "Follow" to track them here.</p>
                    </div>
                @endif
            </div>
        @endif

        <!-- Recent Activity Section -->
        <div class="border-t pt-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Recent Activity</h3>
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4">
                <p class="text-blue-700">Activity feed coming soon...</p>
            </div>
        </div>
    </div>
@endsection