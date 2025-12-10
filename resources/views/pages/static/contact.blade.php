@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<div class="max-w-4xl mx-auto space-y-10">
    <div class="text-center mb-10">
        <h1 class="text-3xl font-bold text-text-primary mb-2">Contact Support</h1>
        <p class="text-text-secondary">We're here to help. Choose the best channel for your inquiry.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-surface border border-surface-highlight rounded-lg p-6 hover:border-accent/50 transition-colors group">
            <div class="flex items-start gap-4">
                <div class="p-3 bg-blue-900/20 rounded-lg text-blue-400 group-hover:text-blue-300 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-text-primary mb-2">General Support</h3>
                    <p class="text-sm text-text-secondary mb-4 leading-relaxed">
                        For account issues, general questions about the platform, or feedback.
                    </p>
                    <a href="up202303446@up.pt" class="text-accent hover:text-accent-hover font-medium text-sm flex items-center gap-1">
                        up202303446@up.pt
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-surface border border-surface-highlight rounded-lg p-6 hover:border-yellow-500/50 transition-colors group">
            <div class="flex items-start gap-4">
                <div class="p-3 bg-yellow-900/20 rounded-lg text-yellow-400 group-hover:text-yellow-300 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-text-primary mb-2">Appeals</h3>
                    <p class="text-sm text-text-secondary mb-4 leading-relaxed">
                        If your account has been blocked or suspended, you may request a review here.
                    </p>
                    <a href="mailto:up202306609@up.pt" class="text-yellow-500 hover:text-yellow-400 font-medium text-sm flex items-center gap-1">
                        up202306609@up.pt
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-surface border border-surface-highlight rounded-lg p-6 hover:border-red-500/50 transition-colors group">
            <div class="flex items-start gap-4">
                <div class="p-3 bg-red-900/20 rounded-lg text-red-400 group-hover:text-red-300 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-text-primary mb-2">Report a Bug</h3>
                    <p class="text-sm text-text-secondary mb-4 leading-relaxed">
                        Found something broken? Let our engineering team know so we can fix it.
                    </p>
                    <a href="mailto:up202304083@up.pt" class="text-red-400 hover:text-red-300 font-medium text-sm flex items-center gap-1">
                        up202304083@up.pt
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-surface border border-surface-highlight rounded-lg p-6 hover:border-green-500/50 transition-colors group">
            <div class="flex items-start gap-4">
                <div class="p-3 bg-green-900/20 rounded-lg text-green-400 group-hover:text-green-300 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-text-primary mb-2">Security</h3>
                    <p class="text-sm text-text-secondary mb-4 leading-relaxed">
                        To report security vulnerabilities or privacy concerns, please use our secure channel.
                    </p>
                    <a href="mailto:up202307780@up.pt" class="text-green-500 hover:text-green-400 font-medium text-sm flex items-center gap-1">
                        up202307780@up.pt
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection