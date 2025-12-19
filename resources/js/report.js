window.openReportModal = function(url) {
    const form = document.getElementById('report-modal-form');
    const reason = document.getElementById('report-reason');
    
    if (form) form.action = url;
    if (reason) reason.value = ''; // Clear previous input
    
    openModal('report-modal');
}
