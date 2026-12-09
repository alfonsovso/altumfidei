/**
 * Interactive map of the Holy Mass: a timeline of every part, a plan of the church that
 * lights up where each part happens (with its people, seen from above, moving through the
 * rite), and the rules that change it by kind of day and season.
 */
import { MassPeople } from './mass-people.js';

const ROUTES = { entrance: 'entrance', acclamation: 'gospel', preparation: 'gifts', communion: 'communion', purification: 'purification', dismissal: 'dismissal' };

function escapeHtml(text) {
    return String(text).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
}

/**
 * Whether a part is said today: "on", "optional" or "off", plus the explanatory rules.
 */
export function statusOf(key, type, season) {
    const weekdayLike = type === 'weekday' || type === 'memorial';
    const sundayLike = type === 'sunday' || type === 'solemnity';
    const notes = [];
    let state = 'on';

    switch (key) {
        case 'gloria':
            if (weekdayLike) {
                state = 'off';
                notes.push('no_gloria_rank');
            } else if (type === 'sunday' && (season === 'advent' || season === 'lent')) {
                state = 'off';
                notes.push('no_gloria_season');
            }
            break;
        case 'second_reading':
            if (!sundayLike) {
                state = 'off';
                notes.push('second_reading');
            }
            break;
        case 'creed':
            if (!sundayLike) {
                state = 'off';
                notes.push('creed');
            }
            break;
        case 'universal_prayer':
            if (weekdayLike) {
                state = 'optional';
                notes.push('universal_weekday');
            }
            break;
        case 'homily':
            if (weekdayLike) {
                state = 'optional';
                notes.push('homily_weekday');
            }
            break;
        case 'acclamation':
            if (season === 'lent') notes.push('lent_alleluia');
            break;
        case 'penitential':
            if (type === 'sunday') notes.push('sprinkling');
            break;
        case 'dismissal':
            if (season === 'easter') notes.push('easter_dismissal');
            break;
        case 'announcements':
            state = 'optional';
            break;
        default:
    }
    return { state, notes };
}

