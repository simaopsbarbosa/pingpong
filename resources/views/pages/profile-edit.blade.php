@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-bold text-gray-800">Edit Profile</h2>
            <a href="{{ route('profile') }}" class="text-blue-600 hover:underline">
                ← Back to Profile
            </a>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Current Avatar Display -->
            <div class="bg-gray-50 border rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Profile Picture</h3>
                
                <div class="flex items-start gap-6">
                    <div class="flex-shrink-0">
                        @if($user->avatar_url)
                            <img src="{{ asset('storage/' . $user->avatar_url) }}" alt="{{ $user->username }}" class="w-24 h-24 rounded-full border-4 border-white shadow-md" id="avatar-preview">
                        @else
                            <div class="w-24 h-24 rounded-full bg-blue-500 flex items-center justify-center text-white text-3xl font-bold border-4 border-white shadow-md" id="avatar-preview">
                                {{ strtoupper(substr($user->username, 0, 1)) }}
                            </div>
                        @endif
                    </div>

                    <div class="flex-1">
                        <label for="avatar" class="block mb-1 font-medium text-gray-700">Upload New Picture</label>
                        <input
                            id="avatar"
                            type="file"
                            name="avatar"
                            accept="image/*"
                            class="w-full border-gray-300 p-2 border"
                            onchange="previewAvatar(event)"
                        >
                        <p class="text-sm text-gray-500 mt-1">Supported formats: JPG, PNG, GIF. Max size: 2MB</p>
                        @error('avatar')
                            <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Profile Information -->
            <div class="bg-white border rounded-lg p-6 space-y-4">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Profile Information</h3>

                <div>
                    <label for="display_name" class="block mb-1 font-medium text-gray-700">Display Name *</label>
                    <input
                        id="display_name"
                        type="text"
                        name="display_name"
                        value="{{ old('display_name', $user->display_name) }}"
                        required
                        class="w-full border-gray-300 p-2 border focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                    <p class="text-sm text-gray-500 mt-1">This is how your name will appear to other users</p>
                    @error('display_name')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="username" class="block mb-1 font-medium text-gray-700">Username</label>
                    <input
                        id="username"
                        type="text"
                        value="{{ $user->username }}"
                        disabled
                        class="w-full border-gray-300 p-2 border bg-gray-100 text-gray-500 cursor-not-allowed"
                    >
                    <p class="text-sm text-gray-500 mt-1">Username cannot be changed</p>
                </div>

                <div>
                    <label for="email" class="block mb-1 font-medium text-gray-700">Email Address *</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        class="w-full border-gray-300 p-2 border focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                    @error('email')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="bio" class="block mb-1 font-medium text-gray-700">Bio</label>
                    <textarea
                        id="bio"
                        name="bio"
                        rows="4"
                        maxlength="500"
                        class="w-full border-gray-300 p-2 border focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Tell us a bit about yourself..."
                    >{{ old('bio', $user->bio) }}</textarea>
                    <p class="text-sm text-gray-500 mt-1">Maximum 500 characters</p>
                    @error('bio')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Save Changes
                </button>
                <a href="{{ route('profile') }}" class="text-gray-600 hover:underline">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        function previewAvatar(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('avatar-preview');
                    preview.outerHTML = `<img src="${e.target.result}" alt="Avatar preview" class="w-24 h-24 rounded-full border-4 border-white shadow-md" id="avatar-preview">`;
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
    @endpush
@endsection
