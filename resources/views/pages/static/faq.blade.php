@extends('layouts.app')

@section('title', 'Frequently Asked Questions')

@section('content')
<div class="max-w-4xl mx-auto space-y-10">
    <div class="text-center mb-10">
        <h1 class="text-3xl font-bold text-text-primary mb-2">Frequently Asked Questions</h1>
        <p class="text-text-secondary">Common questions about platform rules and features.</p>
    </div>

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
                    </p>
                </div>
                <div>
                    <h4 class="text-base font-medium text-text-primary mb-1">Can I link my Gmail account?</h4>
                    <p class="text-sm text-text-secondary leading-relaxed">
                        Yes. You can link your Google accounts during registration or from your profile settings for faster login.
                    </p>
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
</div>
@endsection