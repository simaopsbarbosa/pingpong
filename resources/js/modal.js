// Universal Modal Handler
window.openModal = function(id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    
    const backdrop = modal.querySelector('[data-modal-backdrop]');
    const panel = modal.querySelector('[data-modal-panel]');
    
    modal.classList.remove('hidden');
    
    // Animate in
    setTimeout(() => {
        if (backdrop) backdrop.classList.remove('opacity-0');
        if (panel) {
            panel.classList.remove('opacity-0', 'translate-y-4', 'sm:translate-y-0', 'sm:scale-95');
            panel.classList.add('opacity-100', 'translate-y-0', 'sm:scale-100');
        }
    }, 10);
}

window.closeModal = function(id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    
    const backdrop = modal.querySelector('[data-modal-backdrop]');
    const panel = modal.querySelector('[data-modal-panel]');
    
    // Animate out
    if (backdrop) backdrop.classList.add('opacity-0');
    if (panel) {
        panel.classList.add('opacity-0', 'translate-y-4', 'sm:translate-y-0', 'sm:scale-95');
        panel.classList.remove('opacity-100', 'translate-y-0', 'sm:scale-100');
    }
    
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}
