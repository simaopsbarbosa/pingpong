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
