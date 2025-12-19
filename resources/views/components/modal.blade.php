@props(['id', 'title', 'submitLabel' => 'Submit', 'cancelLabel' => 'Cancel', 'variant' => 'primary', 'submitAction' => null, 'method' => 'POST'])

<div id="{{ $id }}" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true" data-modal>
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/80 transition-opacity opacity-0 backdrop-blur-sm" data-modal-backdrop onclick="closeModal('{{ $id }}')"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto pointer-events-none">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <!-- Modal panel -->
            <div class="relative transform overflow-hidden bg-background border border-surface-highlight text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95 pointer-events-auto"
                data-modal-panel>
                
                <form id="{{ $id }}-form" method="{{ $method === 'GET' ? 'GET' : 'POST' }}" @if($submitAction) action="{{ $submitAction }}" @endif>
                    @if($method !== 'GET')
                        @csrf
                        @if(!in_array($method, ['POST']))
                            @method($method)
                        @endif
                    @endif
                    
                    <div class="bg-surface px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                                <h3 class="text-base font-semibold leading-6 text-text-primary" id="modal-title">{{ $title }}</h3>
                                <div class="mt-2">
                                    {{ $slot }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-surface-highlight/20 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-surface-highlight">
                        <x-button type="submit" variant="{{ $variant }}" class="w-full sm:ml-3 sm:w-auto">
                            {{ $submitLabel }}
                        </x-button>
                        <x-button type="button" onclick="closeModal('{{ $id }}')" variant="secondary" class="mt-3 w-full sm:mt-0 sm:w-auto">
                            {{ $cancelLabel }}
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
