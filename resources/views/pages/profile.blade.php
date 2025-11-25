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

        <!-- Recent Activity Section -->
        <div class="border-t pt-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Recent Activity</h3>
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4">
                <p class="text-blue-700">Activity feed coming soon...</p>
            </div>
        </div>
    </div>
@endsection