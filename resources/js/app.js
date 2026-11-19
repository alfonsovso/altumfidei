import { mountGraphs } from './graph.js';

/**
 * Light / dark theme. Shares the "flux.appearance" key with the Livewire starter kit
 * so the choice is consistent between the public site and the customer area.
 */
function bindThemeToggle() {
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const dark = !document.documentElement.classList.contains('dark');
            document.documentElement.classList.toggle('dark', dark);
            localStorage.setItem('flux.appearance', dark ? 'dark' : 'light');
        });
    });
}

function bindMobileMenu() {
    const menu = document.querySelector('[data-mobile-menu]');
    if (!menu) return;
    document.querySelectorAll('[data-mobile-menu-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const open = menu.classList.toggle('hidden') === false;
            document.body.classList.toggle('overflow-hidden', open);
        });
    });
}

function revealOnScroll() {
    const items = document.querySelectorAll('[data-reveal]');
    if (!('IntersectionObserver' in window)) return;
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.remove('opacity-0', 'translate-y-6');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });
    items.forEach((item) => {
        item.classList.add('opacity-0', 'translate-y-6', 'transition', 'duration-1000', 'ease-out');
        observer.observe(item);
    });
}

function boot() {
    // Idempotent: may run on first load and again after Livewire navigations.
    if (document.body.dataset.afBooted) return;
    document.body.dataset.afBooted = '1';

    bindThemeToggle();
    bindMobileMenu();
    revealOnScroll();
    mountGraphs();
}

document.addEventListener('livewire:navigated', boot);

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
