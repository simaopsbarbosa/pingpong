@extends('layouts.app')

@section('title', 'Search Results - PingPong Q&A')

@section('content')
    <div class="space-y-6">
        <!-- Search Form -->
        <div class="mb-8">
            <form action="{{ route('search') }}" method="GET" class="w-full">
                <div class="flex gap-2">
                    <input type="text" 
                           name="q" 
                           value="{{ $query }}" 
                           placeholder="Search questions and answers..." 
                           class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           required
                           minlength="2"
                           autofocus>
                    <button type="submit" 
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                        Search
                    </button>
                    @if($query)
                        <a href="{{ route('search') }}" 
                           class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-medium hover:bg-gray-300 transition-colors">
                            Clear
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Search Results Info -->
        @if($query)
            <div class="text-gray-600">
                <p class="text-lg">
                    Found <strong class="text-gray-900">{{ $totalResults }}</strong> 
                    {{ $totalResults === 1 ? 'result' : 'results' }} for 
                    <strong class="text-gray-900">"{{ $query }}"</strong>
                </p>
            </div>
        @endif

        <!-- Results -->
        @if($results->isEmpty())
            @if($query)
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">No results found</h3>
                    <p class="mt-2 text-gray-500">Try different keywords or check your spelling</p>
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">Search for questions and answers</h3>
                    <p class="mt-2 text-gray-500">Enter at least 2 characters to start searching</p>
                </div>
            @endif
        @else
            <div class="space-y-4">
                @foreach($results as $result)
                    @if($result->result_type === 'question')
                        <!-- Question Result -->
                        <article class="border border-gray-200 rounded-lg p-6 hover:border-blue-300 hover:shadow-md transition-all">
                            <div class="flex gap-4">
                                <div class="flex flex-col items-center gap-1 text-sm text-gray-500 min-w-[80px]">
                                    <div class="text-center">
                                        <div class="font-semibold text-gray-700">{{ $result->answers_count ?? 0 }}</div>
                                        <div class="text-xs">{{ ($result->answers_count ?? 0) === 1 ? 'answer' : 'answers' }}</div>
                                    </div>
                                    @if(isset($result->relevance))
                                        <div class="text-xs text-blue-600 font-medium mt-1">
                                            {{ number_format($result->relevance, 2) }} match
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            Question
                                        </span>
                                    </div>
                                    
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                        <a href="{{ route('questions.show', $result->id) }}" class="hover:text-blue-600">
                                            {{ $result->title }}
                                        </a>
                                    </h3>
                                    
                                    @if(isset($result->highlight))
                                        <div class="text-gray-600 mb-3 line-clamp-3">
                                            {!! $result->highlight !!}
                                        </div>
                                    @else
                                        <div class="text-gray-600 mb-3 line-clamp-3">
                                            {{ Str::limit($result->body, 200) }}
                                        </div>
                                    @endif
                                    
                                    <div class="flex items-center text-sm text-gray-500">
                                        <span>Asked by 
                                            <span class="font-medium text-gray-700">
                                                {{ $result->author->display_name ?? $result->author->username ?? 'Unknown' }}
                                            </span>
                                        </span>
                                        <span class="mx-2">•</span>
                                        <time>{{ $result->created_at->diffForHumans() }}</time>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @else
                        <!-- Answer Result -->
                        <article class="border border-gray-200 rounded-lg p-6 hover:border-green-300 hover:shadow-md transition-all">
                            <div class="flex gap-4">
                                <div class="flex flex-col items-center gap-1 text-sm text-gray-500 min-w-[80px]">
                                    @if(isset($result->relevance))
                                        <div class="text-xs text-green-600 font-medium">
                                            {{ number_format($result->relevance, 2) }} match
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Answer
                                        </span>
                                    </div>
                                    
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                        <a href="{{ route('questions.show', $result->question_id) }}#answer-{{ $result->id }}" class="hover:text-green-600">
                                            {{ $result->question->title }}
                                        </a>
                                    </h3>
                                    
                                    @if(isset($result->highlight))
                                        <div class="text-gray-600 mb-3 line-clamp-3">
                                            {!! $result->highlight !!}
                                        </div>
                                    @else
                                        <div class="text-gray-600 mb-3 line-clamp-3">
                                            {{ Str::limit($result->body, 200) }}
                                        </div>
                                    @endif
                                    
                                    <div class="flex items-center text-sm text-gray-500">
                                        <span>Answered by 
                                            <span class="font-medium text-gray-700">
                                                {{ $result->author->display_name ?? $result->author->username ?? 'Unknown' }}
                                            </span>
                                        </span>
                                        <span class="mx-2">•</span>
                                        <time>{{ $result->created_at->diffForHumans() }}</time>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endif
                @endforeach
            </div>
        @endif
    </div>

    @push('styles')
        <style>
            /* Highlight matching text */
            mark {
                background-color: #fef08a;
                padding: 0.1em 0.2em;
                border-radius: 0.2em;
                font-weight: 500;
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
