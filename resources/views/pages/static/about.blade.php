@extends('layouts.app')

@section('title', 'About Us')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <div class="text-center">
        <h1 class="text-4xl font-bold text-text-primary mb-4">About PingPong Q&A</h1>
        <p class="text-xl text-text-secondary">The collaborative platform for developers to share knowledge.</p>
    </div>

    <div class="bg-surface border border-surface-highlight rounded-lg p-8 shadow-sm">
        <div class="prose prose-invert max-w-none text-text-secondary leading-relaxed">
            <p class="mb-4">
                PingPong Q&A was founded with a simple mission: to create a focused, high-quality space where developers can ask technical questions and receive accurate answers without the noise.
            </p>
            <p>
                Whether you are debugging a complex SQL query or configuring a Docker container, our community is here to help you bounce ideas back and forth until you find the solution.
            </p>
        </div>
    </div>
    
</div>
@endsection