import './bootstrap';
import './ajax';

document.addEventListener('DOMContentLoaded', function() {
    const notifBtn = document.getElementById('notification-btn');
    const notifDropdown = document.getElementById('notification-dropdown');

    if (notifBtn && notifDropdown) {
        
        notifBtn.addEventListener('click', function(e) {
            e.stopPropagation(); 
            notifDropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', function(e) {
            if (!notifBtn.contains(e.target) && !notifDropdown.contains(e.target)) {
                notifDropdown.classList.add('hidden');
            }
        });
    }

    const userId = document.querySelector('meta[name="user-id"]')?.content;

    if (userId) {
        window.Echo.private(`users.${userId}`)
            .listen('.notification.created', (e) => {
                console.log("Notification received:", e);

                // 1. Update Badge Count
                const bellBtn = document.getElementById('notification-btn');
                let badge = bellBtn.querySelector('span');

                if (badge) {
                    // Increment existing badge
                    let count = parseInt(badge.innerText);
                    if (isNaN(count)) count = 0; // Handle '99+' case loosely if needed
                    badge.innerText = count + 1;
                } else {
                    // Create new badge if it didn't exist
                    const newBadge = document.createElement('span');
                    newBadge.className = "absolute -top-1 -right-1 flex items-center justify-center min-w-[18px] h-[18px] px-1 text-[10px] font-bold text-white bg-red-500 rounded-full border-2 border-background";
                    newBadge.innerText = "1";
                    bellBtn.appendChild(newBadge);
                }

                // 2. Add Item to Dropdown
                const listContainer = document.querySelector('#notification-dropdown .max-h-64');
                
                // Remove "No notifications" text if it exists
                const emptyMsg = listContainer.querySelector('.text-center');
                if (emptyMsg) emptyMsg.remove();

                // Prepend the new notification HTML
                listContainer.insertAdjacentHTML('afterbegin', e.html);
            });
    }
});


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