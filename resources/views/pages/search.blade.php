@extends('layouts.app')

@section('title', 'Search Results - PingPong Q&A')

@section('content')
    <div class="space-y-6">
        <!-- Search Results Info -->
        @if($query)
            <div class="flex items-center justify-between gap-3">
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
            </div>

            <!-- Filter and Sort Controls -->
            <div class="flex items-center justify-between gap-4">
                <form method="GET" action="{{ route('search') }}" class="flex items-center gap-2" id="searchFilters">
                    <input type="hidden" name="q" value="{{ $query }}">
                    
                    <!-- Content Type Filter -->
                    <div class="relative">
                        <select 
                            name="type" 
                            id="type"
                            onchange="this.form.submit()"
                            class="appearance-none bg-background border border-surface-highlight text-text-primary py-1.5 pl-3 pr-8 rounded text-sm focus:outline-none focus:ring-1 focus:ring-accent focus:border-accent cursor-pointer hover:bg-surface-highlight/50 transition-colors"
                        >
                            <option value="all" {{ $contentType === 'all' ? 'selected' : '' }}>All</option>
                            <option value="questions" {{ $contentType === 'questions' ? 'selected' : '' }}>Questions</option>
                            <option value="answers" {{ $contentType === 'answers' ? 'selected' : '' }}>Answers</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-text-tertiary">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                            </svg>
                        </div>
                    </div>
                    
                    <!-- Sort By -->
                    <div class="relative">
                        <select 
                            name="order_by" 
                            id="order_by"
                            onchange="this.form.submit()"
                            class="appearance-none bg-background border border-surface-highlight text-text-primary py-1.5 pl-3 pr-8 rounded text-sm focus:outline-none focus:ring-1 focus:ring-accent focus:border-accent cursor-pointer hover:bg-surface-highlight/50 transition-colors"
                        >
                            <option value="relevance" {{ $orderBy === 'relevance' ? 'selected' : '' }}>Relevance</option>
                            <option value="date" {{ $orderBy === 'date' ? 'selected' : '' }}>Newest</option>
                            <option value="votes" {{ $orderBy === 'votes' ? 'selected' : '' }}>Most Votes</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-text-tertiary">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Filter by Tags Dropdown -->
                    <div class="relative">
                        <button 
                            type="button"
                            id="tagFilterBtn"
                            onclick="toggleTagDropdown()"
                            class="appearance-none bg-background border border-surface-highlight text-text-primary py-1.5 pl-3 pr-8 rounded text-sm focus:outline-none focus:ring-1 focus:ring-accent focus:border-accent cursor-pointer hover:bg-surface-highlight/50 transition-colors inline-flex items-center gap-1.5"
                        >
                            <span>{{ !empty($selectedTags) ? count($selectedTags) . ' Tag' . (count($selectedTags) > 1 ? 's' : '') : 'Filter Tags' }}</span>
                            <svg class="fill-current h-4 w-4 text-text-tertiary" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                            </svg>
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div id="tagDropdown" class="hidden absolute top-full mt-1 bg-background border border-surface-highlight rounded shadow-lg z-50 w-64 max-h-80 overflow-y-auto">
                            <div class="p-2">
                                <input 
                                    type="text" 
                                    id="tagSearch"
                                    placeholder="Search tags..."
                                    class="w-full px-3 py-1.5 text-sm bg-surface border border-surface-highlight text-text-primary rounded focus:outline-none focus:ring-1 focus:ring-accent focus:border-accent mb-2"
                                    onkeyup="filterTagOptions()"
                                >
                                <div id="tagOptions" class="space-y-1">
                                    @foreach($allTags as $tag)
                                        <label class="flex items-center gap-2 px-2 py-1.5 rounded hover:bg-surface-highlight cursor-pointer transition-colors tag-option">
                                            <input 
                                                type="checkbox" 
                                                name="tags[]" 
                                                value="{{ $tag->id }}"
                                                {{ in_array($tag->id, $selectedTags) ? 'checked' : '' }}
                                                onchange="updateTagFilter()"
                                                class="w-4 h-4 rounded border-surface-highlight text-accent focus:ring-accent focus:ring-offset-0"
                                            >
                                            <span class="text-sm text-text-primary tag-name">{{ $tag->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($orderBy !== 'relevance' || !empty($selectedTags) || $contentType !== 'all')
                        <a href="{{ route('search', ['q' => $query]) }}"
                            class="text-xs text-red-400 hover:text-red-300 transition-colors uppercase tracking-wider font-semibold">
                            Clear
                        </a>
                    @endif
                </form>

                <!-- Active Tag Filters Display -->
                @if(!empty($selectedTags))
                    <div class="flex items-center gap-1.5 flex-wrap">
                        @foreach($selectedTags as $tagId)
                            @php
                                $tag = $allTags->firstWhere('id', $tagId);
                            @endphp
                            @if($tag)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs bg-accent/20 text-accent border border-accent/30 rounded">
                                    {{ $tag->name }}
                                    <button 
                                        type="button" 
                                        onclick="removeTag({{ $tagId }})"
                                        class="hover:text-accent-hover transition-colors font-bold"
                                        aria-label="Remove {{ $tag->name }} filter"
                                    >×</button>
                                </span>
                            @endif
                        @endforeach
                    </div>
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
                                <div class="flex flex-col items-center gap-2 text-sm min-w-[3.5rem]">
                                    <div class="text-center">
                                        <div class="text-base font-bold text-text-primary">{{ $result->vote_score ?? 0 }}</div>
                                        <div class="text-[10px] text-text-tertiary uppercase tracking-wider">votes</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-base font-bold {{ ($result->answers_count ?? 0) > 0 ? 'text-accent' : 'text-text-secondary' }}">{{ $result->answers_count ?? 0 }}</div>
                                        <div class="text-[10px] text-text-tertiary uppercase tracking-wider">answers</div>
                                    </div>
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-base font-semibold text-text-primary mb-1.5">
                                        <a href="{{ route('questions.show', $result->id) }}" class="group-hover:text-accent transition-colors">
                                            {{ $result->title }}
                                        </a>
                                    </h3>
                                    
                                    @if(isset($result->highlight))
                                        <div class="text-text-secondary mb-2 line-clamp-2 text-sm">
                                            {!! $result->highlight !!}
                                        </div>
                                    @else
                                        <div class="text-text-secondary mb-2 line-clamp-2 text-sm">
                                            {{ Str::limit($result->body, 150) }}
                                        </div>
                                    @endif
                                    
                                    <div class="flex items-center gap-2 text-xs text-text-tertiary">
                                        @if(!empty($result->tags))
                                            @foreach($result->tags->take(2) as $tag)
                                                <span class="px-1.5 py-0.5 bg-surface-highlight text-text-secondary rounded text-[10px]">
                                                    {{ $tag->name }}
                                                </span>
                                            @endforeach
                                        @endif
                                        <span class="ml-auto">{{ $result->author->display_name ?? $result->author->username ?? 'Unknown' }}</span>
                                        <span>•</span>
                                        <time>{{ $result->created_at->diffForHumans() }}</time>
                                    </div>
                                </div>
                            </div>
                        </x-card>
                    @else
                        <!-- Answer Result -->
                        <x-card class="hover:border-accent/30 transition-colors group">
                            <div class="flex gap-4">
                                <div class="flex flex-col items-center justify-center text-sm min-w-[3.5rem]">
                                    <div class="text-base font-bold text-text-primary">{{ $result->vote_score ?? 0 }}</div>
                                    <div class="text-[10px] text-text-tertiary uppercase tracking-wider">votes</div>
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="px-1.5 py-0.5 text-[10px] font-semibold bg-blue-900/30 text-blue-400 rounded uppercase tracking-wide">
                                            Answer
                                        </span>
                                        <span class="text-text-tertiary text-xs">to</span>
                                        <h3 class="text-sm font-semibold text-text-primary">
                                            <a href="{{ route('questions.show', $result->question_id) }}#answer-{{ $result->id }}" class="group-hover:text-accent transition-colors">
                                                {{ $result->question->title ?? 'Unknown Question' }}
                                            </a>
                                        </h3>
                                    </div>
                                    
                                    @if(isset($result->highlight))
                                        <div class="text-text-secondary mb-2 line-clamp-2 text-sm">
                                            {!! $result->highlight !!}
                                        </div>
                                    @else
                                        <div class="text-text-secondary mb-2 line-clamp-2 text-sm">
                                            {{ Str::limit($result->body, 150) }}
                                        </div>
                                    @endif
                                    
                                    <div class="flex items-center gap-2 text-xs text-text-tertiary">
                                        <span class="ml-auto">{{ $result->author->display_name ?? $result->author->username ?? 'Unknown' }}</span>
                                        <span>•</span>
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
            
            /* Line clamp utilities */
            .line-clamp-2 {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            function toggleTagDropdown() {
                const dropdown = document.getElementById('tagDropdown');
                dropdown.classList.toggle('hidden');
            }

            function filterTagOptions() {
                const search = document.getElementById('tagSearch').value.toLowerCase();
                const options = document.querySelectorAll('.tag-option');
                
                options.forEach(option => {
                    const tagName = option.querySelector('.tag-name').textContent.toLowerCase();
                    option.style.display = tagName.includes(search) ? 'flex' : 'none';
                });
            }

            function updateTagFilter() {
                // Update button text
                const checkedCount = document.querySelectorAll('input[name="tags[]"]:checked').length;
                const btn = document.getElementById('tagFilterBtn').querySelector('span');
                btn.textContent = checkedCount > 0 ? `${checkedCount} Tag${checkedCount > 1 ? 's' : ''}` : 'Filter Tags';
            }

            function removeTag(tagId) {
                const checkbox = document.querySelector(`input[name="tags[]"][value="${tagId}"]`);
                if (checkbox) {
                    checkbox.checked = false;
                    document.getElementById('searchFilters').submit();
                }
            }

            // Close dropdown when clicking outside
            document.addEventListener('click', function(event) {
                const dropdown = document.getElementById('tagDropdown');
                const btn = document.getElementById('tagFilterBtn');
                
                if (dropdown && btn && !dropdown.contains(event.target) && !btn.contains(event.target)) {
                    dropdown.classList.add('hidden');
                }
            });

            // Submit form when Apply button is clicked in dropdown
            document.addEventListener('DOMContentLoaded', function() {
                const dropdown = document.getElementById('tagDropdown');
                if (dropdown) {
                    const applyBtn = document.createElement('button');
                    applyBtn.type = 'button';
                    applyBtn.className = 'w-full mt-2 px-3 py-1.5 bg-accent hover:bg-accent-hover text-white text-sm font-medium rounded transition-colors';
                    applyBtn.textContent = 'Apply';
                    applyBtn.onclick = function() {
                        document.getElementById('searchFilters').submit();
                    };
                    dropdown.querySelector('.p-2').appendChild(applyBtn);
                }
            });
        </script>
    @endpush
@endsection