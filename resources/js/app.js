import "./bootstrap";
import "./ajax";

// Number of Unread Notifications
function updateBadgeCount(change) {
    const bellBtn = document.getElementById("notification-btn");
    if (!bellBtn) return;

    let badge = bellBtn.querySelector("span");

    if (badge) {
        let current = parseInt(badge.innerText);
        if (isNaN(current)) current = 0;

        let newCount = Math.max(0, current + change);

        if (newCount === 0) {
            badge.remove();
        } else {
            badge.innerText = newCount > 99 ? "99+" : newCount;
        }
    } else if (change > 0) {
        const newBadge = document.createElement("span");
        newBadge.className =
            "absolute -top-1 -right-1 flex items-center justify-center min-w-[18px] h-[18px] px-1 text-[10px] font-bold text-white bg-red-500 rounded-full border-2 border-background";
        newBadge.innerText = change;
        bellBtn.appendChild(newBadge);
    }
}

// Mark as Read (Checkmark Button)
window.markNotificationRead = function (event, id) {
    event.preventDefault();
    event.stopPropagation();

    axios
        .post(`/notifications/${id}/read`)
        .then((response) => {
            const item = document.getElementById(`notification-${id}`);
            if (item) {
                item.classList.remove("bg-surface-highlight/10");
                item.classList.add("opacity-50");

                const btn = event.target.closest("button");
                if (btn) btn.remove();

                updateBadgeCount(-1);
            }
        })
        .catch((error) => console.error("Error marking read:", error));
};

// Snooze (Clock Button)
window.snoozeNotification = function (event, id) {
    event.preventDefault();
    event.stopPropagation();

    axios
        .post(`/notifications/${id}/snooze`, { minutes: 60 })
        .then((response) => {
            const item = document.getElementById(`notification-${id}`);
            if (item) {
                item.remove();
                updateBadgeCount(-1);
            }
        })
        .catch((error) => console.error("Error snoozing:", error));
};

document.addEventListener("DOMContentLoaded", function () {
    const notifBtn = document.getElementById("notification-btn");
    const notifDropdown = document.getElementById("notification-dropdown");

    if (notifBtn && notifDropdown) {
        notifBtn.addEventListener("click", function (e) {
            e.stopPropagation();
            notifDropdown.classList.toggle("hidden");
        });

        document.addEventListener("click", function (e) {
            if (
                !notifBtn.contains(e.target) &&
                !notifDropdown.contains(e.target)
            ) {
                notifDropdown.classList.add("hidden");
            }
        });
    }

    const userId = document.querySelector('meta[name="user-id"]')?.content;

    if (userId) {
        window.Echo.private(`users.${userId}`).listen(
            ".notification.created",
            (e) => {
                console.log("Notification received:", e);

                // 1. Update Badge Count
                updateBadgeCount(1);

                // 2. Add Item to Dropdown
                const listContainer = document.querySelector(
                    "#notification-dropdown .max-h-64"
                );
                if (listContainer) {
                    // Remove "No notifications" text if it exists
                    const emptyMsg =
                        listContainer.querySelector(".text-center");
                    if (emptyMsg) emptyMsg.remove();

                    // Prepend the new notification HTML
                    listContainer.insertAdjacentHTML("afterbegin", e.html);
                }
            }
        );
    }
});

//Answer Edit
window.toggleAnswerEdit = function (answerId) {
    const displayDiv = document.getElementById("answer-display" + answerId);
    const formDiv = document.getElementById("answer-form" + answerId);

    if (!displayDiv || !formDiv) return;

    if (displayDiv.classList.contains("hidden")) {
        displayDiv.classList.remove("hidden");
        formDiv.classList.add("hidden");
    } else {
        displayDiv.classList.add("hidden");
        formDiv.classList.remove("hidden");
    }
};

//Comment Edit
window.toggleCommentEdit = function (id) {
    const display = document.getElementById("comment-display-" + id);
    const form = document.getElementById("comment-form-" + id);

    if (!display || !form) return;

    if (display.classList.contains("hidden")) {
        display.classList.remove("hidden");
        form.classList.add("hidden");
    } else {
        display.classList.add("hidden");
        form.classList.remove("hidden");
    }
};

// Tag Filter
window.filterTags = function (searchInputId, containerId) {
    const input = document.getElementById(searchInputId);
    const filter = input.value.toLowerCase();
    const container = document.getElementById(containerId);
    const labels = container.getElementsByClassName("tag-item");

    for (let i = 0; i < labels.length; i++) {
        const tagName = labels[i].getAttribute("data-tag-name");
        if (tagName.includes(filter)) {
            labels[i].style.display = "flex";
        } else {
            labels[i].style.display = "none";
        }
    }
};

// Global Dropdown Handler
document.addEventListener("click", function (event) {
    const button = event.target.closest(".dropdown-button");
    const menu = event.target.closest(".dropdown-menu");

    // Close all open dropdowns except the one associated with the clicked button
    document
        .querySelectorAll(".dropdown-menu:not(.hidden)")
        .forEach((openMenu) => {
            if (!button || openMenu.parentElement !== button.parentElement) {
                openMenu.classList.add("hidden");
            }
        });

    // If clicked on a button, toggle its menu
    if (button) {
        const targetMenu = button.parentElement.querySelector(".dropdown-menu");
        if (targetMenu) {
            targetMenu.classList.toggle("hidden");
        }
        event.stopPropagation();
    }
});

// Suspend User Modal
window.openSuspendModal = function () {
    const modal = document.getElementById("suspendModal");
    modal.classList.remove("hidden");
    modal.classList.add("flex");
}

window.closeSuspendModal = function () {
    const modal = document.getElementById("suspendModal");
    modal.classList.add("hidden");
    modal.classList.remove("flex");
}

// Close on background click
document.addEventListener("click", function (e) {
    const modal = document.getElementById("suspendModal");
    if (!modal || modal.classList.contains("hidden")) return;

    if (e.target === modal) {
        closeSuspendModal();
    }
});

// Close on ESC
document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
        closeSuspendModal();
    }
});
