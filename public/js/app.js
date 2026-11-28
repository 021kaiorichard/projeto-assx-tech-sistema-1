/**
 * LibraryManager - Scripts globais do painel.
 * (Sem dependencia de framework alem do Bootstrap JS)
 */
(function () {
    'use strict';

    var root = document.documentElement;
    var STORAGE_KEY = 'lm-theme';

    function currentTheme() {
        return root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    }

    function applyThemeIcon() {
        var toggle = document.getElementById('themeToggle');

        if (!toggle) {
            return;
        }

        var icon = toggle.querySelector('i');

        if (icon) {
            icon.className = currentTheme() === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
        }
    }

    function initThemeToggle() {
        var toggle = document.getElementById('themeToggle');

        if (!toggle) {
            return;
        }

        applyThemeIcon();

        toggle.addEventListener('click', function () {
            var next = currentTheme() === 'dark' ? 'light' : 'dark';

            root.setAttribute('data-theme', next);

            try {
                localStorage.setItem(STORAGE_KEY, next);
            } catch (error) {
                // localStorage indisponivel (modo privado): ignora.
            }

            applyThemeIcon();
        });
    }

    document.addEventListener('DOMContentLoaded', initThemeToggle);
})();
