@extends('layouts.app')

@section('title', 'Edit User - Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <h2 class="text-3xl font-bold text-text-primary">Edit User</h2>
            <p class="text-text-secondary mt-1">Modify account information for {{ $user->username }}</p>
        </div>
        <div class="flex gap-2">
            <x-button href="{{ route('admin.users.show', $user) }}" variant="secondary">
                View Details
            </x-button>
            <x-button href="{{ route('admin.users.index') }}" variant="secondary">
                Back to List
            </x-button>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="bg-surface border border-surface-highlight rounded-lg p-6">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Username -->
            <div>
                <label for="username" class="block text-sm font-medium text-text-secondary mb-1">
                    Username <span class="text-red-500">*</span>
                </label>
                <x-input 
                    type="text" 
                    name="username" 
                    id="username"
                    value="{{ old('username', $user->username) }}"
                    required
                    class="@error('username') border-red-500 @enderror"
                />
                @error('username')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-text-secondary mb-1">
                    Email <span class="text-red-500">*</span>
                </label>
                <x-input 
                    type="email" 
                    name="email" 
                    id="email"
                    value="{{ old('email', $user->email) }}"
                    required
                    class="@error('email') border-red-500 @enderror"
                />
                @error('email')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Display Name -->
            <div>
                <label for="display_name" class="block text-sm font-medium text-text-secondary mb-1">
                    Display Name
                </label>
                <x-input 
                    type="text" 
                    name="display_name" 
                    id="display_name"
                    value="{{ old('display_name', $user->display_name) }}"
                    class="@error('display_name') border-red-500 @enderror"
                />
                @error('display_name')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Role -->
            <div>
                <label for="role" class="block text-sm font-medium text-text-secondary mb-1">
                    Role <span class="text-red-500">*</span>
                </label>
                <select 
                    name="role" 
                    id="role"
                    required
                    class="flex h-10 w-full bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm text-text-primary rounded-lg focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent transition-all hover:border-zinc-700 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed @error('role') border-red-500 @enderror"
                    @if(Auth::id() === $user->id) disabled @endif
                >
                    <option value="Member" {{ old('role', $user->role) === 'Member' ? 'selected' : '' }}>Member</option>
                    <option value="Moderator" {{ old('role', $user->role) === 'Moderator' ? 'selected' : '' }}>Moderator</option>
                    <option value="Admin" {{ old('role', $user->role) === 'Admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @if(Auth::id() === $user->id)
                    <p class="mt-1 text-sm text-yellow-500">You cannot change your own role.</p>
                @endif
                @error('role')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Reputation -->
            <div>
                <label for="reputation" class="block text-sm font-medium text-text-secondary mb-1">
                    Reputation
                </label>
                <x-input 
                    type="number" 
                    name="reputation" 
                    id="reputation"
                    value="{{ old('reputation', $user->reputation) }}"
                    min="0"
                    class="@error('reputation') border-red-500 @enderror"
                />
                <p class="mt-1 text-sm text-text-tertiary">Manually adjust the user's reputation score if needed.</p>
                @error('reputation')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Bio -->
            <div>
                <label for="bio" class="block text-sm font-medium text-text-secondary mb-1">
                    Bio
                </label>
                <textarea 
                    name="bio" 
                    id="bio"
                    rows="4"
                    class="flex w-full bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm text-text-primary placeholder:text-zinc-500 focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent @error('bio') border-red-500 @enderror"
                >{{ old('bio', $user->bio) }}</textarea>
                @error('bio')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- New Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-text-secondary mb-1">
                    New Password
                </label>
                <x-input 
                    type="password" 
                    name="password" 
                    id="password"
                    class="@error('password') border-red-500 @enderror"
                />
                <p class="mt-1 text-sm text-text-tertiary">Leave blank to keep the current password. Minimum 6 characters if changing.</p>
                @error('password')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center gap-3 pt-4 border-t border-surface-highlight">
                <x-button type="submit" variant="primary">
                    Update User
                </x-button>
                <x-button href="{{ route('admin.users.show', $user) }}" variant="ghost">
                    Cancel
                </x-button>
            </div>
        </form>
    </div>

    <!-- Warning Box -->
    @if(old('role', $user->role) !== $user->role)
        <div class="bg-yellow-900/20 border-l-4 border-yellow-500/50 p-4">
            <h4 class="font-semibold text-yellow-400 mb-2">Role Change Warning:</h4>
            <p class="text-sm text-yellow-300">
                Changing a user's role will immediately affect their permissions and access to system features. 
                Make sure this change is intentional and approved.
            </p>
        </div>
    @endif
</div>
@endsection
