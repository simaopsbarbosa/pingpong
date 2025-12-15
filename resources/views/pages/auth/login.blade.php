@extends('layouts.app')

@section('content')
<div class="mx-auto">
    <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="username" class="block mb-1 font-medium text-gray-400">Username</label>
            <input
                id="username"
                name="username"
                type="text"
                value="{{ old('username') }}"
                required
                autofocus
                autocomplete="username"
                class="w-full border-gray-300 p-2 border"
            >
            @error('username')
                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="password" class="block mb-1 font-medium text-gray-400">Password</label>
            <input
                id="password"
                name="password"
                type="password"
                required
                autocomplete="current-password"
                class="w-full border-gray-300 p-2 border"
            >
            @error('password')
                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex items-center">
            <input type="checkbox" name="rememberMe" id="rememberMe" value="1" @checked(old('rememberMe')) class="border-gray-300">
            <label for="rememberMe" class="ml-2 text-sm text-gray-600">Remember me</label>
        </div>

        <div class="flex items-center justify-between mt-6">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 hover:bg-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Login
            </button>
            <a class="text-sm text-blue-600 hover:underline" href="{{ route('register') }}">
                Register
            </a>
        </div>

        @if (session('status'))
            <p class="text-green-600 text-sm mt-4">{{ session('status') }}</p>
        @endif
    </form>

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
</div>
@endsection