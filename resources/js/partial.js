/**
 * Partial updates for the public site: no full page reloads.
 *
 * - Links to other pages of the site are fetched and only the body is swapped (the head,
 *   fonts and styles stay), with a gilded progress bar, prefetch on hover and history support.
 * - GET forms (search, Catechism number…) navigate the same way.
 * - POST forms (comments, ratings, intentions, notes…) are sent in the background; when the
 *   answer is the same page, only the nearest [data-partial-region] (or <main>) is replaced,
 *   so the reader keeps their place.
 *
 * Anything unusual falls back to the browser: other layouts (admin, login), pages with their
 * own scripts (the 3D rosary, Mass, sign of the cross), downloads, new tabs, errors.
 * Opt out on a link or form with data-no-partial.
 */

const CACHE_TTL = 15_000;
const cache = new Map();
let controller = null;
let onSwap = () => {};

/* ---------- Progress bar ---------- */

const bar = document.createElement('div');
bar.className = 'af-progress';
bar.setAttribute('aria-hidden', 'true');

function progress(start) {
    if (!bar.isConnected) document.documentElement.appendChild(bar);
    clearTimeout(bar.timer);
    if (start) {
        bar.classList.remove('is-done');
        // Only show it when the answer is slow enough to notice.
        bar.timer = setTimeout(() => bar.classList.add('is-loading'), 120);
    } else {
        bar.classList.add('is-done');
        bar.timer = setTimeout(() => bar.classList.remove('is-loading', 'is-done'), 300);
    }
}

/* ---------- Fetching ---------- */

function assetsOf(doc) {
    // Whole document: pages such as the rosary load their own module inside the body.
    return [...doc.querySelectorAll('script[src], link[rel="stylesheet"], link[rel="modulepreload"]')]
        .map((el) => el.getAttribute('src') || el.getAttribute('href'))
        .sort()
        .join('|');
}

/** A page this module can swap in: same layout and the same scripts and styles. */
function swappable(doc) {
    return doc.body?.hasAttribute('data-site') && assetsOf(doc) === assetsOf(document);
}

async function load(url, options = {}) {
    controller?.abort();
    controller = new AbortController();
    const response = await fetch(url, {
        ...options,
        signal: controller.signal,
        credentials: 'same-origin',
        headers: { Accept: 'text/html', 'X-Partial': '1', ...(options.headers || {}) },
    });
    const type = response.headers.get('content-type') || '';
    if (!response.ok || !type.includes('text/html')) throw new Error(`HTTP ${response.status}`);
    const html = await response.text();
    return { url: response.url, doc: new DOMParser().parseFromString(html, 'text/html') };
}

function cached(url) {
    const hit = cache.get(url);
    if (hit && Date.now() - hit.at < CACHE_TTL) return hit.promise;
    cache.delete(url);
    return null;
}

function prefetch(url) {
    if (cached(url)) return;
    const promise = fetch(url, { credentials: 'same-origin', headers: { Accept: 'text/html', 'X-Partial': '1', Purpose: 'prefetch' } })
        .then(async (response) => {
            const type = response.headers.get('content-type') || '';
            if (!response.ok || !type.includes('text/html')) throw new Error();
            return { url: response.url, doc: new DOMParser().parseFromString(await response.text(), 'text/html') };
        });
    promise.catch(() => cache.delete(url));
    cache.set(url, { at: Date.now(), promise });
}

/* ---------- Swapping ---------- */

function swapBody(doc) {
    document.title = doc.title;
    document.documentElement.lang = doc.documentElement.lang;
    document.body.className = doc.body.className;
    document.body.replaceChildren(...doc.body.childNodes);
    delete document.body.dataset.afBooted;
    onSwap(document.body, { full: true });
}

function swapRegion(doc, region) {
    const fresh = region.id ? doc.getElementById(region.id) : doc.querySelector(region.tagName.toLowerCase());
    if (!fresh) return false;
    // Already on screen: no reveal animation for the new copy.
    fresh.querySelectorAll('[data-reveal]').forEach((el) => el.removeAttribute('data-reveal'));
    fresh.removeAttribute('data-reveal');
    document.title = doc.title;
    region.replaceWith(fresh);
    onSwap(fresh, { full: false });
    return true;
}

function scrollAfter(url, { restore } = {}) {
    if (restore !== undefined) {
        window.scrollTo(0, restore);
        return;
    }
    const hash = new URL(url).hash;
    const target = hash && document.getElementById(decodeURIComponent(hash.slice(1)));
    if (target) target.scrollIntoView();
    else window.scrollTo(0, 0);
}

function focusMain() {
    const main = document.getElementById('main');
    if (!main) return;
    main.setAttribute('tabindex', '-1');
    main.focus({ preventScroll: true });
}

function rememberScroll() {
    history.replaceState({ ...(history.state || {}), af: true, scroll: window.scrollY }, '');
}

