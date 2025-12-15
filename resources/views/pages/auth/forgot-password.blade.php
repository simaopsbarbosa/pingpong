@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-[50vh]">
    <div class="w-full max-w-md">
        <x-card>
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-text-primary">Forgot Password</h2>
                <p class="mt-2 text-sm text-text-secondary">
                    {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link.') }}
                </p>
            </div>

            @if (session('status'))
                <x-alert type="success" :message="session('status')" />
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block mb-2 text-sm font-medium text-text-primary">Email</label>
                    <x-input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="john@example.com"
                    />
                    @error('email')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end">
                    <x-button type="submit" class="w-full">
                        {{ __('Email Password Reset Link') }}
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
</div>
@endsection