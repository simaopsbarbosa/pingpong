@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-[50vh]">
    <div class="w-full max-w-md">
        <x-card>
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-text-primary">Login</h2>
                <p class="mt-2 text-sm text-text-secondary">
                    Welcome back! Please login to your account.
                </p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="username" class="block mb-2 text-sm font-medium text-text-primary">Username</label>
                    <x-input
                        id="username"
                        name="username"
                        type="text"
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
                    <label for="password" class="block mb-2 text-sm font-medium text-text-primary">Password</label>
                    <x-input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                    />
                    @error('password')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input type="checkbox" name="rememberMe" id="rememberMe" value="1" @checked(old('rememberMe')) class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <label for="rememberMe" class="ml-2 text-sm text-text-secondary">Remember me</label>
                    </div>

                    @if (Route::has('password.request'))
                        <a class="text-sm text-accent hover:underline" href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                </div>

                <div class="flex flex-col gap-4">
                    <x-button type="submit" class="w-full">
                        Login
                    </x-button>
                    
                    <div class="text-center text-sm text-text-secondary">
                        Don't have an account? 
                        <a class="text-accent hover:underline" href="{{ route('register') }}">
                            Register
                        </a>
                    </div>
                </div>

                @if (session('status'))
                    <x-alert type="success" :message="session('status')" />
                @endif
            </form>
        </x-card>
    </div>
</div>
@endsection
