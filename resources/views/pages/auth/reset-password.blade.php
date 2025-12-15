@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-sm p-4">
    <h2 class="text-2xl font-bold mb-6 text-center">Reset Password</h2>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="block mb-1 font-medium text-gray-500">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $email) }}"
                required
                autofocus
                autocomplete="email"
                class="w-full border-gray-300 p-2 border rounded"
            >
            @error('email')
                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="password" class="block mb-1 font-medium text-gray-500">Password</label>
            <input
                id="password"
                name="password"
                type="password"
                required
                autocomplete="new-password"
                class="w-full border-gray-300 p-2 border rounded"
            >
            @error('password')
                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
            @enderror
        </div>
        
        <div>
            <label for="password_confirmation" class="block mb-1 font-medium text-gray-500">Confirm Password</label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                required
                autocomplete="new-password"
                class="w-full border-gray-300 p-2 border rounded"
            >
            @error('password_confirmation')
                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex items-center justify-end mt-4">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 hover:bg-blue-500 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                {{ __('Reset Password') }}
            </button>
        </div>
    </form>
</div>
@endsection
