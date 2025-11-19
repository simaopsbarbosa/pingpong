@extends('layouts.app')

@section('content')
<div class="mx-auto">
    <h2 class="text-2xl font-bold mb-6 text-center">Register</h2>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="username" class="block mb-1 font-medium text-gray-700">Username</label>
            <input
                id="username"
                type="text"
                name="username"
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
            <label for="displayName" class="block mb-1 font-medium text-gray-700">Display Name</label>
            <input
                id="displayName"
                type="text"
                name="displayName"
                value="{{ old('displayName') }}"
                autocomplete="name"
                class="w-full border-gray-300 p-2 border"
            >
            @error('displayName')
              <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="email" class="block mb-1 font-medium text-gray-700">E-Mail Address</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="email"
                inputmode="email"
                class="w-full border-gray-300 p-2 border"
            >
            @error('email')
              <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="password" class="block mb-1 font-medium text-gray-700">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                class="w-full border-gray-300 p-2 border"
            >
            @error('password')
              <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="password-confirm" class="block mb-1 font-medium text-gray-700">Confirm Password</label>
            <input
                id="password-confirm"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                class="w-full border-gray-300 p-2 border"
            >
        </div>

        <div class="flex items-center justify-between mt-6">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Register
            </button>
            <a class="text-sm text-blue-600 hover:underline" href="{{ route('login') }}">
                Login
            </a>
        </div>
    </form>
</div>
@endsection