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
