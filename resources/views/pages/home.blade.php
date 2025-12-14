@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="space-y-10">
        {{-- Welcome / Hero --}}
        <div class="border-b border-surface-highlight pb-6">
            <h1 class="text-3xl font-bold text-text-primary tracking-tight mb-2">Welcome to PingPong Q&amp;A</h1>
            <p class="text-text-secondary">Discover the most interesting questions and join the discussion.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Main Content Column (Left 2/3) --}}
            <div class="lg:col-span-2 space-y-10">

                {{-- Feed Section (Authenticated) --}}
                @if(isset($feedQuestions) && $feedQuestions->isNotEmpty())
                    <section>
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-xl font-bold text-text-primary tracking-tight">Your Feed</h2>
                            <a href="{{ route('feed') }}"
                                class="text-sm text-accent hover:text-accent-hover uppercase tracking-wide font-medium">View
                                All</a>
                        </div>
                        <div class="space-y-4">
                            @foreach($feedQuestions as $question)
                                @include('partials.question-card', ['question' => $question, 'showAnswerCount' => true])
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Top Questions Section --}}
                <section>
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-bold text-text-primary tracking-tight">Top Questions</h2>
                        <a href="{{ route('top') }}"
                            class="text-sm text-accent hover:text-accent-hover uppercase tracking-wide font-medium">View
                            All</a>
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
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-bold text-text-primary tracking-tight">Recent Questions</h2>
                        <a href="{{ route('recent') }}"
                            class="text-sm text-accent hover:text-accent-hover uppercase tracking-wide font-medium">View
                            All</a>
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

                                    {{-- Sidebar Column (Right 1/3) --}}

                                    <div class="space-y-8">

                                        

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

                        

                                        {{-- CTA (Logged out users) --}}

                                        @guest

                                         <div class="bg-surface-highlight/30 p-6 border border-surface-highlight rounded-lg">

                                            <h3 class="font-bold text-text-primary mb-2">Start Contributing</h3>

                                            <p class="text-sm text-text-secondary mb-4">

                                                Join the community to ask questions, answer others, and gain reputation.

                                            </p>

                                            <x-button href="{{ route('questions.create') }}" variant="primary" class="w-full justify-center">

                                                Ask a Question

                                            </x-button>

                                         </div>

                                        @endguest

                                    </div>

                                </div>

                            </div>

                        @endsection