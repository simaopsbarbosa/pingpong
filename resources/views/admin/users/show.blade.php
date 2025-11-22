@extends('layouts.app')

@section('title', 'User Details - Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-bold text-gray-800">User Details</h2>
            <p class="text-gray-600 mt-1">Viewing account information for {{ $user->username }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.users.edit', $user) }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
                Edit User
            </a>
            <a href="{{ route('admin.users.index') }}" 
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 px-4 rounded">
                Back to List
            </a>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 p-4">
            <p class="text-green-700">{{ session('success') }}</p>
        </div>
    @endif

    <!-- User Information Card -->
    <div class="bg-white border rounded-lg p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div class="space-y-4">
                <div>
                    <h3 class="text-sm font-medium text-gray-500">User ID</h3>
                    <p class="mt-1 text-lg text-gray-900">{{ $user->id }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Username</h3>
                    <p class="mt-1 text-lg text-gray-900 font-semibold">{{ $user->username }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Email</h3>
                    <p class="mt-1 text-lg text-gray-900">{{ $user->email }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Display Name</h3>
                    <p class="mt-1 text-lg text-gray-900">{{ $user->display_name ?? 'Not set' }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Avatar URL</h3>
                    <div class="mt-1 flex items-center gap-3">
                        @if($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" 
                                 alt="{{ $user->username }}'s avatar" 
                                 class="w-16 h-16 rounded-full">
                            <a href="{{ $user->avatar_url }}" 
                               target="_blank" 
                               class="text-blue-600 hover:underline text-sm break-all">
                                {{ Str::limit($user->avatar_url, 50) }}
                            </a>
                        @else
                            <p class="text-gray-500">No avatar</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-4">
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Role</h3>
                    <span class="inline-block mt-1 px-3 py-1 text-sm font-semibold rounded-full
                        @if($user->role === 'Admin') bg-red-100 text-red-800
                        @elseif($user->role === 'Moderator') bg-yellow-100 text-yellow-800
                        @else bg-green-100 text-green-800
                        @endif">
                        {{ $user->role }}
                    </span>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Reputation</h3>
                    <p class="mt-1 text-lg text-gray-900 font-semibold">{{ $user->reputation }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Bio</h3>
                    <p class="mt-1 text-gray-900">{{ $user->bio ?? 'No bio provided' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Card -->
    <div class="bg-white border rounded-lg p-6">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Account Statistics</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-blue-50 rounded-lg p-4">
                <p class="text-sm text-blue-600 font-medium">Total Notifications</p>
                <p class="text-2xl font-bold text-blue-900 mt-1">{{ $stats['total_notifications'] }}</p>
            </div>
            <div class="bg-yellow-50 rounded-lg p-4">
                <p class="text-sm text-yellow-600 font-medium">Unread Notifications</p>
                <p class="text-2xl font-bold text-yellow-900 mt-1">{{ $stats['unread_notifications'] }}</p>
            </div>
            <div class="bg-green-50 rounded-lg p-4">
                <p class="text-sm text-green-600 font-medium">Reputation Score</p>
                <p class="text-2xl font-bold text-green-900 mt-1">{{ $user->reputation }}</p>
            </div>
        </div>
    </div>

    <!-- Recent Notifications -->
    @if($user->notifications->count() > 0)
        <div class="bg-white border rounded-lg p-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Recent Notifications</h3>
            <div class="space-y-3">
                @foreach($user->notifications as $notification)
                    <div class="border-l-4 {{ $notification->is_read ? 'border-gray-300' : 'border-blue-500' }} bg-gray-50 p-4">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">{{ $notification->content }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $notification->type }} • {{ $notification->created_at }}
                                </p>
                            </div>
                            @if(!$notification->is_read)
                                <span class="ml-2 px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded">
                                    Unread
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Danger Zone -->
    @if(Auth::id() !== $user->id)
        <div class="bg-red-50 border border-red-200 rounded-lg p-6">
            <h3 class="text-xl font-semibold text-red-800 mb-2">Danger Zone</h3>
            <p class="text-sm text-red-700 mb-4">
                Once you delete a user account, there is no going back. Please be certain.
            </p>
            <form method="POST" 
                  action="{{ route('admin.users.destroy', $user) }}"
                  onsubmit="return confirm('Are you absolutely sure you want to delete this user? This action cannot be undone and will anonymize all their content.');">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded">
                    Delete This User Account
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
