@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-10">
    <div class="text-center space-y-4 border-b border-surface-highlight pb-8">
        <h1 class="text-4xl font-bold text-text-primary tracking-tight">
            @yield('info-title')
        </h1>
        <p class="text-xl text-text-secondary max-w-2xl mx-auto">
            @yield('info-subtitle')
        </p>
    </div>

    <div class="space-y-8">
        @yield('info-content')
    </div>
</div>
@endsection