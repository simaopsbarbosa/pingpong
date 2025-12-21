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
            <div class="bg-surface border border-surface-highlight p-6">
                <h3 class="text-lg font-semibold text-text-primary mb-4">Profile Picture</h3>

                <div class="flex items-start gap-6">
                    <div class="shrink-0">
                        @if($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->username }}"
                                class="w-28 h-28 border-4 border-surface-highlight object-cover bg-zinc-950"
                                id="avatar-preview">
                        @else
                            <div class="w-28 h-28 bg-zinc-950 flex items-center justify-center text-accent text-4xl font-bold border-4 border-surface-highlight"
                                id="avatar-preview">
                                {{ strtoupper(substr($user->username, 0, 1)) }}
                            </div>
                        @endif
                    </div>

                    <div class="flex-1">
                        <label for="avatar" class="block mb-2 text-sm font-medium text-text-secondary">Upload New Picture</label>
                        <div class="relative">
                            <input id="avatar" type="file" name="avatar" accept="image/*"
                                class="hidden"
                                onchange="previewAvatar(event)">
                            <label for="avatar" 
                                class="flex items-center gap-3 px-4 py-3 bg-zinc-950 border border-surface-highlight text-text-secondary cursor-pointer hover:border-accent hover:text-text-primary transition-colors group">
                                <svg class="w-5 h-5 text-text-tertiary group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-sm" id="avatar-filename">Choose an image...</span>
                            </label>
                        </div>
                        <p class="text-xs text-text-tertiary mt-2">JPG, PNG, GIF • Max 2MB</p>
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
                    <input id="display_name" type="text" name="display_name"
                        value="{{ old('display_name', $user->display_name) }}" required
                        class="w-full border-surface-highlight bg-background text-text-primary p-2 border rounded focus:ring-1 focus:ring-accent focus:border-accent placeholder-zinc-500">
                    <p class="text-sm text-text-tertiary mt-1">This is how your name will appear to other users</p>
                    @error('display_name')
                        <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="username" class="block mb-1 font-medium text-text-secondary">Username</label>
                    <input id="username" type="text" value="{{ $user->username }}" disabled
                        class="w-full border-surface-highlight p-2 border bg-surface-highlight text-text-tertiary rounded cursor-not-allowed">
                    <p class="text-sm text-text-tertiary mt-1">Username cannot be changed</p>
                </div>

                <div>
                    <label for="email" class="block mb-1 font-medium text-text-secondary">Email Address *</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full border-surface-highlight bg-background text-text-primary p-2 border rounded focus:ring-1 focus:ring-accent focus:border-accent placeholder-zinc-500">
                    @error('email')
                        <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="bio" class="block mb-1 font-medium text-text-secondary">Bio</label>
                    <textarea id="bio" name="bio" rows="4" maxlength="500"
                        class="w-full border-surface-highlight bg-background text-text-primary p-2 border rounded focus:ring-1 focus:ring-accent focus:border-accent placeholder-zinc-500"
                        placeholder="Tell us a bit about yourself...">{{ old('bio', $user->bio) }}</textarea>
                    <p class="text-sm text-text-tertiary mt-1">Maximum 500 characters</p>
                    @error('bio')
                        <span class="text-red-400 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Notification Preferences -->
            <div class="bg-surface border border-surface-highlight rounded-lg p-6 space-y-4">
                <h3 class="text-lg font-semibold text-text-primary mb-4">Notification Preferences</h3>
                <p class="text-sm text-text-secondary mb-4">Choose how you want to be notified about activity.</p>

                <div class="space-y-4">
                    
                    <div class="flex items-center justify-between py-3 border-b border-surface-highlight/50">
                        <div>
                            <p class="font-medium text-text-primary">New Answers</p>
                            <p class="text-xs text-text-secondary">When someone posts an answer to your question</p>
                        </div>
                        <div class="flex gap-6">
                            <x-toggle 
                                name="preferences[answer][database]" 
                                label="In-App" 
                                :checked="$user->wantsNotification('answer', 'database')" 
                            />
                            <x-toggle 
                                name="preferences[answer][mail]" 
                                label="Email" 
                                :checked="$user->wantsNotification('answer', 'mail')" 
                            />
                        </div>
                    </div>

                    <div class="flex items-center justify-between py-3 border-b border-surface-highlight/50">
                        <div>
                            <p class="font-medium text-text-primary">New Comments</p>
                            <p class="text-xs text-text-secondary">When someone comments on your posts</p>
                        </div>
                        <div class="flex gap-6">
                            <x-toggle 
                                name="preferences[comment][database]" 
                                label="In-App" 
                                :checked="$user->wantsNotification('comment', 'database')" 
                            />
                            <x-toggle 
                                name="preferences[comment][mail]" 
                                label="Email" 
                                :checked="$user->wantsNotification('comment', 'mail')" 
                            />
                        </div>
                    </div>

                    <div class="flex items-center justify-between py-3 border-b border-surface-highlight/50">
                        <div>
                            <p class="font-medium text-text-primary">Answer Accepted</p>
                            <p class="text-xs text-text-secondary">When your answer is marked as the best solution</p>
                        </div>
                        <div class="flex gap-6">
                            <x-toggle 
                                name="preferences[accept][database]" 
                                label="In-App" 
                                :checked="$user->wantsNotification('accept', 'database')" 
                            />
                            <x-toggle 
                                name="preferences[accept][mail]" 
                                label="Email" 
                                :checked="$user->wantsNotification('accept', 'mail')" 
                            />
                        </div>
                    </div>

                    <div class="flex items-center justify-between py-3 border-b border-surface-highlight/50">
                        <div>
                            <p class="font-medium text-text-primary">Followed Questions</p>
                            <p class="text-xs text-text-secondary">Updates on questions you follow</p>
                        </div>
                        <div class="flex gap-6">
                            <x-toggle 
                                name="preferences[follow][database]" 
                                label="In-App" 
                                :checked="$user->wantsNotification('follow', 'database')" 
                            />
                            <x-toggle 
                                name="preferences[follow][mail]" 
                                label="Email" 
                                :checked="$user->wantsNotification('follow', 'mail')" 
                            />
                        </div>
                    </div>

                    <div class="flex items-center justify-between py-3">
                        <div>
                            <p class="font-medium text-text-primary">Upvotes</p>
                            <p class="text-xs text-text-secondary">When someone upvotes your content</p>
                        </div>
                        <div class="flex gap-6">
                            <x-toggle 
                                name="preferences[vote][database]" 
                                label="In-App" 
                                :checked="$user->wantsNotification('vote', 'database')" 
                            />
                         </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-between">
                <button type="submit"
                    class="bg-accent text-white px-6 py-2 rounded hover:bg-accent-hover focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 focus:ring-offset-background transition-colors font-medium">
                    Save Changes
                </button>
                <a href="{{ route('profile') }}"
                    class="text-text-secondary hover:text-text-primary hover:underline transition-colors">
                    Cancel
                </a>
            </div>
        </form>

        <!-- Danger Zone -->
        <div class="bg-red-900/10 border border-red-900/30 rounded-lg p-6 mt-8 mb-8">
            <h3 class="text-xl font-semibold text-red-400 mb-4">Danger Zone</h3>
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <p class="font-medium text-text-primary">Delete Account</p>
                    <p class="text-sm text-text-secondary">Permanently delete your account and all your data. This action
                        cannot be undone.</p>
                </div>

                <button type="button" onclick="openModal('delete-account-modal')"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded transition-colors font-medium">
                    Delete Account
                </button>
            </div>
        </div>
    </div>

    <!-- Delete Account Modal -->
    <x-modal id="delete-account-modal" 
             title="Are you sure you want to delete your account?" 
             submitLabel="Delete Account" 
             cancelLabel="Cancel" 
             variant="danger" 
             submitAction="{{ route('profile.destroy') }}" 
             method="DELETE">
             
        <p class="text-text-secondary mb-6">
            Once your account is deleted, all of your resources and data will be permanently deleted.
            Your content (questions, answers, comments) will remain but will be anonymized.
            Please enter your password to confirm you would like to permanently delete your account.
        </p>

        <div class="mb-6">
            <label for="password" class="sr-only">Password</label>
            <input id="password" name="password" type="password"
                class="w-full border-surface-highlight bg-background text-text-primary p-2 border rounded focus:ring-1 focus:ring-accent focus:border-accent"
                placeholder="Password" required>
            @if($errors->userDeletion->has('password'))
                <span class="text-red-400 text-sm mt-1 block">{{ $errors->userDeletion->first('password') }}</span>
            @endif
        </div>
    </x-modal>

    @push('scripts')
        @if($errors->userDeletion->isNotEmpty())
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    openModal('delete-account-modal');
                });
            </script>
        @endif
        <script>
            function previewAvatar(event) {
                const file = event.target.files[0];
                if (file) {
                    // Update filename display
                    const filenameEl = document.getElementById('avatar-filename');
                    if (filenameEl) {
                        filenameEl.textContent = file.name;
                    }
                    
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        const preview = document.getElementById('avatar-preview');
                        const tempImg = document.createElement('img');
                        tempImg.src = e.target.result;
                        tempImg.alt = "Avatar preview";
                        tempImg.className = "w-28 h-28 border-4 border-surface-highlight object-cover bg-zinc-950";
                        tempImg.id = "avatar-preview";
                        preview.replaceWith(tempImg);
                    }
                    reader.readAsDataURL(file);
                }
            }
        </script>
    @endpush
@endsection