import { mountGraphs } from './graph.js';
import { enablePartialNavigation } from './partial.js';

/**
 * Header controls, bound once on the document (event delegation) so they keep working
 * after the body is swapped by partial navigation.
 *
 * Light / dark theme shares the "flux.appearance" key with the Livewire starter kit
 * so the choice is consistent between the public site and the customer area.
 */
function bindGlobalControls() {
    const openSearch = () => {
        const dialog = document.querySelector('[data-search-dialog]');
        if (!dialog || typeof dialog.showModal !== 'function' || dialog.open) return;
        document.querySelector('[data-mobile-menu]:not(.hidden)')?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        dialog.showModal();
        dialog.querySelector('input[type="search"]')?.focus();
    };

    document.addEventListener('click', (event) => {
        const target = event.target;
        if (!(target instanceof Element)) return;

        if (target.closest('[data-theme-toggle]')) {
            const dark = !document.documentElement.classList.contains('dark');
            document.documentElement.classList.toggle('dark', dark);
            localStorage.setItem('flux.appearance', dark ? 'dark' : 'light');
            return;
        }
        if (target.closest('[data-mobile-menu-toggle]')) {
            const menu = document.querySelector('[data-mobile-menu]');
            const open = menu?.classList.toggle('hidden') === false;
            document.body.classList.toggle('overflow-hidden', open);
            return;
        }
        // Following a link inside the mobile menu closes it (the page may change without reloading).
        if (target.closest('[data-mobile-menu] a')) {
            document.querySelector('[data-mobile-menu]')?.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
        if (target.closest('[data-search-open]')) {
            openSearch();
            return;
        }
        const dialog = target.closest('[data-search-dialog]');
        // The close button, or a click on the backdrop (outside the panel), closes it.
        if (dialog && (target === dialog || target.closest('[data-search-close]'))) dialog.close();
    });

    // Quick search: "/" or Ctrl/⌘ + K from anywhere.
    document.addEventListener('keydown', (event) => {
        const typing = event.target.closest?.('input, textarea, select, [contenteditable="true"]');
        if ((event.key === 'k' && (event.ctrlKey || event.metaKey)) || (event.key === '/' && !typing)) {
            event.preventDefault();
            openSearch();
        }
    });
}

function revealOnScroll(root = document) {
    const items = root.querySelectorAll('[data-reveal]');
    // No animation without an observer or when the reader asked for less motion.
    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    // Any part of the element entering the screen (a little above the bottom edge) reveals it,
    // so even very tall blocks appear; nothing already on screen waits.
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.remove('opacity-0', 'translate-y-6');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0, rootMargin: '0px 0px -8% 0px' });
    items.forEach((item) => {
        item.classList.add('opacity-0', 'translate-y-6', 'transition', 'duration-1000', 'ease-out');
        observer.observe(item);
    });
}

/** Comment forms: the "source" field only shows for a proposed correction. */
function bindCommentForms(root = document) {
    root.querySelectorAll('[data-comment-form]').forEach((form) => {
        const field = form.querySelector('[data-correction-field]');
        if (!field) return;
        form.querySelectorAll('input[name="kind"]').forEach((radio) => {
            radio.addEventListener('change', () => field.classList.toggle('hidden', radio.value !== 'correction' || !radio.checked));
        });
    });
}

/** Self-check quizzes of the school: answers are checked in the browser, nothing is sent. */
function bindQuizzes(root = document) {
    root.querySelectorAll('[data-quiz-question]').forEach((question) => {
        question.querySelectorAll('[data-quiz-option]').forEach((option) => {
            option.addEventListener('click', () => {
                if (question.dataset.answered) return;
                question.dataset.answered = '1';
                const correct = option.dataset.correct === '1';
                question.querySelectorAll('[data-quiz-option]').forEach((other) => {
                    other.disabled = true;
                    if (other.dataset.correct === '1') other.classList.add('border-camel', 'bg-camel/10');
                });
                if (!correct) option.classList.add('border-crimson', 'bg-crimson/5', 'line-through');
                const feedback = question.querySelector('[data-quiz-feedback]');
                if (feedback) {
                    feedback.classList.remove('hidden');
                    feedback.querySelector(correct ? '[data-quiz-right]' : '[data-quiz-wrong]')?.classList.remove('hidden');
                }
                const quiz = question.closest('[data-quiz]');
                if (quiz) {
                    const total = quiz.querySelectorAll('[data-quiz-question]').length;
                    const answered = quiz.querySelectorAll('[data-quiz-question][data-answered]').length;
                    if (correct) quiz.dataset.score = String(Number(quiz.dataset.score || 0) + 1);
                    const score = quiz.querySelector('[data-quiz-score]');
                    if (score && answered === total) {
                        score.textContent = score.dataset.template.replace(':score', quiz.dataset.score || '0').replace(':total', String(total));
                        score.classList.remove('hidden');
                    }
                }
            });
        });
    });
}

/** Lectio divina: steps open one after another. */
function bindSteps(root = document) {
    root.querySelectorAll('[data-steps]').forEach((steps) => {
        steps.querySelectorAll('[data-step-next]').forEach((button) => {
            button.addEventListener('click', () => {
                const current = button.closest('details');
                const next = current?.nextElementSibling;
                if (current) current.open = false;
                if (next && next.tagName === 'DETAILS') {
                    next.open = true;
                    next.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    });
}

/** Behaviour of the content: run on the first load and on every part swapped in. */
function bindContent(root = document, { full = true } = {}) {
    revealOnScroll(root);
    if (full) mountGraphs();
    bindCommentForms(root);
    bindQuizzes(root);
    bindSteps(root);
}

function boot() {
    // Idempotent: may run on first load and again after Livewire navigations.
    if (document.body.dataset.afBooted) return;
    document.body.dataset.afBooted = '1';

    if (!document.documentElement.dataset.afGlobal) {
        document.documentElement.dataset.afGlobal = '1';
        bindGlobalControls();
        // Pages of the site change without reloading: only the body, or only the part that changed.
        enablePartialNavigation((root, { full }) => {
            if (full) document.body.dataset.afBooted = '1';
            bindContent(full ? document : root, { full });
        });
    }

    bindContent();
}

document.addEventListener('livewire:navigated', boot);

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
