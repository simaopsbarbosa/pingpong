import './bootstrap';

//Answer Edit
window.toggleAnswerEdit = function(answerId) {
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