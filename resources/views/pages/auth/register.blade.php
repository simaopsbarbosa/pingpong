@extends('layouts.app')

@section('main-padding', 'p-0')
@section('container-class', 'w-full')

@section('content')
    <div class="flex items-center justify-center min-h-[calc(100vh-64px)] bg-gradient-to-br from-blue-600/20 via-background to-purple-600/20">
        <div class="w-full max-w-md p-4">
            <x-card class="backdrop-blur-sm bg-surface/90 border border-surface-highlight shadow-xl">
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-bold text-text-primary tracking-tight">Join PingPong</h2>
                    <p class="mt-2 text-sm text-text-secondary">
                        Create your account to start asking and answering
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="displayName" class="block mb-2 text-sm font-medium text-text-primary">Display Name</label>
                        <x-input id="displayName" type="text" name="displayName" value="{{ old('displayName') }}"
                            autocomplete="name" class="bg-surface-highlight/50" />
                        @error('displayName')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="username" class="block mb-2 text-sm font-medium text-text-primary">Username</label>
                        <x-input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus
                            autocomplete="username" class="bg-surface-highlight/50" />
                        @error('username')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block mb-2 text-sm font-medium text-text-primary">E-Mail Address</label>
                        <x-input id="email" type="email" name="email" value="{{ old('email') }}" required
                            autocomplete="email" inputmode="email" class="bg-surface-highlight/50" />
                        @error('email')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block mb-2 text-sm font-medium text-text-primary">Password</label>
                            <x-input id="password" type="password" name="password" required autocomplete="new-password" class="bg-surface-highlight/50" />
                            @error('password')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="password-confirm" class="block mb-2 text-sm font-medium text-text-primary">Confirm</label>
                            <x-input id="password-confirm" type="password" name="password_confirmation" required
                                autocomplete="new-password" class="bg-surface-highlight/50" />
                        </div>
                    </div>

                    <x-button type="submit" class="w-full py-2.5 text-base font-semibold shadow-lg shadow-accent/20 hover:shadow-accent/40 transition-all duration-300 mt-2">
                        Get Started
                    </x-button>

                    <div class="text-center text-sm text-text-secondary mt-6">
                        Already have an account?
                        <a class="font-medium text-accent hover:text-accent-hover hover:underline ml-1" href="{{ route('login') }}">
                            Sign in
                        </a>
                    </div>
                </form>
            </x-card>

            <div class="relative my-8">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-surface-highlight"></div>
                </div>
                <div class="relative flex justify-center text-sm uppercase">
                    <span class="px-4 bg-transparent text-text-tertiary font-medium tracking-wider backdrop-blur-sm">Or continue with</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <x-button href="{{ route('google-auth') }}" variant="secondary"
                    class="w-full !bg-white hover:!bg-gray-50 !text-gray-900 !border-transparent flex items-center justify-center gap-2 shadow-md hover:shadow-lg transition-all duration-300">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="h-5 w-5" alt="Google">
                    <span class="font-medium">Google</span>
                </x-button>

                <x-button href="{{ route('github-auth') }}" variant="secondary"
                    class="w-full !bg-[#24292F] hover:!bg-[#24292F]/90 !text-white !border-transparent flex items-center justify-center gap-2 shadow-md hover:shadow-lg transition-all duration-300">
                    <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                        <path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.42-1.305.763-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12" />
                    </svg>
                    <span class="font-medium">GitHub</span>
                </x-button>
            </div>
        </div>
    </div>
@endsection