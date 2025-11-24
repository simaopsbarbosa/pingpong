@extends('layouts.app')

@section('title', 'Moderation Queue')

@section('content')
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
        <h2 class="text-2xl font-bold text-gray-800">Moderation Queue</h2>

        <form method="GET" action="{{ route('moderator.reports.index') }}"
            class="flex items-center gap-3 bg-white p-1.5 rounded-lg border shadow-sm">
            @if(request('status', 'All') !== 'All' || request('type', 'All') !== 'All')
                <a href="{{ route('moderator.reports.index') }}"
                    class="text-xs font-bold text-red-500 uppercase tracking-wider pl-2 hover:text-red-700 transition-colors whitespace-nowrap">
                    Clear Filters
                </a>
            @else
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider pl-2">Filter</span>
            @endif

            <div class="relative">
                <select name="status" onchange="this.form.submit()"
                    class="appearance-none bg-gray-50 border border-gray-200 text-gray-700 py-1.5 pl-3 pr-8 rounded text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 cursor-pointer hover:bg-gray-100 transition-colors font-medium">
                    <option value="All" {{ request('status') == 'All' ? 'selected' : '' }}>All Statuses</option>
                    <option value="Open" {{ request('status') == 'Open' ? 'selected' : '' }}>Open</option>
                    <option value="In Review" {{ request('status') == 'In Review' ? 'selected' : '' }}>In Review</option>
                    <option value="Closed" {{ request('status') == 'Closed' ? 'selected' : '' }}>Closed</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                    </svg>
                </div>
            </div>

            <div class="relative">
                <select name="type" onchange="this.form.submit()"
                    class="appearance-none bg-gray-50 border border-gray-200 text-gray-700 py-1.5 pl-3 pr-8 rounded text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 cursor-pointer hover:bg-gray-100 transition-colors font-medium">
                    <option value="All" {{ request('type') == 'All' ? 'selected' : '' }}>All Types</option>
                    <option value="Question" {{ request('type') == 'Question' ? 'selected' : '' }}>Question</option>
                    <option value="Answer" {{ request('type') == 'Answer' ? 'selected' : '' }}>Answer</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                    </svg>
                </div>
            </div>
        </form>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="space-y-4">
        @forelse($cases as $case)
            <div class="bg-white border rounded-lg shadow-sm hover:shadow-md transition-shadow p-4">
                <div class="flex flex-col md:flex-row gap-4">
                    <!-- Main Content Section -->
                    <div class="grow space-y-3">
                        <!-- Header: ID, Status, Date -->
                        <div class="flex items-center gap-3 text-sm">
                            <span class="font-bold text-gray-700">Case #{{ $case->id }}</span>
                            <span
                                class="{{ $case->status === 'Open' ? 'bg-yellow-100 text-yellow-800' : ($case->status === 'Closed' ? 'bg-gray-200 text-gray-800' : 'bg-blue-100 text-blue-800') }} py-0.5 px-2 rounded-full text-xs font-medium">
                                {{ $case->status }}
                            </span>
                            <span class="text-gray-400">&bull;</span>
                            <span class="text-gray-500">{{ $case->created_at->format('M d, Y H:i') }}</span>
                            <span class="text-gray-400">&bull;</span>
                            <span class="text-gray-500">{{ $case->report_count }} Report(s)</span>
                        </div>

                        <!-- Content Preview -->
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                @if($case->type === 'question')
                                    <span
                                        class="bg-blue-100 text-blue-600 py-0.5 px-2 rounded text-xs font-semibold">Question</span>
                                    <a href="{{ route('questions.show', $case->content_id) }}"
                                        class="font-medium text-gray-900 hover:text-blue-600 hover:underline truncate">
                                        {{ $case->content->title ?? 'No Title' }}
                                    </a>
                                @elseif($case->type === 'answer')
                                    <span
                                        class="bg-green-100 text-green-600 py-0.5 px-2 rounded text-xs font-semibold">Answer</span>
                                    <span class="text-gray-500 text-sm">on question <a
                                            href="{{ route('questions.show', $case->content->question_id) }}"
                                            class="hover:underline">{{ $case->content->question->title ?? '...' }}</a></span>
                                @else
                                    <span class="bg-gray-100 text-gray-600 py-0.5 px-2 rounded text-xs font-semibold">Unknown</span>
                                @endif
                            </div>

                            @if($case->type === 'answer')
                                <div class="text-sm text-gray-600 italic border-l-2 border-gray-200 pl-3 mt-1">
                                    "{{ \Illuminate\Support\Str::limit($case->content->body ?? '', 150) }}"
                                </div>
                                <a href="{{ route('questions.show', $case->content->question_id) }}#answer-{{ $case->content_id }}"
                                    class="text-xs text-blue-600 hover:underline mt-1 inline-block" target="_blank">View Answer
                                    &rarr;</a>
                            @elseif($case->type === 'question')
                                <a href="{{ route('questions.show', $case->content_id) }}"
                                    class="text-xs text-blue-600 hover:underline mt-1 inline-block" target="_blank">View Question
                                    &rarr;</a>
                            @endif
                        </div>

                        <!-- Reasons -->
                        <div class="bg-gray-50 p-3 rounded text-sm text-gray-700">
                            <span class="font-semibold text-gray-900 mr-1">Reasons:</span>
                            <ul class="list-disc list-inside ml-1 mt-1">
                                @foreach($case->reasons as $reason)
                                    <li>{{ $reason }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <!-- Sidebar: Users & Actions -->
                    <div
                        class="md:w-64 shrink-0 flex flex-col justify-between border-t md:border-t-0 md:border-l border-gray-100 pt-4 md:pt-0 md:pl-4 gap-4">
                        <div class="space-y-3">
                            <div class="flex justify-between md:block">
                                <span class="text-xs text-gray-500 block uppercase tracking-wider">Reported User</span>
                                <div class="flex items-center gap-2">
                                    <span
                                        class="font-medium text-red-600">{{ $case->reported_user->username ?? 'Unknown' }}</span>
                                    @if($case->reported_user)
                                        <span class="bg-gray-100 text-gray-600 text-xs px-1.5 py-0.5 rounded"
                                            title="Reputation Score">{{ $case->reported_user->reputation }} Rep</span>
                                    @endif
                                </div>
                            </div>

                            <!-- User History -->
                            <div class="bg-red-50 p-2 rounded text-xs text-red-800">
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
                        </div>

                        <div>
                            <form
                                action="{{ route('moderator.cases.update', ['type' => $case->type, 'id' => $case->content_id]) }}"
                                method="POST" class="case-status-form">
                                @csrf
                                @method('PUT')
                                <label for="status-{{ $case->id }}" class="text-xs text-gray-500 block mb-1">Update Case
                                    Status</label>
                                <div class="flex gap-2">
                                    <select id="status-{{ $case->id }}" name="db_status"
                                        data-original-value="{{ $case->first_report->status }}"
                                        class="block w-full bg-white border border-gray-300 hover:border-gray-400 px-3 py-1.5 rounded shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm">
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
                                        class="bg-blue-600 text-white px-3 py-1.5 rounded text-sm font-medium hover:bg-blue-700 transition-colors shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                                        Apply
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-10 text-gray-500 bg-white rounded-lg border border-dashed">
                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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