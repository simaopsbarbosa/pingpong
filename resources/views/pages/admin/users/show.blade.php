@extends('layouts.app')

@section('title', 'User Details - Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <h2 class="text-3xl font-bold text-text-primary">User Details</h2>
            <p class="text-text-secondary mt-1">Viewing account information for {{ $user->username }}</p>
        </div>
        <div class="flex gap-2">
            <x-button href="{{ route('admin.users.edit', $user) }}" variant="primary">
                Edit User
            </x-button>
            @if ($user->isBlocked())
                <form action="{{ route('admin.users.unblock', $user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <x-button type="submit" variant="success">
                        Unblock User
                    </x-button>
                </form>
            @elseif($user->isSuspended())
                <form action="{{ route('moderator.users.unsuspend', $user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <x-button type="submit" variant="success">
                        Unsuspend User
                    </x-button>
                </form>
            @else
                <x-button type="button" variant="warning" onclick="openModal('suspendModal')">
                    Suspend User
                </x-button>
                <form action="{{ route('admin.users.block', $user) }}" method="POST"
                      onsubmit="return confirm('Are you sure you want to block this user? They will not be able to publish new content, update existing content, or vote.');">
                    @csrf
                    @method('PUT')
                    <x-button type="submit" variant="danger">
                        Block User
                    </x-button>
                </form>
            @endif
            <x-button href="{{ route('admin.users.index') }}" variant="secondary">
                Back to List
            </x-button>
        </div>
    </div>

    <!-- User Information Card -->
    <div class="bg-surface border border-surface-highlight rounded-lg p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div class="space-y-4">
                <div>
                    <h3 class="text-sm font-medium text-text-secondary">User ID</h3>
                    <p class="mt-1 text-lg text-text-primary">{{ $user->id }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-text-secondary">Username</h3>
                    <p class="mt-1 text-lg text-text-primary font-semibold">{{ $user->username }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-text-secondary">Email</h3>
                    <p class="mt-1 text-lg text-text-primary">{{ $user->email }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-text-secondary">Display Name</h3>
                    <p class="mt-1 text-lg text-text-primary">{{ $user->display_name ?? 'Not set' }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-text-secondary">Avatar URL</h3>
                    <div class="mt-1 flex items-center gap-3">
                        @if($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" 
                                 alt="{{ $user->username }}'s avatar" 
                                 class="w-16 h-16 rounded-full bg-surface-highlight object-cover border border-surface-highlight">
                            <a href="{{ $user->avatar_url }}" 
                               target="_blank" 
                               class="text-accent hover:underline text-sm break-all">
                                {{ Str::limit($user->avatar_url, 50) }}
                            </a>
                        @else
                            <div class="w-16 h-16 rounded-full bg-surface-highlight flex items-center justify-center border border-surface-highlight">
                                <span class="text-text-secondary text-xs">No Avatar</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-4">
                <div>
                    <h3 class="text-sm font-medium text-text-secondary">Role</h3>
                    <span class="inline-block mt-1 px-3 py-1 text-sm font-semibold rounded-full
                        @if($user->role === 'Admin') bg-red-900/30 text-red-400
                        @elseif($user->role === 'Moderator') bg-yellow-900/30 text-yellow-400
                        @else bg-green-900/30 text-green-400
                        @endif">
                        {{ $user->role }}
                    </span>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-text-secondary">Reputation</h3>
                    <p class="mt-1 text-lg text-text-primary font-semibold">{{ $user->reputation }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-text-secondary">Bio</h3>
                    <p class="mt-1 text-text-primary">{{ $user->bio ?? 'No bio provided' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Card -->
    <div class="bg-surface border border-surface-highlight rounded-lg p-6">
        <h3 class="text-xl font-semibold text-text-primary mb-4">Account Statistics</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-blue-900/20 border border-blue-900/30 rounded-lg p-4">
                <p class="text-sm text-blue-400 font-medium">Total Notifications</p>
                <p class="text-2xl font-bold text-blue-200 mt-1">{{ $stats['total_notifications'] }}</p>
            </div>
            <div class="bg-yellow-900/20 border border-yellow-900/30 rounded-lg p-4">
                <p class="text-sm text-yellow-400 font-medium">Unread Notifications</p>
                <p class="text-2xl font-bold text-yellow-200 mt-1">{{ $stats['unread_notifications'] }}</p>
            </div>
            <div class="bg-green-900/20 border border-green-900/30 rounded-lg p-4">
                <p class="text-sm text-green-400 font-medium">Reputation Score</p>
                <p class="text-2xl font-bold text-green-200 mt-1">{{ $user->reputation }}</p>
            </div>
        </div>
    </div>

    <!-- Recent Notifications -->
    @if($user->notifications->count() > 0)
        <div class="bg-surface border border-surface-highlight rounded-lg p-6">
            <h3 class="text-xl font-semibold text-text-primary mb-4">Recent Notifications</h3>
            <div class="space-y-3">
                @foreach($user->notifications as $notification)
                    <div class="border-l-4 {{ $notification->is_read ? 'border-zinc-700 bg-zinc-900/30' : 'border-blue-500 bg-blue-900/10' }} p-4 transition-colors">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-text-primary">{{ $notification->content }}</p>
                                <p class="text-xs text-text-tertiary mt-1">
                                    {{ $notification->type }} • {{ $notification->created_at }}
                                </p>
                            </div>
                            @if(!$notification->is_read)
                                <span class="ml-2 px-2 py-1 text-xs font-semibold bg-blue-900/30 text-blue-400 rounded">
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
        <div class="bg-red-900/10 border border-red-900/30 rounded-lg p-6">
            <h3 class="text-xl font-semibold text-red-400 mb-2">Danger Zone</h3>
            <p class="text-sm text-red-300 mb-4">
                Once you delete a user account, there is no going back. Please be certain.
            </p>
            <form method="POST" 
                  action="{{ route('admin.users.destroy', $user) }}"
                  onsubmit="return confirm('Are you absolutely sure you want to delete this user? This action cannot be undone and will anonymize all their content.');">
                @csrf
                @method('DELETE')
                <x-button type="submit" variant="danger">
                    Delete This User Account
                </x-button>
            </form>
        </div>
    @endif
</div>

{{-- Suspend Modal --}}
@if(!$user->isBlocked() && !$user->isSuspended())
    <x-modal id="suspendModal"
             title="Suspend {{ $user->display_name }}"
             submitLabel="Confirm Suspension"
             variant="danger"
             submitAction="{{ route('moderator.users.suspend', $user) }}"
             method="PUT">
        <div class="mb-4">
            <label class="block text-sm text-text-secondary mb-1">Reason</label>
            <textarea name="reason" rows="3" required
                class="w-full bg-zinc-950 border border-zinc-700 rounded-md p-2 text-sm"></textarea>
        </div>
        <div class="mb-6">
            <label class="block text-sm text-text-secondary mb-1">Suspension duration (days)</label>
            <input type="number" name="duration" min="1" max="365" required
                class="w-full bg-zinc-950 border border-zinc-700 rounded-md p-2 text-sm">
        </div>
    </x-modal>
@endif
@endsection
