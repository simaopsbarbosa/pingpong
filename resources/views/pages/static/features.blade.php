@extends('layouts.app')

@section('title', 'Platform Features')

@section('content')
<div class="max-w-6xl mx-auto space-y-12">
    <div class="text-center space-y-4">
        <h1 class="text-4xl font-bold text-text-primary tracking-tight">Platform Features</h1>
        <p class="text-xl text-text-secondary max-w-2xl mx-auto">
            Built for developers, by developers. Explore the tools that make knowledge sharing efficient.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-surface border border-surface-highlight rounded-lg p-8 hover:border-accent/50 transition-colors group">
            <div class="h-12 w-12 bg-blue-900/20 rounded-lg flex items-center justify-center mb-6 text-blue-400 group-hover:text-blue-300 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-text-primary mb-3">Dual-Mode Search</h3>
            <p class="text-text-secondary leading-relaxed">
                Stop wrestling with search algorithms. We offer two distinct modes:
                <ul class="list-disc list-inside mt-2 space-y-1 text-sm">
                    <li><strong class="text-text-primary">Smart Search:</strong> Uses Full-Text indexing to find natural language matches and relevant discussions.</li>
                    <li><strong class="text-text-primary">Exact Match:</strong> Uses literal matching to find an exact string using "**text**".</li>
                </ul>
            </p>
        </div>

        <div class="bg-surface border border-surface-highlight rounded-lg p-8 hover:border-purple-500/50 transition-colors group">
            <div class="h-12 w-12 bg-purple-900/20 rounded-lg flex items-center justify-center mb-6 text-purple-400 group-hover:text-purple-300 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-text-primary mb-3">Personalized Feed</h3>
            <p class="text-text-secondary leading-relaxed">
                Your knowledge stream, tailored to you. Follow specific <strong class="text-text-primary">Tags</strong> or watch individual <strong class="text-text-primary">Questions</strong> to curate a custom feed populated only with the technologies you care about.
            </p>
        </div>

        <div class="bg-surface border border-surface-highlight rounded-lg p-8 hover:border-green-500/50 transition-colors group">
            <div class="h-12 w-12 bg-green-900/20 rounded-lg flex items-center justify-center mb-6 text-green-400 group-hover:text-green-300 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-text-primary mb-3">Meritocratic Reputation</h3>
            <p class="text-text-secondary leading-relaxed">
                Quality rises to the top. Earn reputation points when others vote on your questions and answers. Unlock badges and showcase your expertise on your <strong class="text-text-primary">Public Profile</strong>.
            </p>
        </div>

        <div class="bg-surface border border-surface-highlight rounded-lg p-8 hover:border-yellow-500/50 transition-colors group">
            <div class="h-12 w-12 bg-yellow-900/20 rounded-lg flex items-center justify-center mb-6 text-yellow-400 group-hover:text-yellow-300 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-text-primary mb-3">Seamless Access</h3>
            <p class="text-text-secondary leading-relaxed">
                Get started instantly. Register or Login via email, or use our OAuth integration to sign in with your existing Google accounts securely.
            </p>
        </div>
    </div>
</div>
@endsection