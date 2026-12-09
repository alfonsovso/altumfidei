/**
 * Animated sign of the cross (SVG). The hand of the figure travels to each point while the
 * words light up; large crosses leave a golden trace, small ones are traced with the thumb.
 * Every movement follows a minimum-jerk profile (it starts and stops softly, like a real arm)
 * along a slight arc away from the body. The arm bends at the elbow (two-bone inverse
 * kinematics), the hand turns with the forearm and the head bows a little as the hand comes near.
 */
import { drawHand } from './hands.js';

const SVG_NS = 'http://www.w3.org/2000/svg';

/** Points on the figure, as seen facing it (its left shoulder is on the viewer's right). */
const POINTS = {
    forehead: { x: 200, y: 80 },
    mouth: { x: 200, y: 138 },
    chest: { x: 200, y: 268 },
    left: { x: 284, y: 226 },
    right: { x: 116, y: 226 },
    hands: { x: 200, y: 345 },
    kiss: { x: 200, y: 140 },
    font: { x: 100, y: 388 },
};

/** Steps traced as small thumb crosses, per form. */
const SMALL_CROSSES = { persignarse: [0, 1, 2], gospel: [0, 1, 2] };
const HAND_SHAPE = { latin: 'open', holy_water: 'open', persignarse: 'thumb', gospel: 'thumb', eastern: 'three' };

function el(name, attrs = {}) {
    const node = document.createElementNS(SVG_NS, name);
    Object.entries(attrs).forEach(([key, value]) => node.setAttribute(key, value));
    return node;
}

/** Arm segments (shoulder→elbow, elbow→wrist) and where the hand touches, per shape. */
const UPPER_ARM_REST = 118;
const FOREARM = 110;
const WRIST = 22;
const HAND_SCALE = 1.45;
const TIP = { open: { x: 5, y: -25 }, thumb: { x: 8, y: -12 }, three: { x: 3, y: -11 } };
/** The open hand is turned a little as it touches the body, so it is seen narrower. */
const TURN = { open: 0.8, thumb: 1, three: 1 };

const clamp = (v, lo, hi) => Math.min(hi, Math.max(lo, v));
const smooth = (k) => k * k * (3 - 2 * k);

