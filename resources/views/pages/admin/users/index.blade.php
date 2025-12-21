@extends('layouts.app')

@section('title', 'User Management - Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-bold text-text-primary">User Management</h2>
            <p class="text-text-secondary mt-1">Search, view, and manage user accounts</p>
        </div>
        <a href="{{ route('admin.users.create') }}" 
           class="bg-accent hover:bg-accent-hover text-white font-semibold py-2 px-4 rounded transition-colors">
            + Create New User
        </a>
    </div>

    <!-- Search and Filter Form -->
    <div class="bg-surface border border-surface-highlight rounded-lg p-6">
        <form method="GET" action="{{ route('admin.users.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Search Input -->
                <div class="md:col-span-2">
                    <label for="search" class="block text-sm font-medium text-text-secondary mb-1">
                        Search Users
                    </label>
                    <input 
                        type="text" 
                        name="search" 
                        id="search"
                        value="{{ request('search') }}"
                        placeholder="Search by username, email, or display name..."
                        class="w-full px-4 py-2 border border-surface-highlight bg-background text-text-primary rounded-lg focus:ring-1 focus:ring-accent focus:border-accent placeholder-zinc-500"
                    >
                </div>

                <!-- Role Filter -->
                <div>
                    <label for="role" class="block text-sm font-medium text-text-secondary mb-1">
                        Filter by Role
                    </label>
                    <select 
                        name="role" 
                        id="role"
                        class="w-full px-4 py-2 border border-surface-highlight bg-background text-text-primary rounded-lg focus:ring-1 focus:ring-accent focus:border-accent"
                    >
                        <option value="">All Roles</option>
                        <option value="member" {{ request('role') === 'member' ? 'selected' : '' }}>Member</option>
                        <option value="moderator" {{ request('role') === 'moderator' ? 'selected' : '' }}>Moderator</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-2">
                <button 
                    type="submit"
                    class="bg-accent hover:bg-accent-hover text-white font-semibold py-2 px-6 rounded transition-colors"
                >
                    Search
                </button>
                <a 
                    href="{{ route('admin.users.index') }}"
                    class="bg-surface-highlight hover:bg-zinc-700 text-text-primary font-semibold py-2 px-6 rounded transition-colors"
                >
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-surface border border-surface-highlight rounded-lg overflow-x-auto">
        <table class="w-full divide-y divide-surface-highlight" style="min-width: 900px;">
            <thead class="bg-surface-highlight">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-tertiary uppercase tracking-wider">
                        ID
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-tertiary uppercase tracking-wider">
                        Username
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-tertiary uppercase tracking-wider">
                        Email
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-tertiary uppercase tracking-wider">
                        Display Name
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-tertiary uppercase tracking-wider">
                        Role
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-tertiary uppercase tracking-wider">
                        Reputation
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-text-tertiary uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-surface divide-y divide-surface-highlight">
                @forelse($users as $user)
                    <tr class="hover:bg-surface-highlight/30 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-text-primary">
                            {{ $user->id }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('users.show', $user->id) }}" class="text-accent hover:text-accent-hover hover:underline">
                                {{ $user->username }}
                            </a>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-text-secondary">
                            {{ $user->email }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-text-secondary">
                            {{ $user->display_name ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                @if($user->role === 'Admin') bg-red-900/30 text-red-400
                                @elseif($user->role === 'Moderator') bg-yellow-900/30 text-yellow-400
                                @else bg-blue-900/30 text-blue-400
                                @endif">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-text-secondary">
                            {{ $user->reputation }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-right">
                            <x-dropdown>
                                <x-slot name="trigger">
                                    <button class="text-text-secondary hover:text-text-primary transition-colors p-1 rounded-full hover:bg-surface-highlight/50">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                                        </svg>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <a href="{{ route('admin.users.show', $user) }}" 
                                       class="block px-4 py-2 text-sm text-text-secondary hover:bg-zinc-800 hover:text-text-primary text-left w-full">
                                        View Details
                                    </a>
                                    
                                    @can('update', $user)
                                        <a href="{{ route('admin.users.edit', $user) }}" 
                                           class="block px-4 py-2 text-sm text-text-secondary hover:bg-zinc-800 hover:text-text-primary text-left w-full">
                                            Edit User
                                        </a>
                                    @endcan

                                    @if($user->isBlocked())
                                        @can('unblock', $user)
                                            <form action="{{ route('admin.users.unblock', $user) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="block px-4 py-2 text-sm text-green-400 hover:bg-zinc-800 hover:text-green-300 text-left w-full">
                                                    Unblock User
                                                </button>
                                            </form>
                                        @endcan
                                    @elseif($user->isSuspended())
                                        <form action="{{ route('moderator.users.unsuspend', $user) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="block px-4 py-2 text-sm text-green-400 hover:bg-zinc-800 hover:text-green-300 text-left w-full">
                                                Unsuspend User
                                            </button>
                                        </form>
                                    @else
                                        @can('block', $user)
                                            <form action="{{ route('admin.users.block', $user) }}" method="POST"
                                                  onsubmit="return confirm('Are you sure you want to block this user?');">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="block px-4 py-2 text-sm text-red-400 hover:bg-zinc-800 hover:text-red-300 text-left w-full">
                                                    Block User
                                                </button>
                                            </form>
                                        @endcan
                                        <button type="button" 
                                                onclick="openModal('suspendModal-{{ $user->id }}')"
                                                class="block px-4 py-2 text-sm text-orange-400 hover:bg-zinc-800 hover:text-orange-300 text-left w-full">
                                            Suspend User
                                        </button>
                                    @endif

                                    @can('delete', $user)
                                        <form method="POST" 
                                              action="{{ route('admin.users.destroy', $user) }}" 
                                              onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="block px-4 py-2 text-sm text-red-400 hover:bg-zinc-800 hover:text-red-300 text-left w-full">
                                                Delete User
                                            </button>
                                        </form>
                                    @endcan
                                </x-slot>
                            </x-dropdown>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-text-tertiary">
                            No users found matching your criteria.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $users->withQueryString()->links() }}
    </div>
</div>

{{-- Suspend Modals for each user --}}
@foreach($users as $user)
    @if(!$user->isBlocked() && !$user->isSuspended())
        <x-modal id="suspendModal-{{ $user->id }}"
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
@endforeach
@endsection