class MassMap {
    constructor(root) {
        this.root = root;
        const data = JSON.parse(root.querySelector('[data-mass-data]').textContent);
        this.content = data.content;
        this.today = data.today;
        this.colors = data.colors;
        this.keys = Object.keys(this.content.steps);
        this.type = this.today.type;
        this.season = this.today.season;
        this.useTodayColor = true;
        this.current = null;
        this.timer = null;

        this.detail = root.querySelector('[data-mass-detail]');
        this.map = root.querySelector('[data-mass-map]');
        this.people = new MassPeople(this.map.querySelector('[data-mass-people]'), this.map.querySelector('[data-mass-people-label]'), {
            onPick: (role) => this.showPerson(role),
        });

        root.querySelectorAll('[data-mass-type]').forEach((b) => b.addEventListener('click', () => this.setDay(b.dataset.massType, this.season)));
        root.querySelectorAll('[data-mass-season]').forEach((b) => b.addEventListener('click', () => this.setDay(this.type, b.dataset.massSeason)));
        root.querySelector('[data-mass-today]').addEventListener('click', () => {
            this.useTodayColor = true;
            this.setDay(this.today.type, this.today.season, true);
        });
        root.querySelectorAll('[data-mass-step]').forEach((b) => b.addEventListener('click', () => {
            this.stop();
            this.select(b.dataset.massStep);
        }));
        root.querySelector('[data-mass-next]').addEventListener('click', () => {
            this.stop();
            this.move(1);
        });
        root.querySelector('[data-mass-prev]').addEventListener('click', () => {
            this.stop();
            this.move(-1);
        });
        root.querySelector('[data-mass-play]').addEventListener('click', () => (this.timer ? this.stop() : this.play()));
        // Arrow keys move between the parts while the map is on screen (not while typing).
        document.addEventListener('keydown', (event) => {
            if (event.defaultPrevented || event.altKey || event.ctrlKey || event.metaKey) return;
            if (event.target.closest?.('input, textarea, select, [contenteditable]')) return;
            if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') return;
            const rect = root.getBoundingClientRect();
            if (rect.bottom < 0 || rect.top > window.innerHeight) return;
            event.preventDefault();
            this.stop();
            this.move(event.key === 'ArrowRight' ? 1 : -1);
        });

        this.map.querySelectorAll('[data-place]').forEach((g) => {
            const open = () => this.showPlace(g.dataset.place);
            g.addEventListener('click', open);
            g.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    open();
                }
            });
        });

        this.detail.addEventListener('click', (event) => {
            const chip = event.target.closest('[data-chip]');
            if (!chip) return;
            const [kind, key] = chip.dataset.chip.split(':');
            const item = this.content[kind][key];
            const box = this.detail.querySelector('[data-chip-info]');
            box.classList.remove('hidden');
            box.innerHTML = `<p class="font-serif text-lg">${escapeHtml(item.title)}</p><p class="mt-1 font-serif leading-relaxed text-muted">${escapeHtml(item.body)}</p>${item.ref ? `<p class="mt-2 font-display text-[0.625rem] uppercase tracking-[0.2em] text-camel-strong">${item.ref_html ?? escapeHtml(item.ref)}</p>` : ''}`;
            if (kind === 'places') this.highlightPlaces([key]);
        });

        this.setDay(this.type, this.season, true);
        this.select(this.keys[0]);
    }

    colorKey() {
        if (this.useTodayColor) return this.today.color;
        if (this.type === 'solemnity' || this.type === 'feast') return 'white';
        return this.content.seasons[this.season].color;
    }

    setDay(type, season, fromToday = false) {
        if (!fromToday) this.useTodayColor = false;
        this.type = type;
        this.season = season;
        this.root.querySelectorAll('[data-mass-type]').forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.massType === type)));
        this.root.querySelectorAll('[data-mass-season]').forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.massSeason === season)));
        this.root.querySelector('[data-mass-day-body]').textContent = this.content.day_types[type].body;

        const color = this.colorKey();
        this.root.querySelector('[data-mass-color-swatch]').style.background = this.colors[color];
        // The altar frontal and the celebrant's token wear the colour of the day.
        this.map.style.setProperty('--mass-color', this.colors[color]);
        this.map.style.setProperty('--mass-ink', color === 'white' || color === 'rose' ? 'var(--af-ink)' : '#fff');
        this.root.querySelector('[data-mass-color-name]').textContent = this.content.colors.items[color]?.title ?? '';

        this.root.querySelectorAll('[data-mass-step]').forEach((button) => {
            const { state } = statusOf(button.dataset.massStep, type, season);
            const flag = button.querySelector('[data-mass-step-flag]');
            const title = button.querySelector('[data-mass-step-title]');
            flag.textContent = state === 'off' ? this.content.labels.omitted : state === 'optional' ? this.content.labels.optional : '';
            title.classList.toggle('line-through', state === 'off');
            button.classList.toggle('opacity-50', state === 'off');
        });
        if (this.current) this.select(this.current);
    }

    move(delta) {
        let i = this.keys.indexOf(this.current);
        do {
            i += delta;
        } while (i >= 0 && i < this.keys.length && statusOf(this.keys[i], this.type, this.season).state === 'off');
        if (i < 0 || i >= this.keys.length) return false;
        this.select(this.keys[i]);
        return true;
    }

    play() {
        const button = this.root.querySelector('[data-mass-play]');
        button.setAttribute('aria-pressed', 'true');
        button.textContent = button.dataset.labelStop;
        if (this.current === this.keys[this.keys.length - 1]) this.select(this.keys[0]);
        // Each part stays at least seven seconds, and until the people have finished moving.
        const next = (since) => {
            this.timer = setTimeout(() => {
                if (Date.now() - since < 7000 || (this.people.busy() && Date.now() - since < 45000)) return next(since);
                if (this.move(1)) next(Date.now());
                else this.stop();
            }, 500);
        };
        next(Date.now());
    }

    stop() {
        if (!this.timer) return;
        clearTimeout(this.timer);
        this.timer = null;
        const button = this.root.querySelector('[data-mass-play]');
        button.setAttribute('aria-pressed', 'false');
        button.textContent = button.dataset.labelPlay;
    }

    highlightPlaces(places) {
        this.map.querySelectorAll('[data-place]').forEach((g) => g.classList.toggle('is-active', places.includes(g.dataset.place)));
    }

    showPlace(key) {
        const place = this.content.places[key];
        const box = this.root.querySelector('[data-mass-place]');
        box.classList.remove('hidden');
        box.innerHTML = `<p class="devotion-label">${place.ref_html ?? escapeHtml(place.ref)}</p><p class="mt-1 font-serif text-xl">${escapeHtml(place.title)}</p><p class="mt-1 font-serif leading-relaxed text-muted">${escapeHtml(place.body)}</p>`;
        this.highlightPlaces([key]);
    }

    /** A person tapped on the plan: who they are and what they do. */
    showPerson(role) {
        const person = this.content.people[role];
        if (!person) return;
        const box = this.root.querySelector('[data-mass-place]');
        box.classList.remove('hidden');
        box.innerHTML = `${person.ref ? `<p class="devotion-label">${person.ref_html ?? escapeHtml(person.ref)}</p>` : ''}<p class="mt-1 font-serif text-xl">${escapeHtml(person.title)}</p><p class="mt-1 font-serif leading-relaxed text-muted">${escapeHtml(person.body)}</p>`;
    }

    select(key) {
        this.current = key;
        const step = this.content.steps[key];
        const labels = this.content.labels;
        const { state, notes } = statusOf(key, this.type, this.season);

        this.root.querySelectorAll('[data-mass-step]').forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.massStep === key)));
        // Keep the active step visible inside the (scrollable) timeline without moving the page.
        const active = this.root.querySelector(`[data-mass-step="${key}"]`);
        const nav = active?.closest('nav');
        if (nav && nav.scrollHeight > nav.clientHeight && active.offsetParent === nav) {
            nav.scrollTo({ top: active.offsetTop - nav.clientHeight / 2, behavior: 'smooth' });
        }

        // Map: places, route and the people of the rite, with the name of who is acting.
        this.highlightPlaces(step.where);
        this.map.querySelectorAll('[data-route]').forEach((r) => r.classList.toggle('hidden', r.dataset.route !== ROUTES[key]));
        const lead = step.who.find((r) => r !== 'assembly') ?? step.who[0];
        this.map.querySelector('[data-mass-people-label]').textContent = this.content.people[lead]?.title ?? '';
        if (this.peopleKey !== key) {
            this.peopleKey = key;
            this.people.play(key, { posture: step.posture, group: step.group, who: step.who, state });
        }
        this.root.querySelector('[data-mass-place]').classList.add('hidden');

        const group = this.content.groups[step.group];
        const chips = (kind, list) => list.map((k) => `<button type="button" class="chip" data-chip="${kind}:${k}">${escapeHtml(this.content[kind][k].title)}</button>`).join(' ');
        const stateBadge = state === 'off'
            ? `<p class="mt-4 border border-crimson/40 bg-crimson/5 px-4 py-2 font-serif text-crimson">${escapeHtml(labels.omitted)}</p>`
            : state === 'optional' ? `<p class="mt-4 border border-line bg-sand/50 px-4 py-2 font-serif italic">${escapeHtml(labels.optional)}</p>` : '';
        const ruleNotes = notes.map((n) => `<li class="flex gap-2"><span class="text-camel">✠</span><span>${escapeHtml(this.content.rules[n])}</span></li>`).join('');

        this.detail.innerHTML = `
            <p class="devotion-label">${escapeHtml(group.title)}</p>
            <h2 class="mt-2 font-serif text-3xl">${escapeHtml(step.title)}</h2>
            <p class="mt-2 inline-flex items-center gap-2 font-display text-[0.6rem] uppercase tracking-[0.2em] text-muted">${escapeHtml(labels.posture)}: <span class="text-ink">${escapeHtml(this.content.postures[step.posture])}</span></p>
            ${stateBadge}
            ${ruleNotes ? `<ul class="mt-4 space-y-2 font-serif italic text-muted">${ruleNotes}</ul>` : ''}
            <p class="devotion-label mt-6">${escapeHtml(labels.what)}</p>
            <p class="mt-2 font-serif text-lg leading-relaxed">${escapeHtml(step.what)}</p>
            <p class="devotion-label mt-6">${escapeHtml(labels.words)}</p>
            <blockquote class="prayer-text mt-2 border-l-2 border-camel bg-sand/30 px-4 py-3 text-base">${escapeHtml(step.words)}</blockquote>
            <p class="devotion-label mt-6">${escapeHtml(labels.who)}</p>
            <div class="mt-2 flex flex-wrap gap-2">${chips('people', step.who)}</div>
            <p class="devotion-label mt-5">${escapeHtml(labels.where)}</p>
            <div class="mt-2 flex flex-wrap gap-2">${chips('places', step.where)}</div>
            ${step.objects.length ? `<p class="devotion-label mt-5">${escapeHtml(labels.objects)}</p><div class="mt-2 flex flex-wrap gap-2">${chips('objects', step.objects)}</div>` : ''}
            <div data-chip-info class="mt-4 hidden border border-line bg-sand/40 p-4"></div>
            <p class="devotion-label mt-6">${escapeHtml(labels.why)}</p>
            <p class="mt-2 font-serif text-lg leading-relaxed">${escapeHtml(step.why)}</p>
            <p class="mt-5 font-display text-[0.6rem] uppercase tracking-[0.2em] text-camel-strong">${step.ref_html ?? escapeHtml(step.ref)}</p>
        `;
    }
}

function mount() {
    document.querySelectorAll('[data-mass]').forEach((root) => {
        if (root.dataset.mounted) return;
        root.dataset.mounted = '1';
        root.massMap = new MassMap(root);
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mount);
} else {
    mount();
}
