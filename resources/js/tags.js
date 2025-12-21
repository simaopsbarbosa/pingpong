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
