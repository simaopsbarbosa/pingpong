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
    </div>
</div>
@endsection