class CrossAnimation {
    constructor(root) {
        this.root = root;
        const data = JSON.parse(root.querySelector('[data-cross-data]').textContent);
        this.forms = data.forms;
        this.points = data.points;
        this.svg = root.querySelector('[data-cross-svg]');
        this.hand = this.svg.querySelector('[data-cross-hand]');
        this.arm = this.svg.querySelector('[data-cross-arm]');
        this.sleeve = this.svg.querySelector('[data-cross-sleeve]');
        this.crease = this.svg.querySelector('[data-cross-crease]');
        this.cuff = this.svg.querySelector('[data-cross-cuff]');
        this.wrist = [this.svg.querySelector('[data-cross-wrist-edge]'), this.svg.querySelector('[data-cross-wrist]')];
        this.head = this.svg.querySelector('[data-cross-head]');
        this.mouth = this.svg.querySelector('[data-cross-mouth]');
        this.ripple = this.svg.querySelector('[data-cross-ripple]');
        this.trail = this.svg.querySelector('[data-cross-trail]');
        this.targets = this.svg.querySelector('[data-cross-targets]');
        this.font = this.svg.querySelector('[data-cross-font]');
        this.mirror = true;
        this.slow = false;
        this.paused = false;
        this.token = 0;
        this.formKey = Object.keys(this.forms)[0];
        this.kissing = false;
        this.position = this.rest();
        this.tip = { ...this.position };

        root.querySelectorAll('[data-cross-form]').forEach((button) => {
            button.addEventListener('click', () => {
                root.querySelectorAll('[data-cross-form]').forEach((b) => b.setAttribute('aria-pressed', String(b === button)));
                this.formKey = button.dataset.crossForm;
                this.start();
            });
        });
        const play = root.querySelector('[data-cross-play]');
        play.addEventListener('click', () => {
            this.paused = !this.paused;
            play.setAttribute('aria-pressed', String(!this.paused));
            play.textContent = this.paused ? play.dataset.labelPlay : play.dataset.labelPause;
        });
        root.querySelector('[data-cross-replay]').addEventListener('click', () => this.start());
        const slow = root.querySelector('[data-cross-slow]');
        slow.addEventListener('click', () => {
            this.slow = !this.slow;
            slow.setAttribute('aria-pressed', String(this.slow));
        });
        const mirror = root.querySelector('[data-cross-mirror]');
        mirror.addEventListener('click', () => {
            this.mirror = !this.mirror;
            mirror.setAttribute('aria-pressed', String(this.mirror));
            this.start();
        });

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) this.slow = true;
        this.start();
    }

    /** Point coordinates, flipped when the figure is a mirror image of the viewer. */
    at(key) {
        const p = POINTS[key];
        return this.mirror ? { x: 400 - p.x, y: p.y } : { ...p };
    }

    shoulder() {
        return this.mirror ? { x: 322, y: 236 } : { x: 78, y: 236 };
    }

    /** At rest the hand lies on the body, below the chest. */
    rest() {
        return this.mirror ? { x: 258, y: 378 } : { x: 142, y: 378 };
    }

    shape() {
        return HAND_SHAPE[this.formKey] || 'open';
    }

    /**
     * Elbow of a two-bone arm from the shoulder to the wrist; it always bends downwards. When the
     * hand rises to the face the upper arm points towards the viewer, so it is seen shorter
     * (foreshortened): the elbow then stays low and out to the side, as in a real sign of the cross.
     */
    elbow(s, w) {
        const dx = w.x - s.x;
        const dy = w.y - s.y;
        const UPPER_ARM = UPPER_ARM_REST - 48 * smooth(clamp((s.y - w.y) / 120, 0, 1));
        const d = clamp(Math.hypot(dx, dy), Math.abs(UPPER_ARM - FOREARM) + 1, UPPER_ARM + FOREARM - 1);
        const ux = dx / (Math.hypot(dx, dy) || 1);
        const uy = dy / (Math.hypot(dx, dy) || 1);
        const a = (UPPER_ARM ** 2 - FOREARM ** 2 + d * d) / (2 * d);
        const h = Math.sqrt(Math.max(0, UPPER_ARM ** 2 - a * a));
        const base = { x: s.x + ux * a, y: s.y + uy * a };
        const one = { x: base.x - uy * h, y: base.y + ux * h };
        const two = { x: base.x + uy * h, y: base.y - ux * h };
        return one.y > two.y ? one : two;
    }

    /** Places the touching point of the hand at (x, y) and poses the arm and the head. */
    placeHand({ x, y }) {
        this.position = { x, y };
        const flip = this.mirror ? 1 : -1;
        const tip = TIP[this.shape()];
        const s = this.shoulder();
        const turn = TURN[this.shape()] ?? 1;
        const lx = tip.x * flip * HAND_SCALE * turn;
        const ly = (tip.y - WRIST) * HAND_SCALE;

        // The hand turns with the forearm (softened, so the fingers stay mostly upright) and the
        // wrist is placed so that the fingertips land exactly on the point: a few fixed-point steps.
        let tilt = this.tilt ?? 0;
        let wrist;
        let e;
        for (let i = 0; i < 4; i++) {
            const r = (tilt * Math.PI) / 180;
            wrist = { x: x - (lx * Math.cos(r) - ly * Math.sin(r)), y: y - (lx * Math.sin(r) + ly * Math.cos(r)) };
            e = this.elbow(s, wrist);
            let angle = (Math.atan2(wrist.y - e.y, wrist.x - e.x) * 180) / Math.PI + 90;
            if (angle > 180) angle -= 360;
            tilt = clamp(angle * 0.55, -40, 40);
        }
        this.tilt = tilt;
        this.tip = { x, y };
        const fx = wrist.x - e.x;
        const fy = wrist.y - e.y;
        const fl = Math.hypot(fx, fy) || 1;
        this.hand.setAttribute('transform', `translate(${wrist.x} ${wrist.y}) rotate(${tilt}) scale(${flip * HAND_SCALE * turn} ${HAND_SCALE}) translate(0 ${-WRIST})`);

        // Sleeve from the shoulder through the elbow, a cuff, and the bare wrist up to the palm.
        const cuff = { x: wrist.x - (fx / fl) * 16, y: wrist.y - (fy / fl) * 16 };
        const palm = { x: wrist.x + (fx / fl) * 2, y: wrist.y + (fy / fl) * 2 };
        this.wrist.forEach((line) => Object.entries({ x1: cuff.x, y1: cuff.y, x2: palm.x, y2: palm.y }).forEach(([k, v]) => line.setAttribute(k, v)));
        const d = `M${s.x} ${s.y} L${e.x} ${e.y} L${cuff.x} ${cuff.y}`;
        this.arm.setAttribute('d', d);
        this.sleeve.setAttribute('d', d);
        const ul = Math.hypot(e.x - s.x, e.y - s.y) || 1;
        this.crease.setAttribute('d', `M${e.x - ((e.x - s.x) / ul) * 16} ${e.y - ((e.y - s.y) / ul) * 16} Q${e.x} ${e.y} ${e.x + (fx / fl) * 16} ${e.y + (fy / fl) * 16}`);
        const px = (-fy / fl) * 13;
        const py = (fx / fl) * 13;
        Object.entries({ x1: cuff.x + px, y1: cuff.y + py, x2: cuff.x - px, y2: cuff.y - py }).forEach(([k, v]) => this.cuff.setAttribute(k, v));

        // The head bows a little towards the hand when it comes near the face.
        const near = smooth(clamp(1 - (Math.hypot(this.tip.x - 200, this.tip.y - 115) - 25) / 120, 0, 1));
        this.head.setAttribute('transform', `translate(0 ${near * 4}) rotate(${near * 3 * -flip} 200 168)`);
        const pucker = this.kissing ? near : 0;
        const w = 18 - pucker * 9;
        this.mouth.setAttribute('d', `M${200 - w / 2} ${141 + pucker} q${w / 2} ${5 - pucker * 2} ${w} 0`);
    }

    duration(base) {
        return base * (this.slow ? 1.9 : 1);
    }

    /** Promise-based tween that honours pause and cancellation. */
    tween(ms, update) {
        const token = this.token;
        return new Promise((resolve, reject) => {
            let elapsed = 0;
            let last = performance.now();
            const tick = (now) => {
                if (token !== this.token) return reject(new Error('cancelled'));
                if (!this.paused) elapsed += now - last;
                last = now;
                const t = Math.min(1, elapsed / ms);
                update(t * t * t * (10 - 15 * t + 6 * t * t));
                if (t < 1) requestAnimationFrame(tick);
                else resolve();
            };
            requestAnimationFrame(tick);
        });
    }

    wait(ms) {
        return this.tween(ms, () => {});
    }

    async moveTo(target, trace = false) {
        const from = { ...this.position };
        // A traced stroke: a soft golden glow under a bright core, drawn where the fingers are.
        const start = { ...this.tip };
        const lines = trace
            ? [
                el('line', { x1: start.x, y1: start.y, x2: start.x, y2: start.y, stroke: 'var(--af-accent)', 'stroke-width': 9, opacity: 0.35, filter: 'url(#cross-glow)' }),
                el('line', { x1: start.x, y1: start.y, x2: start.x, y2: start.y, stroke: 'var(--af-accent)', 'stroke-width': 3.5 }),
            ]
            : [];
        this.trail.append(...lines);
        // Free movements bow outwards a little; traced strokes go straight.
        const distance = Math.hypot(target.x - from.x, target.y - from.y);
        const arc = trace ? 0 : Math.min(18, distance * 0.12);
        await this.tween(this.duration(trace ? 850 : 650), (k) => {
            const bow = Math.sin(Math.PI * k) * arc;
            const p = { x: from.x + (target.x - from.x) * k + (this.mirror ? bow : -bow) * 0.4, y: from.y + (target.y - from.y) * k - bow };
            this.placeHand(p);
            lines.forEach((line) => {
                line.setAttribute('x2', this.tip.x);
                line.setAttribute('y2', this.tip.y);
            });
        });
    }

    async smallCross(center) {
        const up = { x: center.x, y: center.y - 13 };
        const down = { x: center.x, y: center.y + 13 };
        const leftP = { x: center.x - 11, y: center.y - 2 };
        const rightP = { x: center.x + 11, y: center.y - 2 };
        await this.moveTo(up);
        await this.moveTo(down, true);
        await this.moveTo(leftP);
        await this.moveTo(rightP, true);
    }

    renderForm() {
        const form = this.forms[this.formKey];
        this.root.querySelector('[data-cross-subtitle]').textContent = form.subtitle;
        this.root.querySelector('[data-cross-hand-text]').textContent = form.hand;
        this.root.querySelector('[data-cross-when]').textContent = form.when;
        this.root.querySelector('[data-cross-note]').textContent = '';
        drawHand(this.hand, this.shape());
        const big = el('g', { transform: 'scale(1.5) translate(-1 1)' });
        drawHand(big, this.shape());
        this.root.querySelector('[data-cross-hand-big]').replaceChildren(big);

        const list = this.root.querySelector('[data-cross-steps]');
        list.replaceChildren();
        form.steps.forEach((step, i) => {
            const li = document.createElement('li');
            li.className = 'flex items-baseline gap-4 border-l-2 border-transparent pl-4 transition-colors duration-500';
            li.innerHTML = `<span class="font-display text-xs text-camel w-6 shrink-0"></span><span class="font-serif text-2xl leading-snug"></span><span class="ml-auto shrink-0 font-display text-[0.625rem] uppercase tracking-[0.18em] text-muted"></span>`;
            li.children[0].textContent = String(i + 1);
            li.children[1].textContent = step.words;
            li.children[2].textContent = this.points[step.point] ?? '';
            list.append(li);
        });

        this.font.classList.toggle('hidden', this.formKey !== 'holy_water');
        this.font.setAttribute('transform', this.mirror ? '' : 'translate(400 0) scale(-1 1)'); // beside the moving hand

        this.targets.replaceChildren();
        const used = new Set(form.steps.map((s) => s.point).filter((p) => p !== 'hands' && p !== 'kiss'));
        used.forEach((key) => {
            const p = this.at(key);
            const g = el('g', { 'data-point': key, class: 'cross-target' });
            g.append(el('circle', { class: 'ring', cx: p.x, cy: p.y, r: 5, fill: 'none', stroke: 'var(--af-accent)', 'stroke-width': 1.5 }));
            g.append(el('circle', { class: 'dot', cx: p.x, cy: p.y, r: 5, fill: 'none', stroke: 'var(--af-accent)', 'stroke-width': 1.5, 'stroke-dasharray': '2 2' }));
            this.targets.append(g);
        });
    }

    highlight(index) {
        const form = this.forms[this.formKey];
        this.root.querySelectorAll('[data-cross-steps] li').forEach((li, i) => {
            const on = i === index;
            li.classList.toggle('border-camel', on);
            li.classList.toggle('text-camel-strong', on);
            li.classList.toggle('opacity-50', index >= 0 && i > index);
        });
        const note = index >= 0 ? form.steps[index].note : '';
        if (note) this.root.querySelector('[data-cross-note]').textContent = note;
        this.kissing = index >= 0 && form.steps[index].point === 'kiss';
        this.targets.querySelectorAll('[data-point]').forEach((g) => {
            const on = index >= 0 && g.dataset.point === form.steps[index].point;
            g.classList.toggle('is-on', on);
            g.querySelector('.dot').setAttribute('fill', on ? 'var(--af-accent)' : 'none');
        });
    }

    /** Rings on the water where the fingers dipped (runs alongside the next steps). */
    splash() {
        this.tween(this.duration(1100), (k) => {
            this.ripple.setAttribute('rx', 4 + k * 40);
            this.ripple.setAttribute('ry', 1 + k * 5);
            this.ripple.setAttribute('opacity', String(0.9 * (1 - k)));
        }).catch(() => {});
    }

    async start() {
        this.token += 1;
        this.trail.replaceChildren();
        this.renderForm();
        this.placeHand(this.rest());
        this.highlight(-1);
        try {
            await this.run();
        } catch {
            // A newer animation took over.
        }
    }

    async run() {
        const form = this.forms[this.formKey];
        const small = SMALL_CROSSES[this.formKey] || [];
        for (;;) {
            await this.wait(this.duration(500));
            let previous = null;
            for (let i = 0; i < form.steps.length; i++) {
                const step = form.steps[i];
                this.highlight(i);
                const key = this.formKey === 'holy_water' && i === 0 ? 'font' : step.point;
                const target = this.at(key);
                if (small.includes(i)) {
                    await this.smallCross(target);
                } else {
                    const pair = `${previous}>${step.point}`;
                    const trace = ['forehead>chest', 'left>right', 'right>left'].includes(pair);
                    await this.moveTo(target, trace);
                }
                if (key === 'font') this.splash();
                await this.wait(this.duration(step.note ? 900 : 450));
                previous = step.point;
            }
            await this.wait(this.duration(1800));
            await this.moveTo(this.rest());
            await this.tween(600, (k) => this.trail.setAttribute('opacity', String(1 - k)));
            this.trail.replaceChildren();
            this.trail.setAttribute('opacity', '1');
            this.highlight(-1);
        }
    }
}

function mount() {
    document.querySelectorAll('[data-cross]').forEach((root) => {
        if (root.dataset.mounted) return;
        root.dataset.mounted = '1';
        root.crossAnimation = new CrossAnimation(root);
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mount);
} else {
    mount();
}
