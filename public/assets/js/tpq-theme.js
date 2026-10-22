/**
 * TPQ Mushalla Al-Muttaqin - Dynamic Theme Switcher (Dark & Light Mode)
 * Ensures smooth, persistent, eye-friendly theme switching across the entire platform.
 */

(function () {
    const STORAGE_KEY = 'tpq_theme';

    window.getTpqTheme = function () {
        return localStorage.getItem(STORAGE_KEY) || 'dark';
    };

    window.applyTpqTheme = function (theme) {
        const targetTheme = theme === 'light' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-bs-theme', targetTheme);
        document.documentElement.setAttribute('data-theme', targetTheme);
        localStorage.setItem(STORAGE_KEY, targetTheme);

        // Update all theme toggle buttons in DOM
        const toggleButtons = document.querySelectorAll('.theme-toggle-btn');
        toggleButtons.forEach(btn => {
            const icon = btn.querySelector('.theme-toggle-icon');
            const text = btn.querySelector('.theme-toggle-text');

            if (targetTheme === 'light') {
                if (icon) {
                    icon.className = 'bx bx-moon theme-toggle-icon';
                }
                if (text) {
                    text.textContent = 'Mode Gelap';
                }
                btn.setAttribute('title', 'Beralih ke Mode Gelap');
                btn.setAttribute('aria-label', 'Beralih ke Mode Gelap');
            } else {
                if (icon) {
                    icon.className = 'bx bx-sun theme-toggle-icon';
                }
                if (text) {
                    text.textContent = 'Mode Terang';
                }
                btn.setAttribute('title', 'Beralih ke Mode Terang (Ceria)');
                btn.setAttribute('aria-label', 'Beralih ke Mode Terang (Ceria)');
            }
        });
    };

    window.toggleTpqTheme = function () {
        const currentTheme = window.getTpqTheme();
        const nextTheme = currentTheme === 'light' ? 'dark' : 'light';
        window.applyTpqTheme(nextTheme);
    };

    // Initialize immediately
    const currentTheme = window.getTpqTheme();
    window.applyTpqTheme(currentTheme);

    // Sync buttons on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            window.applyTpqTheme(window.getTpqTheme());
        });
    } else {
        window.applyTpqTheme(window.getTpqTheme());
    }
})();
