@extends('layouts.info')

@section('title', 'Contact Us')

@section('info-title', 'Contact Support')
@section('info-subtitle', 'Need help? You can reach out to any of our team members for support regarding account issues, appeals, bugs, or general feedback.')

@section('info-content')
<div class="max-w-xl mx-auto">
    <div class="bg-surface border border-surface-highlight rounded-lg p-8 shadow-sm text-center">
        
        <div class="mb-8">
            <div class="inline-flex items-center justify-center p-4 bg-accent/10 rounded-full mb-4 text-accent">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-text-primary">Email Support</h3>
            <p class="text-sm text-text-secondary mt-2">
                Our team is available to assist you. Send an email to any of the addresses below:
            </p>
        </div>

        <div class="space-y-3">
            <a href="mailto:up202303446@up.pt" class="block w-full p-3 rounded-md bg-surface-highlight/50 hover:bg-surface-highlight text-accent hover:text-white font-medium transition-colors border border-transparent hover:border-accent/30">
                up202303446@up.pt
            </a>
            <a href="mailto:up202306609@up.pt" class="block w-full p-3 rounded-md bg-surface-highlight/50 hover:bg-surface-highlight text-accent hover:text-white font-medium transition-colors border border-transparent hover:border-accent/30">
                up202306609@up.pt
            </a>
            <a href="mailto:up202304083@up.pt" class="block w-full p-3 rounded-md bg-surface-highlight/50 hover:bg-surface-highlight text-accent hover:text-white font-medium transition-colors border border-transparent hover:border-accent/30">
                up202304083@up.pt
            </a>
            <a href="mailto:up202307780@up.pt" class="block w-full p-3 rounded-md bg-surface-highlight/50 hover:bg-surface-highlight text-accent hover:text-white font-medium transition-colors border border-transparent hover:border-accent/30">
                up202307780@up.pt
            </a>
        </div>

    </div>
</div>
@endsection