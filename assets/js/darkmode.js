(function () {
    var saved = localStorage.getItem('darkMode');
    var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    if (saved === 'true' || (saved === null && prefersDark)) {
        document.documentElement.classList.add('dark');
    }
})();

function toggleDark() {
    var html = document.documentElement;
    var isDark = html.classList.toggle('dark');
    localStorage.setItem('darkMode', isDark);
    updateDarkIcons(isDark);
}

function updateDarkIcons(isDark) {
    var sun  = document.getElementById('iconSun');
    var moon = document.getElementById('iconMoon');
    if (sun)  sun.classList.toggle('hidden', isDark);
    if (moon) moon.classList.toggle('hidden', !isDark);
}

document.addEventListener('DOMContentLoaded', function () {
    var isDark = document.documentElement.classList.contains('dark');
    updateDarkIcons(isDark);
});
