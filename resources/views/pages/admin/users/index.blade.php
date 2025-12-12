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
        <div class="flex gap-2">
            <a href="{{ route('admin.users.permissions') }}" 
               class="bg-purple-900/30 hover:bg-purple-900/50 text-purple-400 font-semibold py-2 px-4 rounded transition-colors">
                🛡️ Manage Permissions
            </a>
            <a href="{{ route('admin.users.create') }}" 
               class="bg-accent hover:bg-accent-hover text-white font-semibold py-2 px-4 rounded transition-colors">
                + Create New User
            </a>
        </div>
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
                        class="w-full px-4 py-2 border border-zinc-800 bg-zinc-950 text-text-primary rounded-lg focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent transition-all hover:border-zinc-700 cursor-pointer"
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

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-blue-900/20 border-l-4 border-blue-500 p-4">
            <p class="text-blue-400">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Users Table -->
    <div class="bg-surface border border-surface-highlight rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-surface-highlight">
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
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-text-primary">
                            {{ $user->username }}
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
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.users.show', $user) }}" 
                                   class="text-accent hover:text-accent-hover hover:underline">
                                    View
                                </a>
                                <a href="{{ route('admin.users.edit', $user) }}" 
                                   class="text-purple-400 hover:text-purple-300 hover:underline">
                                    Edit
                                </a>
                                @if(Auth::id() !== $user->id)
                                    @if($user->role === 'Member')
                                        <form method="POST" 
                                              action="{{ route('admin.users.promote', $user) }}" 
                                              class="inline">
                                            @csrf
                                            <input type="hidden" name="role" value="Moderator">
                                            <button type="submit" 
                                                    class="text-yellow-400 hover:text-yellow-300 hover:underline"
                                                    title="Promote to Moderator">
                                                ↑ Mod
                                            </button>
                                        </form>
                                    @elseif($user->role === 'Moderator')
                                        <form method="POST" 
                                              action="{{ route('admin.users.promote', $user) }}" 
                                              class="inline">
                                            @csrf
                                            <input type="hidden" name="role" value="Admin">
                                            <button type="submit" 
                                                    class="text-red-400 hover:text-red-300 hover:underline"
                                                    title="Promote to Admin">
                                                ↑ Admin
                                            </button>
                                        </form>
                                        <form method="POST" 
                                              action="{{ route('admin.users.demote', $user) }}" 
                                              class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="text-zinc-400 hover:text-zinc-300 hover:underline"
                                                    title="Demote to Member">
                                                ↓ Member
                                            </button>
                                        </form>
                                    @elseif($user->role === 'Admin')
                                        <form method="POST" 
                                              action="{{ route('admin.users.demote', $user) }}" 
                                              class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="text-zinc-400 hover:text-zinc-300 hover:underline"
                                                    onclick="return confirm('Demote this admin to Member?');"
                                                    title="Demote to Member">
                                                ↓ Demote
                                            </button>
                                        </form>
                                    @endif
                                    <form method="POST" 
                                          action="{{ route('admin.users.destroy', $user) }}" 
                                          class="inline"
                                          onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-300 hover:underline">
                                            Delete
                                        </button>
                                    </form>
                                @endif
                            </div>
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
@endsection