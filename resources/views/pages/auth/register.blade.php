@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-[50vh]">
    <div class="w-full max-w-md">
        <x-card>
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-text-primary">Register</h2>
                <p class="mt-2 text-sm text-text-secondary">
                    Create your account to join the community.
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="displayName" class="block mb-2 text-sm font-medium text-text-primary">Name</label>
                    <x-input
                        id="displayName"
                        type="text"
                        name="displayName"
                        value="{{ old('displayName') }}"
                        autocomplete="name"
                    />
                    @error('displayName')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="username" class="block mb-2 text-sm font-medium text-text-primary">Username</label>
                    <x-input
                        id="username"
                        type="text"
                        name="username"
                        value="{{ old('username') }}"
                        required
                        autofocus
                        autocomplete="username"
                    />
                    @error('username')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block mb-2 text-sm font-medium text-text-primary">E-Mail Address</label>
                    <x-input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        inputmode="email"
                    />
                    @error('email')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block mb-2 text-sm font-medium text-text-primary">Password</label>
                    <x-input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                    />
                    @error('password')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password-confirm" class="block mb-2 text-sm font-medium text-text-primary">Confirm Password</label>
                    <x-input
                        id="password-confirm"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                    />
                </div>

                <div class="flex flex-col gap-4">
                    <x-button type="submit" class="w-full">
                        Register
                    </x-button>
                    
                    <div class="text-center text-sm text-text-secondary">
                        Already have an account? 
                        <a class="text-accent hover:underline" href="{{ route('login') }}">
                            Login
                        </a>
                    </div>
                </div>
            </form>
        </x-card>
        
        <div class="relative my-6">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-surface-highlight"></div>
            </div>
            <div class="relative flex justify-center text-sm">
                <span class="px-2 bg-surface text-text-tertiary">Or continue with</span>
            </div>
        </div>

        <a href="{{ route('google-auth') }}" 
        class="flex items-center justify-center w-full px-4 py-2 bg-white text-gray-700 border border-gray-300 rounded hover:bg-gray-50 font-medium transition-all duration-200 transform hover:-translate-y-0.5 shadow-sm">
            <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="h-5 w-5 mr-2" alt="Google Logo">
            <span>Google</span>
        </a>

        <a href="{{ route('github-auth') }}" 
            class="flex items-center justify-center w-full px-4 py-2 mt-3 bg-[#24292F] text-white border border-[#24292F] rounded hover:bg-[#24292F]/90 font-medium transition-all duration-200 transform hover:-translate-y-0.5 shadow-sm">
                <svg class="h-5 w-5 mr-2 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.42-1.305.763-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/>
                </svg>
                <span>Continue with GitHub</span>
        </a>
    </div>
</div>
@endsection
