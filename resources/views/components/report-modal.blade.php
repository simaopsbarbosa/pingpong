<div id="report-modal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/80 transition-opacity opacity-0 backdrop-blur-sm" id="report-modal-backdrop"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <!-- Modal panel -->
            <div class="relative transform overflow-hidden bg-background border border-surface-highlight text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                id="report-modal-panel">
                
                <form id="report-form" method="POST" action="">
                    @csrf
                    <div class="bg-surface px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-900/20 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                                <h3 class="text-base font-semibold leading-6 text-text-primary" id="modal-title">Report Content</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-text-secondary">
                                        Please describe why this content is inappropriate or low-quality.
                                    </p>
                                    <div class="mt-4">
                                        <textarea name="reason" id="report-reason" rows="4" required maxlength="1000"
                                            class="w-full bg-zinc-950 border border-zinc-800 text-text-primary p-3 focus:border-accent focus:ring-0 transition-colors text-sm placeholder-zinc-700"
                                            placeholder="Reason for reporting..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-surface-highlight/20 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-surface-highlight">
                        <button type="submit"
                            class="inline-flex w-full justify-center bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto uppercase tracking-wide transition-colors">
                            Submit Report
                        </button>
                        <button type="button" onclick="closeReportModal()"
                            class="mt-3 inline-flex w-full justify-center bg-transparent px-3 py-2 text-sm font-semibold text-text-primary shadow-sm ring-1 ring-inset ring-surface-highlight hover:bg-surface-highlight sm:mt-0 sm:w-auto uppercase tracking-wide transition-colors">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const reportModal = document.getElementById('report-modal');
    const reportModalBackdrop = document.getElementById('report-modal-backdrop');
    const reportModalPanel = document.getElementById('report-modal-panel');
    const reportForm = document.getElementById('report-form');
    const reportReason = document.getElementById('report-reason');

    function openReportModal(url) {
        reportForm.action = url;
        reportReason.value = ''; // Clear previous input
        reportModal.classList.remove('hidden');
        
        // Animate in
        setTimeout(() => {
            reportModalBackdrop.classList.remove('opacity-0');
            reportModalPanel.classList.remove('opacity-0', 'translate-y-4', 'sm:translate-y-0', 'sm:scale-95');
            reportModalPanel.classList.add('opacity-100', 'translate-y-0', 'sm:scale-100');
        }, 10);
    }

    function closeReportModal() {
        // Animate out
        reportModalBackdrop.classList.add('opacity-0');
        reportModalPanel.classList.add('opacity-0', 'translate-y-4', 'sm:translate-y-0', 'sm:scale-95');
        reportModalPanel.classList.remove('opacity-100', 'translate-y-0', 'sm:scale-100');
        
        setTimeout(() => {
            reportModal.classList.add('hidden');
        }, 300);
    }

    // Close on backdrop click
    reportModalBackdrop.addEventListener('click', closeReportModal);
</script>
