@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('login') }}">
    @csrf

    <label for="username">Username</label>
    <input
        id="username"
        name="username"
        type="text"
        value="{{ old('username') }}"
        required
        autofocus
        autocomplete="username"
    >
    @error('username')
        <span id="username-error" class="error" role="alert">
            {{ $message }}
        </span>
    @enderror

    <label for="password" >Password</label>
    <input
        id="password"
        name="password"
        type="password"
        required
        autocomplete="current-password"
    >
    @error('password')
        <span id="password-error" class="error" role="alert">
            {{ $message }}
        </span>
    @enderror

    <label>
        <input type="checkbox" name="rememberMe" value="1" @checked(old('rememberMe'))>
        Remember me
    </label>

    <button type="submit">Login</button>
    <a class="button button-outline" href="{{ route('register') }}">Register</a>

    @if (session('status'))
        <p class="success" role="status">{{ session('status') }}</p>
    @endif
</form>
@endsection