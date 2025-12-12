@extends('layouts.app')

@section('title', 'Create User - Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <h2 class="text-3xl font-bold text-text-primary">Create New User</h2>
            <p class="text-text-secondary mt-1">Add a new user account to the system</p>
        </div>
        <x-button href="{{ route('admin.users.index') }}" variant="secondary">
            Back to List
        </x-button>
    </div>

    <!-- Create Form -->
    <div class="bg-surface border border-surface-highlight rounded-lg p-6">
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-6">
            @csrf

            <!-- Username -->
            <div>
                <label for="username" class="block text-sm font-medium text-text-secondary mb-1">
                    Username <span class="text-red-500">*</span>
                </label>
                <x-input 
                    type="text" 
                    name="username" 
                    id="username"
                    value="{{ old('username') }}"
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
                    value="{{ old('email') }}"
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
                    value="{{ old('display_name') }}"
                    class="@error('display_name') border-red-500 @enderror"
                />
                <p class="mt-1 text-sm text-text-tertiary">Optional. If not provided, username will be used.</p>
                @error('display_name')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-text-secondary mb-1">
                    Temporary Password <span class="text-red-500">*</span>
                </label>
                <x-input 
                    type="password" 
                    name="password" 
                    id="password"
                    required
                    class="@error('password') border-red-500 @enderror"
                />
                <p class="mt-1 text-sm text-text-tertiary">Minimum 6 characters. User should change this on first login.</p>
                @error('password')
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
                    class="flex h-10 w-full bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm text-text-primary rounded-lg focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent transition-all hover:border-zinc-700 cursor-pointer @error('role') border-red-500 @enderror"
                >
                    <option value="Member" {{ old('role') === 'Member' ? 'selected' : '' }}>Member</option>
                    <option value="Moderator" {{ old('role') === 'Moderator' ? 'selected' : '' }}>Moderator</option>
                    <option value="Admin" {{ old('role') === 'Admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role')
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
                >{{ old('bio') }}</textarea>
                @error('bio')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center gap-3 pt-4 border-t border-surface-highlight">
                <x-button type="submit" variant="primary">
                    Create User
                </x-button>
                <x-button href="{{ route('admin.users.index') }}" variant="ghost">
                    Cancel
                </x-button>
            </div>
        </form>
    </div>

    <!-- Information Box -->
    <div class="bg-blue-900/20 border-l-4 border-blue-500/50 p-4">
        <h4 class="font-semibold text-blue-400 mb-2">Account Creation Notes:</h4>
        <ul class="text-sm text-blue-300 space-y-1 list-disc list-inside">
            <li>New users will be created with 0 reputation by default</li>
            <li>The temporary password should be communicated securely to the user</li>
            <li>Users with Admin role have full system access</li>
            <li>Users with Moderator role can manage content and reports</li>
        </ul>
    </div>
</div>
@endsection
