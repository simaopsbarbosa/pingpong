@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-[50vh]">
    <div class="w-full max-w-md">
        <x-card>
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-text-primary">Reset Password</h2>
                <p class="mt-2 text-sm text-text-secondary">
                    {{ __('Enter your new password below.') }}
                </p>
            </div>

            <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="block mb-2 text-sm font-medium text-text-primary">Email</label>
                    <x-input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email', $email) }}"
                        required
                        autofocus
                        autocomplete="email"
                    />
                    @error('email')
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
                        autocomplete="new-password"
                    />
                    @error('password')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="password_confirmation" class="block mb-2 text-sm font-medium text-text-primary">Confirm Password</label>
                    <x-input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                    />
                    @error('password_confirmation')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end">
                    <x-button type="submit" class="w-full">
                        {{ __('Reset Password') }}
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
</div>
@endsection