window.showToast = function(message, type = 'success') {
    const toast = document.createElement('div');
    
    const colors = {
        success: 'bg-blue-600',
        error: 'bg-red-600',
        warning: 'bg-yellow-600',
        info: 'bg-zinc-600'
    };
    
    const colorClass = colors[type] || colors.success;

    toast.className = `fixed top-20 left-1/2 -translate-x-1/2 px-6 py-3 shadow-lg text-white z-50 ${colorClass} transition-opacity duration-500 max-w-md text-center rounded-lg`;
    toast.textContent = message;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 500);
    }, 3000);
}