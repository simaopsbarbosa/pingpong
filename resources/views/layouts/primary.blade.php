@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between border-b border-surface-highlight pb-4">
            <div>
                <h2 class="text-xl font-bold text-text-primary tracking-tight">@yield('main-title')</h2>
                <p class="text-text-secondary text-xs mt-1">@yield('main-subtitle')</p>
            </div>
            @yield('header-actions')
        </div>

        <div class="space-y-4">
            @yield('main-content')
        </div>
    </div>
@endsection