@extends('layouts.app')

@section('content')
    <div class="space-y-4">
        <h2 class="text-2xl font-bold text-gray-800">My Feed</h2>
        <p class="text-gray-600">Welcome to your personal feed, <span class="font-semibold text-gray-900">{{ Auth::user()->display_name }}</span>!</p>
        
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mt-4">
            <p class="text-blue-700">This is a placeholder for the feed content.</p>
        </div>
    </div>
@endsection
