@extends('layouts.app')

@section('title', 'Edit User - Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-bold text-gray-800">Edit User</h2>
            <p class="text-gray-600 mt-1">Modify account information for {{ $user->username }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.users.show', $user) }}" 
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 px-4 rounded">
                View Details
            </a>
            <a href="{{ route('admin.users.index') }}" 
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 px-4 rounded">
                Back to List
            </a>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="bg-white border rounded-lg p-6">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Username -->
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 mb-1">
                    Username <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="username" 
                    id="username"
                    value="{{ old('username', $user->username) }}"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('username') border-red-500 @enderror"
                >
                @error('username')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                    Email <span class="text-red-500">*</span>
                </label>
                <input 
                    type="email" 
                    name="email" 
                    id="email"
                    value="{{ old('email', $user->email) }}"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('email') border-red-500 @enderror"
                >
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Display Name -->
            <div>
                <label for="display_name" class="block text-sm font-medium text-gray-700 mb-1">
                    Display Name
                </label>
                <input 
                    type="text" 
                    name="display_name" 
                    id="display_name"
                    value="{{ old('display_name', $user->display_name) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('display_name') border-red-500 @enderror"
                >
                @error('display_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Role -->
            <div>
                <label for="role" class="block text-sm font-medium text-gray-700 mb-1">
                    Role <span class="text-red-500">*</span>
                </label>
                <select 
                    name="role" 
                    id="role"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('role') border-red-500 @enderror"
                    @if(Auth::id() === $user->id) disabled @endif
                >
                    <option value="Member" {{ old('role', $user->role) === 'Member' ? 'selected' : '' }}>Member</option>
                    <option value="Moderator" {{ old('role', $user->role) === 'Moderator' ? 'selected' : '' }}>Moderator</option>
                    <option value="Admin" {{ old('role', $user->role) === 'Admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @if(Auth::id() === $user->id)
                    <p class="mt-1 text-sm text-yellow-600">You cannot change your own role.</p>
                @endif
                @error('role')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Reputation -->
            <div>
                <label for="reputation" class="block text-sm font-medium text-gray-700 mb-1">
                    Reputation
                </label>
                <input 
                    type="number" 
                    name="reputation" 
                    id="reputation"
                    value="{{ old('reputation', $user->reputation) }}"
                    min="0"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('reputation') border-red-500 @enderror"
                >
                <p class="mt-1 text-sm text-gray-500">Manually adjust the user's reputation score if needed.</p>
                @error('reputation')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Bio -->
            <div>
                <label for="bio" class="block text-sm font-medium text-gray-700 mb-1">
                    Bio
                </label>
                <textarea 
                    name="bio" 
                    id="bio"
                    rows="4"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('bio') border-red-500 @enderror"
                >{{ old('bio', $user->bio) }}</textarea>
                @error('bio')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- New Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                    New Password
                </label>
                <input 
                    type="password" 
                    name="password" 
                    id="password"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('password') border-red-500 @enderror"
                >
                <p class="mt-1 text-sm text-gray-500">Leave blank to keep the current password. Minimum 6 characters if changing.</p>
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Buttons -->
            <div class="flex gap-3 pt-4">
                <button 
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded"
                >
                    Update User
                </button>
                <a 
                    href="{{ route('admin.users.show', $user) }}"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 px-6 rounded"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <!-- Warning Box -->
    @if(old('role', $user->role) !== $user->role)
        <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4">
            <h4 class="font-semibold text-yellow-800 mb-2">Role Change Warning:</h4>
            <p class="text-sm text-yellow-700">
                Changing a user's role will immediately affect their permissions and access to system features. 
                Make sure this change is intentional and approved.
            </p>
        </div>
    @endif
</div>
@endsection
