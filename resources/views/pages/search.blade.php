@extends('layouts.app')

@section('title', 'Search Results - PingPong Q&A')

@section('content')
    <div class="space-y-6">
        <!-- Search Results Info -->
        @if($query)
            <div class="flex items-center gap-3 text-lg">
                <p class="text-text-secondary">
                    Found <strong class="text-text-primary">{{ $totalResults }}</strong> 
                    {{ $totalResults === 1 ? 'result' : 'results' }} for 
                    <strong class="text-text-primary">"{{ $query }}"</strong>
                </p>
                @if(isset($isExact) && $isExact)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 border border-purple-200">
                        Exact Match
                    </span>
                @endif
            </div>
        @endif

        <!-- Results -->
        @if($results->isEmpty())
            @if($query)
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-text-primary">No results found</h3>
                    <p class="mt-2 text-text-secondary">Try different keywords or check your spelling</p>
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-text-primary">Search for questions and answers</h3>
                    <p class="mt-2 text-text-secondary">Enter at least 2 characters to start searching</p>
                </div>
            @endif
        @else
            <div class="space-y-4">
                @foreach($results as $result)
                    @if($result->result_type === 'question')
                        <!-- Question Result -->
                        <x-card class="hover:border-accent/50 transition-colors group">
                            <div class="flex gap-4">
                                <div class="flex flex-col items-center gap-1 text-sm text-text-tertiary min-w-20 border-r border-surface-highlight pr-4">
                                    <div class="text-center">
                                        <div class="font-semibold text-text-primary">{{ $result->answers_count ?? 0 }}</div>
                                        <div class="text-xs uppercase tracking-wider">{{ ($result->answers_count ?? 0) === 1 ? 'answer' : 'answers' }}</div>
                                    </div>
                                    @if(isset($result->relevance) && $result->relevance > 0)
                                        <div class="text-xs text-accent font-medium mt-1">
                                            {{ number_format($result->relevance, 2) }} match
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium bg-blue-900/20 text-blue-400 border border-blue-900/50 uppercase tracking-wide">
                                            Question
                                        </span>
                                    </div>
                                    
                                    <h3 class="text-lg font-semibold text-text-primary mb-2 truncate">
                                        <a href="{{ route('questions.show', $result->id) }}" class="group-hover:text-accent transition-colors">
                                            {{ $result->title }}
                                        </a>
                                    </h3>
                                    
                                    @if(isset($result->highlight))
                                        <div class="text-text-secondary mb-3 line-clamp-3 text-sm">
                                            {!! $result->highlight !!}
                                        </div>
                                    @else
                                        <div class="text-text-secondary mb-3 line-clamp-3 text-sm">
                                            {{ Str::limit($result->body, 200) }}
                                        </div>
                                    @endif
                                    
                                    <div class="flex items-center text-xs text-text-tertiary uppercase tracking-wide">
                                        <span>Asked by 
                                            <span class="font-medium text-text-primary">
                                                @if($result->author)
                                                    {{ $result->author->display_name ?? $result->author->username }}
                                                @else
                                                    <span class="text-text-tertiary">[deleted]</span>
                                                @endif
                                            </span>
                                        </span>
                                        <span class="mx-2">•</span>
                                        <time>{{ $result->created_at->diffForHumans() }}</time>
                                    </div>
                                </div>
                            </div>
                        </x-card>
                    @else
                        <!-- Answer Result -->
                        <x-card class="hover:border-blue-500/50 transition-colors group">
                            <div class="flex gap-4">
                                <div class="flex flex-col items-center gap-1 text-sm text-text-tertiary min-w-20 border-r border-surface-highlight pr-4">
                                    @if(isset($result->relevance) && $result->relevance > 0)
                                        <div class="text-xs text-blue-400 font-medium">
                                            {{ number_format($result->relevance, 2) }} match
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium bg-blue-900/20 text-blue-400 border border-blue-900/50 uppercase tracking-wide">
                                            Answer
                                        </span>
                                    </div>
                                    
                                    <h3 class="text-lg font-semibold text-text-primary mb-2 truncate">
                                        <a href="{{ route('questions.show', $result->question_id) }}#answer-{{ $result->id }}" class="group-hover:text-blue-400 transition-colors">
                                            {{ $result->question->title ?? 'Unknown Question' }}
                                        </a>
                                    </h3>
                                    
                                    @if(isset($result->highlight))
                                        <div class="text-text-secondary mb-3 line-clamp-3 text-sm">
                                            {!! $result->highlight !!}
                                        </div>
                                    @else
                                        <div class="text-text-secondary mb-3 line-clamp-3 text-sm">
                                            {{ Str::limit($result->body, 200) }}
                                        </div>
                                    @endif
                                    
                                    <div class="flex items-center text-xs text-text-tertiary uppercase tracking-wide">
                                        <span>Answered by 
                                            <span class="font-medium text-text-primary">
                                                @if($result->author)
                                                    {{ $result->author->display_name ?? $result->author->username }}
                                                @else
                                                    <span class="text-text-tertiary">[deleted]</span>
                                                @endif
                                            </span>
                                        </span>
                                        <span class="mx-2">•</span>
                                        <time>{{ $result->created_at->diffForHumans() }}</time>
                                    </div>
                                </div>
                            </div>
                        </x-card>
                    @endif
                @endforeach
            </div>
        @endif
    </div>

    @push('styles')
        <style>
            /* Highlight matching text */
            mark {
                background-color: rgba(59, 130, 246, 0.2);
                color: #60a5fa;
                padding: 0 2px;
                border-radius: 2px;
                font-weight: 600;
            }
            
            /* Line clamp utility */
            .line-clamp-3 {
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
        </style>
    @endpush
@endsection