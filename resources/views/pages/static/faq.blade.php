@extends('layouts.info')

@section('title', 'Frequently Asked Questions')

@section('info-title', 'Frequently Asked Questions')
@section('info-subtitle', 'Common questions about platform rules and features.')

@section('info-content')
    <div class="space-y-6">
        <div class="bg-surface border border-surface-highlight rounded-lg p-6">
            <h3 class="text-lg font-bold text-text-primary mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                Account & Privacy
            </h3>
            <div class="space-y-4">
                <div>
                    <h4 class="text-base font-medium text-text-primary mb-1">What happens if I delete my account?</h4>
                    <p class="text-sm text-text-secondary leading-relaxed">
                        We respect your right to be forgotten. If you delete your account, your personal data (email, password, profile info) is permanently removed. 
                        However, to preserve the knowledge base for the community, your questions and answers are anonymized (attributed to "Unknown User") rather than deleted.
                </div>
            </div>
        </div>

        <div class="bg-surface border border-surface-highlight rounded-lg p-6">
            <h3 class="text-lg font-bold text-text-primary mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Participation Rules
            </h3>
            <div class="space-y-4">
                <div>
                    <h4 class="text-base font-medium text-text-primary mb-1">Why can't I downvote?</h4>
                    <p class="text-sm text-text-secondary leading-relaxed">
                        To prevent abuse, downvoting is restricted to members with a Reputation Score greater than 50. Upvoting is available to all authenticated members.
                    </p>
                </div>
                <div>
                    <h4 class="text-base font-medium text-text-primary mb-1">Can I vote on my own content?</h4>
                    <p class="text-sm text-text-secondary leading-relaxed">
                        No. To maintain system integrity, you cannot cast votes on your own questions or answers.
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-surface border border-surface-highlight rounded-lg p-6">
            <h3 class="text-lg font-bold text-text-primary mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                How Reputation Works
            </h3>
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-text-secondary leading-relaxed mb-3">
                        Your reputation score reflects the quality of your contributions to the community. Here's how you earn (or lose) reputation points:
                    </p>
                    <ul class="space-y-2 text-sm text-text-secondary">
                        <li class="flex items-start gap-2">
                            <span class="text-green-400 font-medium min-w-[3rem]">+5</span>
                            <span>Your question receives an upvote</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-red-400 font-medium min-w-[3rem]">-2</span>
                            <span>Your question receives a downvote</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-green-400 font-medium min-w-[3rem]">+10</span>
                            <span>Your answer receives an upvote</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-red-400 font-medium min-w-[3rem]">-2</span>
                            <span>Your answer receives a downvote</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-green-400 font-medium min-w-[3rem]">+20</span>
                            <span>Your answer is marked as accepted by the question author</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="bg-surface border border-surface-highlight rounded-lg p-6">
            <h3 class="text-lg font-bold text-text-primary mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                Content & Moderation
            </h3>
            <div class="space-y-4">
                <div>
                    <h4 class="text-base font-medium text-text-primary mb-1">What if I see spam?</h4>
                    <p class="text-sm text-text-secondary leading-relaxed">
                        Please use the Report button located on every question, answer, or comment. Our moderators review these reports in a prioritized queue.
                    </p>
                </div>
                <div>
                     <h4 class="text-base font-medium text-text-primary mb-1">Can I edit my posts?</h4>
                    <p class="text-sm text-text-secondary leading-relaxed">
                        Yes, you can edit your own questions and answers at any time to correct mistakes or add clarity.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection