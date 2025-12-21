const THEME_KEY = 'pingpong-theme';
const ACCENT_KEY = 'pingpong-accent';

function getTheme() {
    return localStorage.getItem(THEME_KEY) || 'dark';
}

function getAccent() {
    return localStorage.getItem(ACCENT_KEY) || 'blue';
}

function setTheme(theme) {
    localStorage.setItem(THEME_KEY, theme);
    document.documentElement.dataset.theme = theme;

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

function setAccent(accent) {
    localStorage.setItem(ACCENT_KEY, accent);
    document.documentElement.dataset.accent = accent;

    const select = document.getElementById('accent-select');
    if (select) select.value = accent;
}

// Apply saved preferences immediately
setTheme(getTheme());
setAccent(getAccent());

// Toggle handlers
document.getElementById('theme-toggle')?.addEventListener('click', () => {
    setTheme(getTheme() === 'dark' ? 'light' : 'dark');
});

document.getElementById('accent-select')?.addEventListener('change', (e) => {
    setAccent(e.target.value);
});
