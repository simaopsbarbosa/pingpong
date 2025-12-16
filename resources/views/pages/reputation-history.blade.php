@extends('layouts.app')

@section('title', $user->display_name . "'s Reputation History")

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-text-primary">{{ $user->display_name }}'s Reputation History</h2>
                <p class="text-text-secondary mt-1">Current reputation: <span class="text-accent font-bold">{{ $user->reputation }}</span></p>
            </div>
            <x-button href="{{ route('users.show', $user->id) }}" variant="ghost">
                ← Back to Profile
            </x-button>
        </div>

        @if($allHistory->count() > 0)
            <!-- Reputation Chart -->
            <x-card class="!p-6">
                <h3 class="text-xl font-semibold text-text-primary mb-4">Reputation Over Time</h3>
                <div class="relative" style="height: 400px;">
                    <canvas id="reputationChart"></canvas>
                </div>
            </x-card>

            <!-- Reputation History Timeline -->
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-semibold text-text-primary">Recent Changes</h3>
                    <p class="text-sm text-text-tertiary">
                        Showing {{ $history->firstItem() ?? 0 }}-{{ $history->lastItem() ?? 0 }} of {{ $history->total() }}
                    </p>
                </div>
            <x-card class="!p-0 divide-y divide-surface-highlight">
                @foreach($history as $entry)
                    <div class="p-6 hover:bg-surface-highlight/30 transition-colors">
                        <div class="flex items-start justify-between gap-4">
                            <!-- Left side: Change and reason -->
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <!-- Reputation change badge -->
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold
                                        {{ $entry->change_amount > 0 ? 'bg-green-900/30 text-green-400' : 'bg-red-900/30 text-red-400' }}">
                                        {{ $entry->change_amount > 0 ? '+' : '' }}{{ $entry->change_amount }}
                                    </span>
                                    
                                    <!-- Reputation after -->
                                    <span class="text-text-tertiary text-sm">
                                        → <span class="text-accent font-semibold">{{ $entry->reputation_after }}</span>
                                    </span>
                                </div>

                                <!-- Reason -->
                                <p class="text-text-primary mb-2">{{ $entry->reason }}</p>

                                <!-- Related content link -->
                                @if($entry->question_id)
                                    <a href="{{ route('questions.show', $entry->question_id) }}" 
                                       class="text-sm text-accent hover:underline inline-flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        @if($entry->question)
                                            {{ Str::limit($entry->question->title, 60) }}
                                        @else
                                            View Question
                                        @endif
                                    </a>
                                @elseif($entry->answer_id && $entry->answer && $entry->answer->question)
                                    <a href="{{ route('questions.show', $entry->answer->question->id) }}#answer-{{ $entry->answer_id }}" 
                                       class="text-sm text-accent hover:underline inline-flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                        </svg>
                                        {{ Str::limit($entry->answer->question->title, 60) }}
                                    </a>
                                @endif
                            </div>

                            <!-- Right side: Timestamp -->
                            <div class="text-right shrink-0">
                                <time class="text-sm text-text-tertiary" datetime="{{ $entry->created_at->toIso8601String() }}">
                                    {{ $entry->created_at->format('M d, Y') }}
                                </time>
                                <p class="text-xs text-text-tertiary mt-1">
                                    {{ $entry->created_at->format('g:i A') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </x-card>

            <!-- Pagination -->
            @if($history->hasPages())
                <div class="mt-6">
                    <nav class="flex items-center justify-between border-t border-surface-highlight pt-4">
                        <div class="flex-1 flex justify-start">
                            @if($history->onFirstPage())
                                <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-text-tertiary cursor-not-allowed">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    Previous
                                </span>
                            @else
                                <a href="{{ $history->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-text-primary hover:text-accent transition-colors group">
                                    <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    Previous
                                </a>
                            @endif
                        </div>

                        <div class="hidden md:flex items-center gap-1">
                            @foreach($history->getUrlRange(1, $history->lastPage()) as $page => $url)
                                @if($page == $history->currentPage())
                                    <span class="relative inline-flex items-center px-4 py-2 text-sm font-bold bg-accent text-background rounded-lg">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-text-primary hover:text-accent hover:bg-surface-highlight rounded-lg transition-colors">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        </div>

                        <div class="flex md:hidden items-center">
                            <span class="text-sm text-text-secondary">
                                Page <span class="font-bold text-accent">{{ $history->currentPage() }}</span> of <span class="font-bold">{{ $history->lastPage() }}</span>
                            </span>
                        </div>

                        <div class="flex-1 flex justify-end">
                            @if($history->hasMorePages())
                                <a href="{{ $history->nextPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-text-primary hover:text-accent transition-colors group">
                                    Next
                                    <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </a>
                            @else
                                <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-text-tertiary cursor-not-allowed">
                                    Next
                                    <svg class="w-5 h-5 ml-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                            @endif
                        </div>
                    </nav>
                </div>
            @endif
            </div>
        @else
            <!-- Empty state -->
            <x-card class="!p-12 text-center">
                <div class="max-w-md mx-auto">
                    <div class="w-16 h-16 bg-surface-highlight rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-text-tertiary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-text-primary mb-2">No Reputation History Yet</h3>
                    <p class="text-text-secondary text-sm">
                        {{ Auth::id() === $user->id ? 'Start earning reputation by asking great questions and providing helpful answers!' : 'This user hasn\'t earned any reputation yet.' }}
                    </p>
                </div>
            </x-card>
        @endif

        <!-- Info box -->
        <div class="bg-blue-900/20 border-l-4 border-blue-500/50 p-4">
            <h4 class="font-semibold text-blue-400 mb-2">How Reputation Works</h4>
            <ul class="text-sm text-blue-300 space-y-1 list-disc list-inside">
                <li>Question upvoted: <strong>+5 reputation</strong></li>
                <li>Question downvoted: <strong>-2 reputation</strong></li>
                <li>Answer upvoted: <strong>+10 reputation</strong></li>
                <li>Answer downvoted: <strong>-2 reputation</strong></li>
                <li>Answer accepted: <strong>+20 reputation</strong></li>
            </ul>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('reputationChart');
    if (!ctx) return;

    // Prepare data from Laravel (all history for complete chart)
    const historyData = @json($allHistory);
    
    // Data is already sorted ascending
    const sortedData = historyData;
    
    // Extract labels and data
    const labels = sortedData.map(item => {
        const date = new Date(item.created_at);
        return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
    });
    
    const reputationData = sortedData.map(item => item.reputation_after);
    const changeData = sortedData.map(item => item.change_amount);
    
    // Create gradient
    const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(234, 179, 8, 0.3)');
    gradient.addColorStop(1, 'rgba(234, 179, 8, 0.0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Reputation',
                data: reputationData,
                borderColor: '#eab308',
                backgroundColor: gradient,
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointHoverRadius: 8,
                pointBackgroundColor: '#eab308',
                pointBorderColor: '#1a1a1a',
                pointBorderWidth: 2,
                pointHoverBackgroundColor: '#eab308',
                pointHoverBorderColor: '#fff',
                pointHoverBorderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                intersect: false,
                mode: 'index',
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#1a1a1a',
                    titleColor: '#eab308',
                    bodyColor: '#d4d4d8',
                    borderColor: '#3f3f46',
                    borderWidth: 1,
                    padding: 12,
                    displayColors: false,
                    callbacks: {
                        title: function(context) {
                            return labels[context[0].dataIndex];
                        },
                        label: function(context) {
                            const idx = context.dataIndex;
                            const reputation = reputationData[idx];
                            const change = changeData[idx];
                            const changeStr = change > 0 ? `+${change}` : change;
                            return [
                                `Reputation: ${reputation}`,
                                `Change: ${changeStr}`
                            ];
                        },
                        afterLabel: function(context) {
                            const idx = context.dataIndex;
                            return sortedData[idx].reason;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#27272a',
                        drawBorder: false,
                    },
                    ticks: {
                        color: '#71717a',
                        font: {
                            size: 12
                        },
                        callback: function(value) {
                            return value;
                        }
                    }
                },
                x: {
                    grid: {
                        display: false,
                        drawBorder: false,
                    },
                    ticks: {
                        color: '#71717a',
                        font: {
                            size: 11
                        },
                        maxRotation: 45,
                        minRotation: 45
                    }
                }
            }
        }
    });
});
</script>
@endpush