async function navigate(url, { push = true, restore, prefetched } = {}) {
    progress(true);
    try {
        const { url: finalUrl, doc } = await (prefetched || load(url));
        if (!swappable(doc)) {
            window.location.assign(finalUrl);
            return;
        }
        if (push) {
            rememberScroll();
            // Keep the fragment the reader asked for; fetch drops it from the final URL.
            const wanted = new URL(url, location.href);
            const shown = new URL(finalUrl);
            if (!shown.hash && wanted.hash && shown.pathname === wanted.pathname) shown.hash = wanted.hash;
            history.pushState({ af: true, scroll: 0 }, '', shown.href);
            swapBody(doc);
            scrollAfter(shown.href);
        } else {
            swapBody(doc);
            scrollAfter(location.href, { restore });
        }
        focusMain();
    } catch (error) {
        if (error.name !== 'AbortError') window.location.assign(url);
    } finally {
        progress(false);
    }
}

/* ---------- Links ---------- */

function siteLink(event) {
    const link = event.target.closest?.('a[href]');
    if (!link || link.hasAttribute('data-no-partial') || link.hasAttribute('download')) return null;
    if (link.target && link.target !== '_self') return null;
    const url = new URL(link.href, location.href);
    if (url.origin !== location.origin) return null;
    if (/^\/(admin|login|register|logout|dashboard|settings|forgot-password|reset-password|two-factor|email|user)/.test(url.pathname)) return null;
    if (/\.\w{2,5}$/.test(url.pathname)) return null; // files
    return url;
}

function onClick(event) {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    const url = siteLink(event);
    if (!url) return;
    // Same page, only a fragment: let the browser scroll.
    if (url.pathname === location.pathname && url.search === location.search && url.hash) return;
    event.preventDefault();
    // A change of language makes every prefetched page stale.
    if (url.pathname.startsWith('/locale/')) cache.clear();
    navigate(url.href, { prefetched: cached(url.href) });
}

function onHover(event) {
    const url = siteLink(event);
    if (!url || url.href === location.href || url.pathname.startsWith('/locale/')) return;
    clearTimeout(onHover.timer);
    onHover.timer = setTimeout(() => prefetch(url.href), 80);
}

/* ---------- Forms ---------- */

async function onSubmit(event) {
    const form = event.target;
    if (event.defaultPrevented || !(form instanceof HTMLFormElement) || form.hasAttribute('data-no-partial')) return;
    if (form.target && form.target !== '_self') return;
    const action = new URL(form.getAttribute('action') || location.href, location.href);
    if (action.origin !== location.origin) return;
    const method = (form.getAttribute('method') || 'GET').toUpperCase();
    const data = new FormData(form, event.submitter || undefined);

    event.preventDefault();

    if (method === 'GET') {
        action.search = new URLSearchParams(data).toString();
        form.closest('dialog')?.close();
        navigate(action.href);
        return;
    }

    const region = form.closest('[data-partial-region]') || document.getElementById('main');
    const buttons = form.querySelectorAll('button, [type="submit"]');
    buttons.forEach((button) => (button.disabled = true));
    form.setAttribute('aria-busy', 'true');
    progress(true);
    cache.clear();

    try {
        const { url, doc } = await load(action.href, { method, body: data });
        if (!swappable(doc)) {
            window.location.assign(url);
            return;
        }
        const target = new URL(url);
        if (target.pathname === location.pathname && target.search === location.search && region && swapRegion(doc, region)) {
            // Same page: the region was refreshed in place; point the reader at the message if any.
            const status = document.querySelector(`#${CSS.escape(region.id || 'main')} [role="status"]`);
            if (status && status.getBoundingClientRect().top < 0) status.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }
        rememberScroll();
        history.pushState({ af: true, scroll: 0 }, '', target.href);
        swapBody(doc);
        scrollAfter(target.href);
        focusMain();
    } catch (error) {
        if (error.name === 'AbortError') return;
        // Expired session, throttling, server error: let the browser send it the classic way.
        form.setAttribute('data-no-partial', '');
        buttons.forEach((button) => (button.disabled = false));
        form.requestSubmit(event.submitter || undefined);
    } finally {
        form.removeAttribute('aria-busy');
        buttons.forEach((button) => (button.disabled = false));
        progress(false);
    }
}

/* ---------- Start ---------- */

export function enablePartialNavigation(afterSwap) {
    if (!document.body?.hasAttribute('data-site') || !window.fetch || !window.DOMParser || !history.pushState) return;
    onSwap = afterSwap;
    history.scrollRestoration = 'manual';
    history.replaceState({ ...(history.state || {}), af: true, scroll: window.scrollY }, '');

    document.addEventListener('click', onClick);
    document.addEventListener('submit', onSubmit);
    document.addEventListener('mouseover', onHover, { passive: true });
    document.addEventListener('touchstart', onHover, { passive: true });
    window.addEventListener('popstate', (event) => {
        if (!event.state?.af) {
            window.location.reload();
            return;
        }
        navigate(location.href, { push: false, restore: event.state.scroll ?? 0 });
    });
    // Remember where the reader was before leaving for good (reload, other site).
    window.addEventListener('pagehide', rememberScroll);
}
