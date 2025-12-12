@extends('layouts.app')

@section('title', 'Admin Permissions - Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-bold text-text-primary">Administrator & Moderator Management</h2>
            <p class="text-text-secondary mt-1">Manage administrator accounts and assign permissions</p>
        </div>
        <a href="{{ route('admin.users.index') }}" 
           class="bg-surface-highlight hover:bg-zinc-700 text-text-primary font-semibold py-2 px-4 rounded transition-colors">
            ← Back to Users
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-blue-900/20 border-l-4 border-blue-500 p-4">
            <p class="text-blue-400">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Administrators Section -->
    <div class="bg-surface border border-surface-highlight rounded-lg">
        <div class="bg-red-900/20 border-b border-surface-highlight px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-semibold text-red-400">Administrators</h3>
                    <p class="text-sm text-text-secondary mt-1">Full system access and control</p>
                </div>
                <span class="bg-red-900/30 text-red-400 text-sm font-semibold px-3 py-1 rounded-full">
                    {{ $admins->count() }} Admin{{ $admins->count() !== 1 ? 's' : '' }}
                </span>
            </div>
        </div>
        
        <div class="p-6">
            @if($admins->count() > 0)
                <div class="space-y-3">
                    @foreach($admins as $admin)
                        <div class="flex items-center justify-between bg-surface-highlight/30 border border-surface-highlight rounded-lg p-4 hover:border-accent/30 transition-colors">
                            <div class="flex items-center gap-4">
                                @if($admin->avatar_url)
                                    <img src="{{ $admin->avatar_url }}" 
                                         alt="{{ $admin->username }}" 
                                         class="w-12 h-12 rounded-full object-cover">
                                @else
                                    <div class="w-12 h-12 rounded-full bg-red-900/30 flex items-center justify-center">
                                        <span class="text-red-400 font-bold text-lg">
                                            {{ strtoupper(substr($admin->username, 0, 1)) }}
                                        </span>
                                    </div>
                                @endif
                                
                                <div>
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('admin.users.show', $admin) }}" 
                                           class="text-text-primary font-semibold hover:text-accent hover:underline">
                                            {{ $admin->username }}
                                        </a>
                                        @if(Auth::id() === $admin->id)
                                            <span class="bg-blue-900/30 text-blue-400 text-xs font-semibold px-2 py-0.5 rounded">
                                                You
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-text-secondary">{{ $admin->email }}</p>
                                    <p class="text-xs text-text-tertiary mt-0.5">
                                        {{ $admin->display_name ?? 'No display name' }} • {{ $admin->reputation }} reputation
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.users.edit', $admin) }}" 
                                   class="bg-purple-900/30 hover:bg-purple-900/50 text-purple-400 text-sm font-semibold py-2 px-4 rounded transition-colors">
                                    Edit
                                </a>
                                @if(Auth::id() !== $admin->id)
                                    <form method="POST" 
                                          action="{{ route('admin.users.demote', $admin) }}"
                                          onsubmit="return confirm('Are you sure you want to demote {{ $admin->username }} from Administrator to Member?');">
                                        @csrf
                                        <button type="submit" 
                                                class="bg-yellow-900/30 hover:bg-yellow-900/50 text-yellow-400 text-sm font-semibold py-2 px-4 rounded transition-colors">
                                            Demote
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-text-tertiary italic">Cannot modify yourself</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-text-tertiary text-center py-4">No administrators found.</p>
            @endif
        </div>
    </div>

    <!-- Moderators Section -->
    <div class="bg-surface border border-surface-highlight rounded-lg">
        <div class="bg-yellow-900/20 border-b border-surface-highlight px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-semibold text-yellow-400">Moderators</h3>
                    <p class="text-sm text-text-secondary mt-1">Content moderation and community management</p>
                </div>
                <span class="bg-yellow-900/30 text-yellow-400 text-sm font-semibold px-3 py-1 rounded-full">
                    {{ $moderators->count() }} Moderator{{ $moderators->count() !== 1 ? 's' : '' }}
                </span>
            </div>
        </div>
        
        <div class="p-6">
            @if($moderators->count() > 0)
                <div class="space-y-3">
                    @foreach($moderators as $moderator)
                        <div class="flex items-center justify-between bg-surface-highlight/30 border border-surface-highlight rounded-lg p-4 hover:border-accent/30 transition-colors">
                            <div class="flex items-center gap-4">
                                @if($moderator->avatar_url)
                                    <img src="{{ $moderator->avatar_url }}" 
                                         alt="{{ $moderator->username }}" 
                                         class="w-12 h-12 rounded-full object-cover">
                                @else
                                    <div class="w-12 h-12 rounded-full bg-yellow-900/30 flex items-center justify-center">
                                        <span class="text-yellow-400 font-bold text-lg">
                                            {{ strtoupper(substr($moderator->username, 0, 1)) }}
                                        </span>
                                    </div>
                                @endif
                                
                                <div>
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('admin.users.show', $moderator) }}" 
                                           class="text-text-primary font-semibold hover:text-accent hover:underline">
                                            {{ $moderator->username }}
                                        </a>
                                    </div>
                                    <p class="text-sm text-text-secondary">{{ $moderator->email }}</p>
                                    <p class="text-xs text-text-tertiary mt-0.5">
                                        {{ $moderator->display_name ?? 'No display name' }} • {{ $moderator->reputation }} reputation
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.users.edit', $moderator) }}" 
                                   class="bg-purple-900/30 hover:bg-purple-900/50 text-purple-400 text-sm font-semibold py-2 px-4 rounded transition-colors">
                                    Edit
                                </a>
                                <form method="POST" 
                                      action="{{ route('admin.users.promote', $moderator) }}"
                                      class="inline">
                                    @csrf
                                    <input type="hidden" name="role" value="Admin">
                                    <button type="submit" 
                                            class="bg-red-900/30 hover:bg-red-900/50 text-red-400 text-sm font-semibold py-2 px-4 rounded transition-colors"
                                            onclick="return confirm('Are you sure you want to promote {{ $moderator->username }} to Administrator?');">
                                        Promote to Admin
                                    </button>
                                </form>
                                <form method="POST" 
                                      action="{{ route('admin.users.demote', $moderator) }}"
                                      class="inline">
                                    @csrf
                                    <button type="submit" 
                                            class="bg-surface-highlight hover:bg-zinc-700 text-text-secondary text-sm font-semibold py-2 px-4 rounded transition-colors"
                                            onclick="return confirm('Are you sure you want to demote {{ $moderator->username }} to Member?');">
                                        Demote
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-text-tertiary text-center py-4">No moderators found.</p>
            @endif
        </div>
    </div>

    <!-- Quick Actions Info -->
    <div class="bg-blue-900/20 border-l-4 border-blue-500 p-4">
        <h4 class="text-blue-400 font-semibold mb-2">Permission Management Guidelines</h4>
        <ul class="text-sm text-blue-200 space-y-1 list-disc list-inside">
            <li><strong>Administrators</strong> have full system access including user management, content moderation, and system settings</li>
            <li><strong>Moderators</strong> can moderate content, manage reports, and enforce community guidelines</li>
            <li>You cannot modify your own administrator role to prevent accidental lockout</li>
            <li>Role changes take effect immediately and affect all permissions</li>
            <li>Consider promoting trusted moderators to administrators for distributed management</li>
        </ul>
    </div>

    <!-- Promote Regular Users -->
    <div class="bg-surface border border-surface-highlight rounded-lg p-6">
        <h3 class="text-xl font-semibold text-text-primary mb-4">Promote Regular Users</h3>
        <p class="text-text-secondary mb-4">
            To promote a regular member to Moderator or Administrator, go to the 
            <a href="{{ route('admin.users.index') }}" class="text-accent hover:text-accent-hover hover:underline">User Management</a> 
            page and edit their profile to change their role.
        </p>
        <a href="{{ route('admin.users.index', ['role' => 'member']) }}" 
           class="inline-block bg-accent hover:bg-accent-hover text-white font-semibold py-2 px-4 rounded transition-colors">
            View All Members
        </a>
    </div>
</div>
@endsection
