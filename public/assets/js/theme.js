(() => {
    'use strict';
    // partials/theme-head sets the theme before the first paint; this file only handles changes.
    const root = document.documentElement;
    const key = 'campusone-theme';
    const system = window.matchMedia('(prefers-color-scheme: dark)');
    const saved = () => { try { return localStorage.getItem(key); } catch (_) { return null; } };
    const isTheme = value => value === 'light' || value === 'dark';

    function label() {
        const dark = root.getAttribute('data-theme') === 'dark';
        document.querySelectorAll('[data-theme-toggle]').forEach(button => {
            const text = dark ? 'Switch to Light Mode' : 'Switch to Dark Mode';
            button.setAttribute('aria-label', text);
            button.setAttribute('title', text);
        });
        document.querySelector('meta[name="theme-color"]')?.setAttribute('content', dark ? '#0b1120' : '#f8fafc');
    }
    function apply(theme) {
        root.setAttribute('data-theme', theme);
        label();
    }

    document.addEventListener('click', event => {
        if (!event.target.closest?.('[data-theme-toggle]')) return;
        const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        try { localStorage.setItem(key, next); } catch (_) { /* The choice lasts for this page only. */ }
        if (document.startViewTransition) document.startViewTransition(() => apply(next));
        else apply(next);
    });
    window.addEventListener('storage', event => { if (event.key === key && isTheme(event.newValue)) apply(event.newValue); });
    window.addEventListener('pageshow', event => { if (event.persisted && isTheme(saved())) apply(saved()); });
    system.addEventListener('change', () => { if (!isTheme(saved())) apply(system.matches ? 'dark' : 'light'); });
    label();
})();
