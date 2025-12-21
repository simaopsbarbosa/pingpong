@extends('layouts.info')

@section('title', 'About Us')

@section('info-title', 'About PingPong Q&A')
@section('info-subtitle', 'The collaborative platform for developers to share knowledge.')

@section('info-content')
<div class="bg-surface border border-surface-highlight rounded-lg p-8 shadow-sm">
    <div class="prose prose-invert max-w-none text-text-secondary leading-relaxed">
        <p class="mb-4">
            PingPong Q&A was developed with a simple mission: to create a focused, high-quality space where developers can ask technical questions and receive accurate answers without the noise.
        </p>
        <p>
            Whether you are debugging a complex SQL query or configuring a Docker container, our community is here to help you bounce ideas back and forth until you find the solution.
        </p>
    </div>
</div>
@endsection