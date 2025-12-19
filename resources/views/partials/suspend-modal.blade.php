<div id="suspendModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70">

    <!-- Modal box -->
    <div class="bg-zinc-900 border border-zinc-700 rounded-lg w-full max-w-md p-6 relative">
        <h3 class="text-lg font-bold text-text-primary mb-4">
            Suspend {{ $user->display_name }}
        </h3>

        <form action="{{ route('moderator.users.suspend', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Reason -->
            <div class="mb-4">
                <label class="block text-sm text-text-secondary mb-1">
                    Reason
                </label>
                <textarea
                    name="reason"
                    rows="3"
                    required
                    class="w-full bg-zinc-950 border border-zinc-700 rounded-md p-2 text-sm"
                ></textarea>
            </div>

            <!-- Duration -->
            <div class="mb-6">
                <label class="block text-sm text-text-secondary mb-1">
                    Suspension duration (days)
                </label>
                <input
                    type="number"
                    name="duration"
                    min="1"
                    max="365"
                    required
                    class="w-full bg-zinc-950 border border-zinc-700 rounded-md p-2 text-sm"
                >
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3">
                <button
                    type="button"
                    onclick="closeSuspendModal()"
                    class="px-4 py-2 text-sm text-text-secondary hover:text-white"
                >
                    Cancel
                </button>

                <x-button type="submit" variant="danger">
                    Confirm Suspension
                </x-button>
            </div>
        </form>
    </div>
</div>
