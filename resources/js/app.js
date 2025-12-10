import './bootstrap';
import './ajax';

//Answer Edit
window.toggleAnswerEdit = function (answerId) {
    const displayDiv = document.getElementById('answer-display' + answerId);
    const formDiv = document.getElementById('answer-form' + answerId);

    if (!displayDiv || !formDiv) return;

    if (displayDiv.classList.contains('hidden')) {

        displayDiv.classList.remove('hidden');
        formDiv.classList.add('hidden');
    } else {

        displayDiv.classList.add('hidden');
        formDiv.classList.remove('hidden');
    }
};

//Comment Edit
window.toggleCommentEdit = function(id) {
    const display = document.getElementById('comment-display-' + id);
    const form = document.getElementById('comment-form-' + id);
    
    if (!display || !form) return;

    if (display.classList.contains('hidden')) {

        display.classList.remove('hidden');
        form.classList.add('hidden');
    } else {
        
        display.classList.add('hidden');
        form.classList.remove('hidden');
    }
};


// Tag Filter
window.filterTags = function (searchInputId, containerId) {
    const input = document.getElementById(searchInputId);
    const filter = input.value.toLowerCase();
    const container = document.getElementById(containerId);
    const labels = container.getElementsByClassName('tag-item');

    for (let i = 0; i < labels.length; i++) {
        const tagName = labels[i].getAttribute('data-tag-name');
        if (tagName.includes(filter)) {
            labels[i].style.display = 'flex';
        } else {
            labels[i].style.display = 'none';
        }
    }
};