@extends('layouts.app')

@section('title', 'Moderation Queue')

@section('content')
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
        <h2 class="text-2xl font-bold text-text-primary">Moderation Queue</h2>

        <form method="GET" action="{{ route('moderator.reports.index') }}"
            class="flex items-center gap-3 bg-surface p-1.5 rounded-lg border border-surface-highlight">
            @if(request('status', 'All') !== 'All' || request('type', 'All') !== 'All')
                <a href="{{ route('moderator.reports.index') }}"
                    class="text-xs font-bold text-red-400 uppercase tracking-wider pl-2 hover:text-red-300 transition-colors whitespace-nowrap">
                    Clear Filters
                </a>
            @else
                <span class="text-xs font-bold text-text-tertiary uppercase tracking-wider pl-2">Filter</span>
            @endif

            <div class="relative">
                <select name="status" onchange="this.form.submit()"
                    class="appearance-none bg-background border border-surface-highlight text-text-primary py-1.5 pl-3 pr-8 rounded text-sm focus:outline-none focus:ring-1 focus:ring-accent focus:border-accent cursor-pointer hover:bg-surface-highlight/50 transition-colors font-medium">
                    <option value="All" {{ request('status') == 'All' ? 'selected' : '' }}>All Statuses</option>
                    <option value="Open" {{ request('status') == 'Open' ? 'selected' : '' }}>Open</option>
                    <option value="In Review" {{ request('status') == 'In Review' ? 'selected' : '' }}>In Review</option>
                    <option value="Closed" {{ request('status') == 'Closed' ? 'selected' : '' }}>Closed</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-text-tertiary">
                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                    </svg>
                </div>
            </div>

            <div class="relative">
                <select name="type" onchange="this.form.submit()"
                    class="appearance-none bg-background border border-surface-highlight text-text-primary py-1.5 pl-3 pr-8 rounded text-sm focus:outline-none focus:ring-1 focus:ring-accent focus:border-accent cursor-pointer hover:bg-surface-highlight/50 transition-colors font-medium">
                    <option value="All" {{ request('type') == 'All' ? 'selected' : '' }}>All Types</option>
                    <option value="Question" {{ request('type') == 'Question' ? 'selected' : '' }}>Question</option>
                    <option value="Answer" {{ request('type') == 'Answer' ? 'selected' : '' }}>Answer</option>
                    <option value="Comment" {{ request('type') == 'Comment' ? 'selected' : '' }}>Comment</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-text-tertiary">
                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                    </svg>
                </div>
            </div>
        </form>
    </div>

    <div class="space-y-4">
        @forelse($cases as $case)
            <div class="bg-surface border border-surface-highlight rounded-lg hover:border-accent/30 transition-colors p-4">
                <div class="flex flex-col md:flex-row gap-4">
                    <!-- Main Content Section -->
                    <div class="grow space-y-3">
                        <!-- Header: ID, Status, Date -->
                        <div class="flex items-center gap-3 text-sm">
                            <span class="font-bold text-text-secondary">Case #{{ $case->id }}</span>
                            <span
                                class="{{ $case->status === 'Open' ? 'text-yellow-500 border border-yellow-500' : ($case->status === 'Closed' ? 'text-text-secondary border border-surface-highlight' : 'text-blue-500 border border-blue-500') }} py-0.5 px-2 rounded-full text-xs font-medium">
                                {{ $case->status }}
                            </span>
                            <span class="text-text-tertiary">&bull;</span>
                            <span class="text-text-tertiary">{{ $case->created_at->format('M d, Y H:i') }}</span>
                            <span class="text-text-tertiary">&bull;</span>
                            <span class="text-text-tertiary">{{ $case->report_count }} Report(s)</span>
                        </div>

                        <!-- Content Preview -->
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                @if($case->type === 'question')
                                    <span
                                        class="text-blue-500 border border-blue-500 py-0.5 px-2 rounded text-xs font-semibold">Question</span>
                                    <a href="{{ route('questions.show', $case->content_id) }}"
                                        class="font-medium text-text-primary hover:text-accent hover:underline truncate">
                                        {{ $case->content->title ?? 'No Title' }}
                                    </a>
                                @elseif($case->type === 'answer')
                                    <span
                                        class="text-blue-500 border border-blue-500 py-0.5 px-2 rounded text-xs font-semibold">Answer</span>
                                    <span class="text-text-tertiary text-sm">on question <a
                                            href="{{ route('questions.show', $case->content->question_id) }}"
                                            class="hover:underline hover:text-accent">{{ $case->content->question->title ?? '...' }}</a></span>
                                @elseif($case->type === 'comment')
                                    <span
                                        class="text-blue-500 border border-blue-500 py-0.5 px-2 rounded text-xs font-semibold">Comment</span>
                                    @if($case->content->question_id)
                                         <span class="text-text-tertiary text-sm">on question <a href="{{ route('questions.show', $case->content->question_id) }}" class="hover:underline hover:text-accent">{{ $case->content->question->title ?? '...' }}</a></span>
                                    @elseif($case->content->answer_id)
                                         <span class="text-text-tertiary text-sm">on answer in <a href="{{ route('questions.show', $case->content->answer->question_id) }}" class="hover:underline hover:text-accent">{{ $case->content->answer->question->title ?? '...' }}</a></span>
                                    @endif
                                @else
                                    <span class="bg-surface-highlight text-text-tertiary py-0.5 px-2 rounded text-xs font-semibold">Unknown</span>
                                @endif
                            </div>

                            @if($case->type === 'answer')
                                <div class="text-sm text-text-secondary italic border-l-2 border-surface-highlight pl-3 mt-1">
                                    "{{ \Illuminate\Support\Str::limit($case->content->body ?? '', 150) }}"
                                </div>
                                <a href="{{ route('questions.show', $case->content->question_id) }}#answer-{{ $case->content_id }}"
                                    class="text-xs text-accent hover:underline mt-1 inline-block" target="_blank">View Answer
                                    &rarr;</a>
                            @elseif($case->type === 'question')
                                <a href="{{ route('questions.show', $case->content_id) }}"
                                    class="text-xs text-accent hover:underline mt-1 inline-block" target="_blank">View Question
                                    &rarr;</a>
                            @elseif($case->type === 'comment')
                                <div class="text-sm text-text-secondary italic border-l-2 border-surface-highlight pl-3 mt-1">
                                    "{{ \Illuminate\Support\Str::limit($case->content->body ?? '', 150) }}"
                                </div>
                                @if($case->content->question_id)
                                    <a href="{{ route('questions.show', $case->content->question_id) }}#comment-{{ $case->content_id }}" class="text-xs text-accent hover:underline mt-1 inline-block" target="_blank">View Comment &rarr;</a>
                                @elseif($case->content->answer_id)
                                     <a href="{{ route('questions.show', $case->content->answer->question_id) }}#comment-{{ $case->content_id }}" class="text-xs text-accent hover:underline mt-1 inline-block" target="_blank">View Comment &rarr;</a>
                                @endif
                            @endif
                        </div>

                        <!-- Reasons -->
                        <div class="bg-background border border-surface-highlight p-3 rounded text-sm text-text-secondary">
                            <span class="font-semibold text-text-primary mr-1">Reasons:</span>
                            <ul class="list-disc list-inside ml-1 mt-1">
                                @foreach($case->reasons as $reason)
                                    <li>{{ $reason }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <!-- Sidebar: Users & Actions -->
                    <div
                        class="md:w-64 shrink-0 flex flex-col justify-between border-t md:border-t-0 md:border-l border-surface-highlight pt-4 md:pt-0 md:pl-4 gap-4">
                        <div class="space-y-3">
                            <div class="flex justify-between md:block">
                                <span class="text-xs text-text-tertiary block uppercase tracking-wider">Reported User</span>
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-red-400">
                                        @if($case->reported_user)
                                            {{ $case->reported_user->username }}
                                        @else
                                            [deleted]
                                        @endif
                                    </span>
                                    @if($case->reported_user)
                                        <span class="bg-surface-highlight text-text-secondary text-xs px-1.5 py-0.5 rounded"
                                            title="Reputation Score">{{ $case->reported_user->reputation }} Rep</span>
                                    @endif
                                </div>
                            </div>

                            <!-- User History -->
                            <div class="border border-red-500/50 p-2 rounded text-xs text-red-500">
                                <span class="font-semibold block mb-1">History:</span>
                                <div class="flex justify-between">
                                    <span>Total Reports:</span>
                                    <span class="font-bold">{{ $case->user_history['total_reports'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Penalized:</span>
                                    <span class="font-bold">{{ $case->user_history['penalized'] }}</span>
                                </div>
                            </div>

                            <!-- Warn Action -->
                            @if($case->reported_user)
                                <details class="group">
                                    <summary class="cursor-pointer text-xs text-yellow-500 font-bold hover:text-yellow-400 transition-colors mb-2 select-none">
                                        Warn User &darr;
                                    </summary>
                                    <form action="{{ route('moderator.users.warn', $case->reported_user->id) }}" method="POST" class="space-y-2 bg-surface-highlight/10 p-2 rounded border border-surface-highlight">
                                        @csrf
                                        @method('PUT')
                                        <textarea name="reason" rows="2" placeholder="Reason for warning..." required
                                            class="w-full bg-background border border-surface-highlight rounded px-2 py-1 text-xs text-text-primary focus:outline-none focus:border-accent resize-none"></textarea>
                                        <button type="submit" class="w-full bg-yellow-600 hover:bg-yellow-700 text-white text-xs font-bold py-1.5 rounded transition-colors">
                                            Send Warning
                                        </button>
                                    </form>
                                </details>
                            @endif
                        </div>

                        <div>
                            <form
                                action="{{ route('moderator.cases.update', ['type' => $case->type, 'id' => $case->content_id]) }}"
                                method="POST" class="case-status-form">
                                @csrf
                                @method('PUT')
                                <label for="status-{{ $case->id }}" class="text-xs text-text-tertiary block mb-1">Update Case
                                    Status</label>
                                <div class="flex gap-2">
                                    <select id="status-{{ $case->id }}" name="db_status"
                                        data-original-value="{{ $case->first_report->status }}"
                                        class="block w-full bg-background border border-surface-highlight hover:border-accent/50 px-3 py-1.5 rounded shadow-sm focus:outline-none focus:ring-1 focus:ring-accent focus:border-accent text-sm text-text-primary">
                                        <optgroup label="Workflow">
                                            <option value="Pending" {{ $case->first_report->status == 'Pending' ? 'selected' : '' }}>Open (Pending)
                                            </option>
                                            <option value="In Review" {{ $case->first_report->status == 'In Review' ? 'selected' : '' }}>In Review
                                            </option>
                                        </optgroup>
                                        <optgroup label="Close Case">
                                            <option value="Resolved" {{ $case->first_report->status == 'Resolved' ? 'selected' : '' }}>Resolve (Action Taken)</option>
                                            <option value="Rejected" {{ $case->first_report->status == 'Rejected' ? 'selected' : '' }}>Dismiss (Rejected)</option>
                                        </optgroup>
                                    </select>
                                    <button type="submit" disabled
                                        class="bg-accent text-white px-3 py-1.5 rounded text-sm font-medium hover:bg-accent-hover transition-colors shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                                        Apply
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-10 text-text-tertiary bg-surface rounded-lg border border-dashed border-surface-highlight">
                <svg class="w-12 h-12 mx-auto text-surface-highlight mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p>No active moderation cases found.</p>
            </div>
        @endforelse
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const forms = document.querySelectorAll('.case-status-form');
            forms.forEach(form => {
                const select = form.querySelector('select[name="db_status"]');
                const button = form.querySelector('button[type="submit"]');
                const originalValue = select.getAttribute('data-original-value');

                if (select.value === originalValue) {
                    button.disabled = true;
                    button.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    button.disabled = false;
                    button.classList.remove('opacity-50', 'cursor-not-allowed');
                }

                select.addEventListener('change', function () {
                    if (this.value !== originalValue) {
                        button.disabled = false;
                        button.classList.remove('opacity-50', 'cursor-not-allowed');
                    } else {
                        button.disabled = true;
                        button.classList.add('opacity-50', 'cursor-not-allowed');
                    }
                });
            });
        });
    </script>
@endpush