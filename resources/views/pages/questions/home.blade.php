@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="flex flex-col lg:flex-row gap-8">
        {{-- Main Content Column --}}
        <div class="flex-1 space-y-8 min-w-0">
            {{-- Welcome / Hero --}}
            <div class="border-b border-surface-highlight pb-6">
                @php
                    $hour = date('H');
                    $greeting = $hour < 12 ? 'Good Morning' : ($hour < 18 ? 'Good Afternoon' : 'Good Evening');
                @endphp
                <h1 class="text-3xl font-bold text-text-primary tracking-tight mb-2">
                    {{ $greeting }}@auth, {{ explode(' ', Auth::user()->display_name)[0] }}@endauth
                </h1>
                <p class="text-text-secondary">Discover the most interesting questions and join the discussion.</p>
            </div>

            {{-- Stacked Content Sections --}}
            <div class="space-y-10">
                {{-- Feed Section (Authenticated) --}}
                @auth
                @if(isset($feedQuestions) && $feedQuestions->isNotEmpty())
                <section>
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-text-primary tracking-tight flex items-center gap-3">
                            <svg class="w-6 h-6 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                            Your Feed
                        </h2>
                        <a href="{{ route('feed') }}"
                            class="inline-flex items-center px-4 py-2 text-sm text-accent hover:text-accent-hover uppercase tracking-wide font-medium">
                            View All
                            <svg class="ml-2 w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                    <div class="space-y-4">
                        @foreach($feedQuestions as $question)
                            @include('partials.question-card', ['question' => $question, 'showAnswerCount' => true])
                        @endforeach
                    </div>
                </section>
                @endif
                @endauth

                {{-- Top Questions Section --}}
                <section>
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-text-primary tracking-tight flex items-center gap-3">
                            <svg class="w-6 h-6 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                            Top Questions
                        </h2>
                        <a href="{{ route('top') }}"
                            class="inline-flex items-center px-4 py-2 text-sm text-accent hover:text-accent-hover uppercase tracking-wide font-medium">
                            View All
                            <svg class="ml-2 w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                    <div class="space-y-4">
                        @forelse($topQuestions as $question)
                            @include('partials.question-card', ['question' => $question, 'showAnswerCount' => true])
                        @empty
                            <div class="border border-dashed border-zinc-800 p-8 text-center">
                                <p class="text-text-secondary">No top questions yet.</p>
                            </div>
                        @endforelse
                    </div>
                </section>

                {{-- Recent Questions Section --}}
                <section>
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-text-primary tracking-tight flex items-center gap-3">
                            <svg class="w-6 h-6 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Recent Questions
                        </h2>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('questions.random') }}"
                                class="inline-flex items-center px-3 py-2 text-sm text-text-secondary hover:text-accent uppercase tracking-wide font-medium">
                                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                                </svg>
                                Random
                            </a>
                            <a href="{{ route('recent') }}"
                                class="inline-flex items-center px-4 py-2 text-sm text-accent hover:text-accent-hover uppercase tracking-wide font-medium">
                                View All
                                <svg class="ml-2 w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="space-y-4">
                        @forelse($recentQuestions as $question)
                            @include('partials.question-card', ['question' => $question, 'showAnswerCount' => true])
                        @empty
                            <div class="border border-dashed border-zinc-800 p-8 text-center">
                                <p class="text-text-secondary">No recent questions.</p>
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>

        {{-- Sidebar Column (Right) --}}
        <aside class="w-full lg:w-80 shrink-0 space-y-6 lg:sticky  lg:self-start">
            {{-- Popular Tags Section --}}
            <section>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-text-primary tracking-tight">Popular Tags</h2>
                    <a href="{{ route('tags.index') }}" class="text-xs text-accent hover:text-accent-hover uppercase tracking-wide font-medium">View All</a>
                </div>
                <div class="flex flex-wrap gap-2">
                    @forelse($popularTags as $tag)
                        <x-tag href="{{ route('search', ['q' => $tag->name]) }}">
                            {{ $tag->name }} ({{ $tag->questions_count }})
                        </x-tag>
                    @empty
                        <p class="text-text-secondary text-sm">No tags found.</p>
                    @endforelse
                </div>
            </section>

            {{-- Followed Tags Section (Authenticated) --}}
            @if(isset($followedTags) && $followedTags->isNotEmpty())
                <section>
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-bold text-text-primary tracking-tight">Your Followed Tags</h2>
                        <a href="{{ route('tags.index') }}" class="text-xs text-accent hover:text-accent-hover uppercase tracking-wide font-medium">Manage</a>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($followedTags as $tag)
                            <x-tag href="{{ route('search', ['q' => $tag->name]) }}">
                                {{ $tag->name }} ({{ $tag->questions_count }})
                            </x-tag>
                        @endforeach
                    </div>
                </section>
            @endif
        </aside>
    </div>

                        @endsection
