@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-bold text-text-primary">Edit Profile</h2>
            <a href="{{ route('profile') }}" class="text-accent hover:underline">
                ← Back to Profile
            </a>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Current Avatar Display -->
            <div class="bg-surface border border-surface-highlight rounded-lg p-6">
                <h3 class="text-lg font-semibold text-text-primary mb-4">Profile Picture</h3>
                
                <div class="flex items-start gap-6">
                    <div class="shrink-0">
                        @if($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->username }}" class="w-24 h-24 rounded-full border-4 border-surface-highlight shadow-md object-cover bg-surface-highlight" id="avatar-preview">
                        @else
                            <div class="w-24 h-24 rounded-full bg-surface-highlight flex items-center justify-center text-accent text-3xl font-bold border-4 border-surface-highlight shadow-md" id="avatar-preview">
                                {{ strtoupper(substr($user->username, 0, 1)) }}
                            </div>
                        @endif
                    </div>

                    <div class="flex-1">
                        <label for="avatar" class="block mb-1 font-medium text-text-secondary">Upload New Picture</label>
                        <input
                            id="avatar"
                            type="file"
                            name="avatar"
                            accept="image/*"
                            class="w-full border-surface-highlight bg-background p-2 border text-text-primary rounded"
                            onchange="previewAvatar(event)"
                        >
                        <p class="text-sm text-text-tertiary mt-1">Supported formats: JPG, PNG, GIF. Max size: 2MB</p>
                        @error('avatar')
                            <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Profile Information -->
            <div class="bg-surface border border-surface-highlight rounded-lg p-6 space-y-4">
                <h3 class="text-lg font-semibold text-text-primary mb-4">Profile Information</h3>

                <div>
                    <label for="display_name" class="block mb-1 font-medium text-text-secondary">Display Name *</label>
                    <input
                        id="display_name"
                        type="text"
                        name="display_name"
                        value="{{ old('display_name', $user->display_name) }}"
                        required
                        class="w-full border-surface-highlight bg-background text-text-primary p-2 border rounded focus:ring-1 focus:ring-accent focus:border-accent placeholder-zinc-500"
                    >
                    <p class="text-sm text-text-tertiary mt-1">This is how your name will appear to other users</p>
                    @error('display_name')
                        <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="username" class="block mb-1 font-medium text-text-secondary">Username</label>
                    <input
                        id="username"
                        type="text"
                        value="{{ $user->username }}"
                        disabled
                        class="w-full border-surface-highlight p-2 border bg-surface-highlight text-text-tertiary rounded cursor-not-allowed"
                    >
                    <p class="text-sm text-text-tertiary mt-1">Username cannot be changed</p>
                </div>

                <div>
                    <label for="email" class="block mb-1 font-medium text-text-secondary">Email Address *</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        class="w-full border-surface-highlight bg-background text-text-primary p-2 border rounded focus:ring-1 focus:ring-accent focus:border-accent placeholder-zinc-500"
                    >
                    @error('email')
                        <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="bio" class="block mb-1 font-medium text-text-secondary">Bio</label>
                    <textarea
                        id="bio"
                        name="bio"
                        rows="4"
                        maxlength="500"
                        class="w-full border-surface-highlight bg-background text-text-primary p-2 border rounded focus:ring-1 focus:ring-accent focus:border-accent placeholder-zinc-500"
                        placeholder="Tell us a bit about yourself..."
                    >{{ old('bio', $user->bio) }}</textarea>
                    <p class="text-sm text-text-tertiary mt-1">Maximum 500 characters</p>
                    @error('bio')
                        <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-between">
                <button type="submit" class="bg-accent text-zinc-950 px-6 py-2 rounded hover:bg-accent-hover focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 focus:ring-offset-background transition-colors font-medium">
                    Save Changes
                </button>
                <a href="{{ route('profile') }}" class="text-text-secondary hover:text-text-primary hover:underline transition-colors">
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
                    // Recreating the img tag with new src but maintaining classes
                    const tempImg = document.createElement('img');
                    tempImg.src = e.target.result;
                    tempImg.alt = "Avatar preview";
                    tempImg.className = "w-24 h-24 rounded-full border-4 border-surface-highlight shadow-md object-cover bg-surface-highlight";
                    tempImg.id = "avatar-preview";
                    preview.replaceWith(tempImg);
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
    @endpush
@endsection