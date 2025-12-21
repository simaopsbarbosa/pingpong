const STORAGE_KEY = 'pingpong-theme';

function getTheme() {
    return localStorage.getItem(STORAGE_KEY) || 'dark';
}

function setTheme(theme) {
    localStorage.setItem(STORAGE_KEY, theme);
    document.documentElement.dataset.theme = theme;

    // Update icons and text
    const sun = document.getElementById('theme-icon-sun');
    const moon = document.getElementById('theme-icon-moon');
    const text = document.getElementById('theme-toggle-text');
    if (sun && moon) {
        sun.classList.toggle('hidden', theme === 'light');
        moon.classList.toggle('hidden', theme !== 'light');
    }
    if (text) {
        text.textContent = theme === 'light' ? 'Dark Theme' : 'Light Theme';
    }
}

// Apply saved theme immediately
setTheme(getTheme());

// Toggle handler
document.getElementById('theme-toggle')?.addEventListener('click', () => {
    setTheme(getTheme() === 'dark' ? 'light' : 'dark');
});
