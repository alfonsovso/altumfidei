/**
 * The people of the Mass on the plan of the church, seen from above: the priest in a chasuble of
 * the colour of the day, the deacon, the servers, the lector, the choir, the ushers and a
 * congregation of (mostly elderly) faithful in the pews. For every part of the Mass each one
 * walks to their place, avoiding altar, ambo and pews, and takes the posture of that moment
 * (standing, sitting, kneeling), with the gestures and the objects of the rite.
 *
 * Local frame of a figure: it faces up (-y), its right hand is on +x. Angles: 0 = towards the
 * altar (north), 90 = east, 180 = towards the people, 270 = west.
 */
const NS = 'http://www.w3.org/2000/svg';
const SPEED = 46;
const TURN_RATE = 320;

/* ---------- The plan: places, pews and obstacles ---------- */

const PEW_LEFT = [62, 182];
const PEW_RIGHT = [238, 358];
const ROWS_LEFT = Array.from({ length: 15 }, (_, i) => 254 + i * 22);
const ROWS_RIGHT = ROWS_LEFT.filter((y) => y >= 318);
const SEATS_LEFT = [72, 92, 112, 132, 152, 172];
const SEATS_RIGHT = [248, 268, 288, 308, 328, 348];

const P = {
    chair: [210, 74], chairUp: [210, 93], dSeat: [180, 76], dUp: [180, 93],
    altar: [210, 104], altarD: [184, 104], altarFront: [210, 160],
    ambo: [112, 158], candleL: [88, 170], candleR: [138, 170],
    seat1: [306, 160], seat2: [330, 160], kneel1: [190, 170], kneel2: [230, 170],
    tabernacle: [120, 132], credence: [323, 166], lavabo: [272, 128],
    station1: [194, 238], station2: [226, 238], receive1: [194, 251], receive2: [226, 251],
    door: [210, 630], usher1: [186, 612], usher2: [234, 612],
    choir: [[304, 280], [324, 290], [344, 280]],
};
const ALTAR_POINT = { x: 210, y: 130 };
const AMBO_POINT = { x: 112, y: 182 };

const grow = ([x1, y1, x2, y2], m = 4) => [x1 - m, y1 - m, x2 + m, y2 + m];
const OBSTACLES = [
    [160, 112, 260, 150], [104, 96, 136, 122], [98, 168, 126, 194], [194, 60, 226, 88],
    [304, 176, 342, 192], [292, 246, 358, 302], [64, 578, 104, 618],
    ...ROWS_LEFT.map((y) => [PEW_LEFT[0], y, PEW_LEFT[1], y + 9]),
    ...ROWS_RIGHT.map((y) => [PEW_RIGHT[0], y, PEW_RIGHT[1], y + 9]),
].map((r) => grow(r));

const NODES = [
    [146, 98], [146, 160], [146, 206], [274, 98], [274, 160], [274, 212], [210, 162], [100, 212], [330, 212],
    [57, 246], [120, 246], [189, 246], [210, 246], [231, 246], [231, 310], [367, 310],
    [57, 600], [367, 600], [57, 624], [367, 624], [189, 600], [231, 600], [210, 624], [120, 624], [300, 624],
].map(([x, y]) => ({ x, y }));

const inside = (p, r) => p.x > r[0] && p.x < r[2] && p.y > r[1] && p.y < r[3];

/** Whether the segment a→b crosses the rectangle (Liang–Barsky). */
function crosses(a, b, r) {
    const dx = b.x - a.x;
    const dy = b.y - a.y;
    const p = [-dx, dx, -dy, dy];
    const q = [a.x - r[0], r[2] - a.x, a.y - r[1], r[3] - a.y];
    let t0 = 0;
    let t1 = 1;
    for (let i = 0; i < 4; i++) {
        if (p[i] === 0) {
            if (q[i] < 0) return false;
        } else {
            const t = q[i] / p[i];
            if (p[i] < 0) t0 = Math.max(t0, t);
            else t1 = Math.min(t1, t);
            if (t0 > t1) return false;
        }
    }
    return true;
}

const clear = (a, b) => OBSTACLES.every((r) => inside(a, r) || inside(b, r) || !crosses(a, b, r));
const dist = (a, b) => Math.hypot(b.x - a.x, b.y - a.y);

/** The ends of the row a point in a pew opens onto (aisle side and wall side). */
function rowExits(p) {
    const inRow = (rows) => rows.find((y) => p.y > y - 9 && p.y <= y + 13);
    if (p.x > PEW_LEFT[0] - 3 && p.x < PEW_LEFT[1] + 3) {
        const y = inRow(ROWS_LEFT);
        if (y !== undefined) return [{ x: 189, y: y - 6.5 }, { x: 57, y: y - 6.5 }];
    }
    if (p.x > PEW_RIGHT[0] - 3 && p.x < PEW_RIGHT[1] + 3) {
        const y = inRow(ROWS_RIGHT);
        if (y !== undefined) return [{ x: 231, y: y - 6.5 }, { x: 367, y: y - 6.5 }];
    }
    return [];
}

/** Shortest walk from a to b around the furniture (Dijkstra over a few corridor points). */
function route(a, b) {
    const exitsA = rowExits(a);
    const exitsB = rowExits(b);
    if (clear(a, b) && !exitsA.length && !exitsB.length) return [b];
    // Inside the same row: straight along it.
    if (exitsA.length && exitsB.length && exitsA[0].y === exitsB[0].y && exitsA[0].x === exitsB[0].x) return [b];
    const nodes = [a, b, ...NODES, ...exitsA, ...exitsB];
    const n = nodes.length;
    const cost = Array(n).fill(Infinity);
    const prev = Array(n).fill(-1);
    const done = Array(n).fill(false);
    cost[0] = 0;
    for (;;) {
        let u = -1;
        for (let i = 0; i < n; i++) if (!done[i] && (u < 0 || cost[i] < cost[u])) u = i;
        if (u < 0 || cost[u] === Infinity) break;
        if (u === 1) break;
        done[u] = true;
        for (let v = 0; v < n; v++) {
            if (done[v] || v === u) continue;
            const pewLeg = (u === 0 && exitsA.includes(nodes[v])) || (v === 1 && exitsB.includes(nodes[u]));
            if (!pewLeg && !clear(nodes[u], nodes[v])) continue;
            const c = cost[u] + dist(nodes[u], nodes[v]);
            if (c < cost[v]) {
                cost[v] = c;
                prev[v] = u;
            }
        }
    }
    if (prev[1] < 0) return [b];
    const path = [];
    for (let v = 1; v > 0; v = prev[v]) path.unshift(nodes[v]);
    return path;
}

/* ---------- Drawing ---------- */

function rng(seed) {
    let s = seed;
    return () => {
        s = (s + 0x6d2b79f5) | 0;
        let t = Math.imul(s ^ (s >>> 15), 1 | s);
        t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
        return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
    };
}

const SKINS = ['#efd3b8', '#e6c19f', '#d7a983', '#c08d68', '#a3714f', '#8a5d40'];
const COATS = ['#6b4f3f', '#3e4a5e', '#7a6a4f', '#5c6b52', '#7d3d3d', '#8a7f73', '#a68a64', '#4b5563', '#9c6b5a', '#5a4a6b', '#b9a88c', '#2f3b4a'];
const OLD_HAIR = ['#efede8', '#d9d5cd', '#bdb8af', '#9d988f'];
const YOUNG_HAIR = ['#3b2c24', '#5a3e2c', '#2a2422', '#7a5434'];
const GOLD = '#c9a24a';
const GOLD_DARK = '#8a6a24';

const HANDS = {
    rest: [[-6.3, -1.4], [6.3, -1.4]],
    pray: [[-0.85, -6.3], [0.85, -6.3]],
    receive: [[-1.3, -6.9], [1.3, -6.9]],
    orans: [[-10.6, -4.4], [10.6, -4.4]],
    open: [[-8.4, -6.6], [8.4, -6.6]],
    hold: [[-2.4, -6.7], [2.4, -6.7]],
    raise: [[-1.7, -8.9], [1.7, -8.9]],
    extend: [[-2.6, -8.8], [2.6, -8.8]],
    lap: [[-2.8, -7.4], [2.8, -7.4]],
    bless: [[-1.2, -5.2], [4.8, -9.8]],
    peace: [[-6.3, -1.4], [1.8, -10]],
};

const PROPS = {
    book: () => `<rect x="-2.7" y="-10.9" width="5.4" height="4.1" rx="0.4" fill="#7a2430" stroke="${GOLD}" stroke-width="0.5"/><path d="M0 -10.8 v3.9" stroke="${GOLD}" stroke-width="0.4"/>`,
    songbook: () => `<rect x="-2.4" y="-10.4" width="4.8" height="3.4" rx="0.3" fill="#f3ecdc" stroke="#7a6a4f" stroke-width="0.4"/><path d="M0 -10.3 v3.2" stroke="#7a6a4f" stroke-width="0.3"/>`,
    gospel: () => `<rect x="-3.1" y="-12.6" width="6.2" height="5" rx="0.5" fill="#dcb85e" stroke="${GOLD_DARK}" stroke-width="0.5"/><path d="M0 -11.8 v3.4 M-1.3 -10.4 h2.6" stroke="${GOLD_DARK}" stroke-width="0.55"/>`,
    candle: () => `<circle cy="-8.7" r="4.4" fill="url(#mass-flame)" class="mass-flame"/><circle cy="-8.7" r="1.35" fill="#f4ead0" stroke="${GOLD}" stroke-width="0.4"/><circle cy="-8.7" r="0.6" fill="#f0a020"/>`,
    cross: () => `<path d="M0 -6 V-16 M-2.7 -13.4 h5.4" stroke="${GOLD}" stroke-width="1.2" stroke-linecap="round"/><circle cy="-16" r="0.8" fill="${GOLD}"/>`,
    bread: () => `<circle cy="-8.5" r="2.3" fill="${GOLD}"/><circle cy="-8.5" r="1.6" fill="#f6ecd2"/>`,
    wine: () => `<circle cx="-1.3" cy="-8.5" r="1.25" fill="#eef3f4" stroke="#9aa5a8" stroke-width="0.3"/><circle cx="1.3" cy="-8.5" r="1.25" fill="#8a2232" stroke="#5b1520" stroke-width="0.3"/>`,
    basket: () => `<ellipse cy="-8.8" rx="3.5" ry="2.5" fill="#a07a4a" stroke="#6d4f2c" stroke-width="0.5"/><ellipse cy="-8.8" rx="2.2" ry="1.4" fill="#6d4f2c"/>`,
    host: () => `<circle cy="-10.6" r="5" fill="url(#mass-flame)" opacity="0.9"/><circle cy="-10.6" r="2.2" fill="#fffdf5" stroke="${GOLD}" stroke-width="0.45"/><path d="M0 -11.8 v2.4 M-1.2 -10.6 h2.4" stroke="${GOLD}" stroke-width="0.3"/>`,
    chalice: () => `<circle cy="-10.6" r="5" fill="url(#mass-flame)" opacity="0.7"/><circle cy="-10.6" r="2.2" fill="#dcb85e" stroke="${GOLD_DARK}" stroke-width="0.45"/><circle cy="-10.6" r="1.25" fill="#7a2232"/>`,
    doxology: () => `<circle cy="-10.8" r="6" fill="url(#mass-flame)" opacity="0.9"/><circle cy="-9.4" r="2" fill="#dcb85e" stroke="${GOLD_DARK}" stroke-width="0.4"/><circle cy="-9.4" r="1.1" fill="#7a2232"/><circle cy="-12.6" r="1.9" fill="#fffdf5" stroke="${GOLD}" stroke-width="0.4"/>`,
    ciborium: () => `<circle cy="-8.7" r="2.5" fill="#dcb85e" stroke="${GOLD_DARK}" stroke-width="0.45"/><circle cy="-8.7" r="1.4" fill="none" stroke="${GOLD_DARK}" stroke-width="0.35"/><circle cy="-8.7" r="0.6" fill="${GOLD_DARK}"/>`,
    bell: () => `<circle cy="-8.5" r="1.7" fill="#dcb85e" stroke="${GOLD_DARK}" stroke-width="0.4"/><path class="mass-ring" d="M-3.6 -11.4 a5 5 0 0 1 7.2 0 M-5 -13 a7 7 0 0 1 10 0" fill="none" stroke="${GOLD}" stroke-width="0.6" stroke-linecap="round"/>`,
};

/** Hair, veil or cap seen from above (the face is towards -y). */
function hair(look) {
    const h = look.hair;
    switch (look.head) {
        case 'bald':
            return `<path d="M-3.05 0.3 A3.1 3.1 0 0 0 3.05 0.3" fill="none" stroke="${h}" stroke-width="1.5"/><circle cx="-0.9" cy="-0.9" r="0.9" fill="#fff" opacity="0.35"/>`;
        case 'bun':
            return `<circle cy="0.7" r="3" fill="${h}"/><circle cy="3.7" r="1.5" fill="${h}" stroke="rgba(0,0,0,.15)" stroke-width="0.3"/>`;
        case 'veil':
            return `<path d="M-3.6 0.8 Q0 8.4 3.6 0.8 Z" fill="#2b2a30" opacity="0.9"/><circle cy="0.5" r="3.7" fill="#2b2a30" stroke="#77737d" stroke-width="0.5" stroke-dasharray="0.7 0.6" opacity="0.94"/>`;
        case 'scarf':
            return `<circle cy="0.4" r="3.55" fill="${look.scarf}" stroke="rgba(0,0,0,.2)" stroke-width="0.35"/><circle cy="3.8" r="1.1" fill="${look.scarf}"/>`;
        case 'cap':
            return `<circle cy="0.3" r="3.55" fill="${look.scarf}" stroke="rgba(0,0,0,.25)" stroke-width="0.35"/><circle cy="0.3" r="0.6" fill="rgba(0,0,0,.35)"/>`;
        case 'tonsure':
            return `<circle cy="0.6" r="3" fill="${h}"/><circle cy="0.4" r="1.4" fill="${look.skin}"/>`;
        default:
            return `<circle cy="0.65" r="3.02" fill="${h}"/>`;
    }
}

function body(look) {
    const stroke = 'stroke="rgba(30,20,15,.35)" stroke-width="0.5"';
    switch (look.dress) {
        case 'chasuble':
            return `<path d="M-8.7 1.4 C-8.9 -2.8 -4.7 -4.8 0 -4.8 C4.7 -4.8 8.9 -2.8 8.7 1.4 C8.5 5.3 4.5 6.6 0 6.6 C-4.5 6.6 -8.5 5.3 -8.7 1.4Z" fill="var(--mass-color, #e9e2cf)" ${stroke}/><rect x="-1.3" y="-4.7" width="2.6" height="11.2" fill="${GOLD}" opacity="0.9"/>`;
        case 'dalmatic':
            return `<path d="M-8 -2.2 Q-8 -4.4 -4 -4.4 H4 Q8 -4.4 8 -2.2 V3.6 Q8 5.7 4 5.7 H-4 Q-8 5.7 -8 3.6Z" fill="var(--mass-color, #e9e2cf)" ${stroke}/><path d="M-3.6 -4.3 V5.6 M3.6 -4.3 V5.6" stroke="${GOLD}" stroke-width="0.7"/><path d="M-5.6 -3.2 L5.4 4.4" stroke="${GOLD}" stroke-width="1.1" opacity="0.9"/>`;
        case 'alb':
            return `<path d="M-6.4 0.8 C-6.6 -2.6 -3.4 -3.9 0 -3.9 C3.4 -3.9 6.6 -2.6 6.4 0.8 C6.2 3.7 3.2 4.8 0 4.8 C-3.2 4.8 -6.2 3.7 -6.4 0.8Z" fill="#f7f4ec" stroke="#c9bfa8" stroke-width="0.5"/><path d="M-5.6 2 Q0 3.6 5.6 2" fill="none" stroke="#c2b38d" stroke-width="0.6"/>`;
        case 'robe':
            return `<path d="M-6.4 0.8 C-6.6 -2.6 -3.4 -3.9 0 -3.9 C3.4 -3.9 6.6 -2.6 6.4 0.8 C6.2 3.7 3.2 4.8 0 4.8 C-3.2 4.8 -6.2 3.7 -6.4 0.8Z" fill="${look.coat}" ${stroke}/><ellipse cy="-0.4" rx="4.4" ry="2.9" fill="#f7f4ec"/>`;
        default:
            return `<path d="M-6.4 0.8 C-6.6 -2.6 -3.4 -3.9 0 -3.9 C3.4 -3.9 6.6 -2.6 6.4 0.8 C6.2 3.7 3.2 4.8 0 4.8 C-3.2 4.8 -6.2 3.7 -6.4 0.8Z" fill="${look.coat}" ${stroke}/><path d="M-2.4 -3.6 L0 -1.6 L2.4 -3.6" fill="none" stroke="rgba(0,0,0,.25)" stroke-width="0.5"/>`;
    }
}

function sleeveColor(look) {
    if (look.dress === 'chasuble' || look.dress === 'dalmatic') return 'var(--mass-color, #e9e2cf)';
    if (look.dress === 'alb') return '#efe9dc';
    return look.sleeve;
}

/* ---------- A person ---------- */

class Actor {
    constructor(layer, id, role, look, x, y, face = 0) {
        this.id = id;
        this.role = role;
        this.look = look;
        this.x = x;
        this.y = y;
        this.a = face;
        this.pose = 'stand';
        this.hands = 'rest';
        this.prop = null;
        this.opacity = 1;
        this.queue = [];
        this.step = 0;
        this.moving = false;
        this.el = document.createElementNS(NS, 'g');
        this.el.setAttribute('class', 'mass-person');
        this.el.dataset.actor = id;
        this.el.dataset.role = role;
        layer.append(this.el);
        this.draw();
        this.place();
    }

    draw() {
        const { look } = this;
        const legs = look.legs || '#3b3a40';
        const shoe = '#2a2522';
        const sit = this.pose === 'sit';
        const kneel = this.pose === 'kneel';
        const bowed = kneel || this.pose === 'bow';
        const feet = sit
            ? `<rect x="-4.6" y="-9.6" width="9.2" height="7.6" rx="2.6" fill="${legs}"/><ellipse class="foot" cx="-2.3" cy="-10" rx="1.35" ry="1.6" fill="${shoe}"/><ellipse class="foot" cx="2.3" cy="-10" rx="1.35" ry="1.6" fill="${shoe}"/>`
            : kneel
                ? `<rect x="-4.2" y="1.4" width="8.4" height="5.6" rx="2.2" fill="${legs}"/><ellipse cx="-2.3" cy="7" rx="1.3" ry="1.5" fill="${shoe}"/><ellipse cx="2.3" cy="7" rx="1.3" ry="1.5" fill="${shoe}"/>`
                : `<ellipse class="foot" data-side="-1" cx="-2.3" cy="-1.4" rx="1.4" ry="2.3" fill="${shoe}"/><ellipse class="foot" data-side="1" cx="2.3" cy="-1.4" rx="1.4" ry="2.3" fill="${shoe}"/>`;
        const hands = HANDS[sit && this.hands === 'pray' ? 'lap' : this.hands] || HANDS.rest;
        const sleeve = sleeveColor(look);
        const width = look.dress === 'chasuble' ? 3.6 : 2.8;
        const arms = hands.map(([hx, hy], i) => {
            const sx = i ? 5.2 : -5.2;
            return `<line x1="${sx}" y1="-0.6" x2="${hx}" y2="${hy}" stroke="${sleeve}" stroke-width="${width}" stroke-linecap="round"/><circle cx="${hx}" cy="${hy}" r="1.25" fill="${look.skin}" stroke="rgba(30,20,15,.35)" stroke-width="0.3"/>`;
        }).join('');
        const cane = look.cane && !sit && !kneel && this.hands === 'rest' ? `<circle cx="7.6" cy="-3.4" r="1" fill="#6d4f2c"/><path d="M6.3 -1.6 L7.6 -3.4" stroke="#6d4f2c" stroke-width="0.8"/>` : '';
        const prop = this.prop && PROPS[this.prop] ? PROPS[this.prop]() : '';
        const head = `<g transform="translate(0 ${bowed ? -1.6 : sit ? 0.4 : -0.3}) scale(${bowed ? 0.93 : 1})"><g class="head"><ellipse cx="-3.1" cy="0.2" rx="0.75" ry="1.15" fill="${look.skin}"/><ellipse cx="3.1" cy="0.2" rx="0.75" ry="1.15" fill="${look.skin}"/><ellipse cy="-3.2" rx="0.8" ry="0.75" fill="${look.skin}"/><circle r="3.1" fill="${look.skin}" stroke="rgba(30,20,15,.3)" stroke-width="0.35"/>${hair(look)}</g></g>`;
        this.el.innerHTML = `<g transform="scale(${look.scale || 1})"><circle class="ring" r="11"/><ellipse cx="1" cy="1.6" rx="8" ry="6" fill="#000" opacity="0.08"/><g class="feet">${feet}</g>${arms}${cane}${body(look)}${prop}${head}</g>`;
        this.feet = [...this.el.querySelectorAll('.foot[data-side]')];
    }

    place() {
        this.el.setAttribute('transform', `translate(${this.x.toFixed(2)} ${this.y.toFixed(2)}) rotate(${this.a.toFixed(1)})`);
        this.el.setAttribute('opacity', this.opacity.toFixed(2));
        this.el.style.display = this.opacity <= 0.01 ? 'none' : '';
    }

    set({ pose, hands, prop }) {
        let changed = false;
        if (pose !== undefined && pose !== this.pose) [this.pose, changed] = [pose, true];
        if (hands !== undefined && hands !== this.hands) [this.hands, changed] = [hands, true];
        if (prop !== undefined && prop !== this.prop) [this.prop, changed] = [prop, true];
        if (changed) this.draw();
    }

    faceTo(target) {
        if (typeof target === 'number') return target;
        let angle = (Math.atan2(target.x - this.x, -(target.y - this.y)) * 180) / Math.PI;
        if (target.clamp !== undefined) {
            const base = target.base ?? 0;
            let d = ((angle - base + 540) % 360) - 180;
            d = Math.max(-target.clamp, Math.min(target.clamp, d));
            angle = base + d;
        }
        return angle;
    }

    turnTowards(target, dt) {
        const d = ((target - this.a + 540) % 360) - 180;
        const stepA = TURN_RATE * dt;
        if (Math.abs(d) <= stepA) {
            this.a = target;
            return true;
        }
        this.a += Math.sign(d) * stepA;
        return false;
    }

    /** Runs the queue of actions for dt seconds; returns whether anything is still pending. */
    update(dt) {
        let budget = dt;
        let walked = false;
        let guard = 0;
        while (this.queue.length && budget > 0 && guard++ < 50) {
            const op = this.queue[0];
            if (op.tp) {
                [this.x, this.y] = op.tp;
                if (op.face !== undefined) this.a = op.face;
                this.queue.shift();
            } else if (op.set) {
                this.set(op.set);
                this.queue.shift();
            } else if (op.wait !== undefined) {
                const used = Math.min(op.wait, budget);
                op.wait -= used;
                budget -= used;
                if (op.wait <= 0) this.queue.shift();
            } else if (op.fade !== undefined) {
                const k = Math.sign(op.fade - this.opacity) * budget * 2.2;
                this.opacity = Math.abs(op.fade - this.opacity) <= Math.abs(k) ? op.fade : this.opacity + k;
                if (this.opacity === op.fade) this.queue.shift();
                else budget = 0;
            } else if (op.face !== undefined) {
                if (this.turnTowards(this.faceTo(op.face), budget)) this.queue.shift();
                else budget = 0;
            } else if (op.goto) {
                if (!op.path) {
                    op.path = route({ x: this.x, y: this.y }, { x: op.goto[0], y: op.goto[1] });
                    if (this.pose !== 'stand') this.set({ pose: 'stand' });
                }
                const target = op.path[0];
                const d = dist(this, target);
                const speed = (op.speed ?? SPEED) * (this.look.slow ? 0.8 : 1);
                if (d < 0.01) {
                    op.path.shift();
                    if (!op.path.length) this.queue.shift();
                    continue;
                }
                const heading = (Math.atan2(target.x - this.x, -(target.y - this.y)) * 180) / Math.PI;
                this.turnTowards(heading, budget * 1.6);
                const move = Math.min(d, speed * budget);
                this.x += ((target.x - this.x) / d) * move;
                this.y += ((target.y - this.y) / d) * move;
                this.step += move;
                walked = true;
                budget -= move / speed;
            } else if (op.slide) {
                const target = { x: op.slide[0], y: op.slide[1] };
                const d = dist(this, target);
                const move = Math.min(d, 16 * budget);
                if (d < 0.01) {
                    this.queue.shift();
                    continue;
                }
                this.x += ((target.x - this.x) / d) * move;
                this.y += ((target.y - this.y) / d) * move;
                budget = 0;
            } else {
                this.queue.shift();
            }
        }
        // Steps: the feet swing while walking and settle when standing still.
        const swing = walked ? Math.sin(this.step * 0.55) * 2.1 : 0;
        if (walked || this.moving) this.feet.forEach((f) => f.setAttribute('transform', `translate(0 ${(Number(f.dataset.side) * swing).toFixed(2)})`));
        this.moving = walked;
        this.place();
        return this.queue.length > 0;
    }
}

/* ---------- The congregation and the script of every part ---------- */

export class MassPeople {
    constructor(layer, label, { onPick } = {}) {
        this.layer = layer;
        this.label = label;
        this.still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        this.actors = new Map();
        this.lead = null;
        this.running = false;
        const random = rng(20240);
        const pick = (list) => list[Math.floor(random() * list.length)];

        const add = (id, role, look, [x, y], face = 180) => {
            const actor = new Actor(layer, id, role, look, x, y, face);
            this.actors.set(id, actor);
            return actor;
        };
        const priestLook = { dress: 'chasuble', skin: '#dcb291', head: 'bald', hair: '#9d988f', slow: false };
        add('priest', 'priest', priestLook, P.chairUp);
        add('deacon', 'deacon', { dress: 'dalmatic', skin: '#c99a74', head: 'full', hair: '#3b2c24' }, P.dUp);
        add('server1', 'servers', { dress: 'alb', skin: '#e6c19f', head: 'full', hair: '#5a3e2c', scale: 0.92 }, P.seat1, 270);
        add('server2', 'servers', { dress: 'alb', skin: '#b07a55', head: 'full', hair: '#2a2422', scale: 0.92 }, P.seat2, 270);
        add('usher1', 'ushers', { coat: '#2f3b4a', sleeve: '#26303d', skin: '#d7a983', head: 'bald', hair: '#bdb8af' }, P.usher1, 0);
        add('usher2', 'ushers', { coat: '#4b5563', sleeve: '#3d4550', skin: '#e6c19f', head: 'full', hair: '#d9d5cd' }, P.usher2, 0);
        P.choir.forEach((spot, i) => add(i ? `choir${i}` : 'psalmist', i ? 'choir' : 'psalmist', { dress: 'robe', coat: '#6e2d3c', sleeve: '#5e2533', skin: SKINS[i + 1], head: i === 1 ? 'bun' : 'full', hair: i === 2 ? '#d9d5cd' : '#3b2c24' }, spot, 270));

        // The faithful: a seat for each, most of them grandparents.
        const reserved = { lector: [172, 254], emhc: [248, 318], bearer1: [172, 540], bearer2: [248, 538] };
        this.seats = new Map();
        const seatLook = (old = random() < 0.72) => {
            const woman = random() < 0.55;
            const look = { skin: pick(SKINS), coat: pick(COATS), legs: pick(['#3b3a40', '#4a4036', '#2f3b4a', '#5b5148']) };
            look.sleeve = look.coat;
            if (old) {
                look.hair = pick(OLD_HAIR);
                look.slow = true;
                if (woman) {
                    look.head = pick(['bun', 'bun', 'veil', 'scarf', 'full']);
                    look.scarf = pick(['#7d3d3d', '#3e4a5e', '#a68a64', '#5a4a6b']);
                } else {
                    look.head = pick(['bald', 'bald', 'full', 'cap']);
                    look.scarf = pick(['#2f3b4a', '#4a4036', '#3b3a40']);
                    look.cane = random() < 0.35;
                }
            } else {
                look.hair = pick(YOUNG_HAIR);
                look.head = woman ? pick(['bun', 'full', 'veil']) : 'full';
                look.scarf = '#3e4a5e';
            }
            return look;
        };
        const seatSpot = ({ x, row }, pose) => [x, row + ({ sit: 4.5, kneel: -7.5 }[pose] ?? -3)];
        this.seatSpot = seatSpot;

        add('lector', 'lector', { coat: '#2f3b4a', sleeve: '#26303d', skin: '#e6c19f', head: 'full', hair: '#5a3e2c', legs: '#2f3b4a' }, seatSpot({ x: 172, row: 254 }, 'stand'), 0);
        add('emhc', 'emhc', { coat: '#b9a88c', sleeve: '#a89678', skin: '#efd3b8', head: 'bun', hair: '#d9d5cd' }, seatSpot({ x: 248, row: 318 }, 'stand'), 0);
        add('bearer1', 'assembly', { ...seatLook(true), slow: false }, seatSpot({ x: 172, row: 540 }, 'stand'), 0);
        add('bearer2', 'assembly', { ...seatLook(false) }, seatSpot({ x: 248, row: 538 }, 'stand'), 0);
        Object.entries(reserved).forEach(([id, [x, row]]) => this.seats.set(id, { x, row }));

        this.faithful = [];
        const fill = (rows, seats) => rows.forEach((row) => seats.forEach((x) => {
            if (Object.values(reserved).some(([rx, ry]) => rx === x && ry === row)) return;
            if (random() > 0.42) return;
            const id = `f${this.faithful.length}`;
            const seat = { x, row };
            add(id, 'assembly', seatLook(), seatSpot(seat, 'stand'), 0);
            this.seats.set(id, seat);
            this.faithful.push(id);
        }));
        fill(ROWS_LEFT, SEATS_LEFT);
        fill(ROWS_RIGHT, SEATS_RIGHT);
        // Those who go to communion in the animation, from the front rows backwards.
        this.communicants = this.faithful.filter(() => random() < 0.3).slice(0, 14)
            .sort((a, b) => this.seats.get(a).row - this.seats.get(b).row);
        this.jitter = new Map([...this.actors.keys()].map((id) => [id, random()]));

        layer.addEventListener('click', (event) => {
            const node = event.target.closest('[data-actor]');
            if (node && onPick) onPick(node.dataset.role, node.dataset.actor);
        });
        this.tick = this.tick.bind(this);
    }

    /** Where everyone is, and how, at the end of a part of the Mass. */
    layout(key, { posture, group }) {
        const sitting = posture === 'sit';
        const kneeling = posture === 'kneel';
        const base = sitting ? 'sit' : kneeling ? 'kneel' : 'stand';
        const euch = group === 'eucharist';
        const towardAltar = { ...ALTAR_POINT, clamp: 360 };
        const spec = {};

        spec.priest = euch
            ? { at: P.altar, face: 180, pose: 'stand', hands: 'orans' }
            : { at: sitting ? P.chair : P.chairUp, face: 180, pose: sitting ? 'sit' : 'stand', hands: sitting ? 'lap' : 'pray' };
        spec.deacon = euch
            ? { at: P.altarD, face: 180, pose: kneeling ? 'kneel' : 'stand', hands: 'pray' }
            : { at: sitting ? P.dSeat : P.dUp, face: 180, pose: sitting ? 'sit' : 'stand', hands: sitting ? 'lap' : 'pray' };
        ['server1', 'server2'].forEach((id) => {
            spec[id] = { at: P[id === 'server1' ? 'seat1' : 'seat2'], face: towardAltar, pose: base, hands: sitting ? 'lap' : 'pray', prop: null };
        });
        ['psalmist', 'choir1', 'choir2'].forEach((id, i) => {
            spec[id] = { at: P.choir[i], face: towardAltar, pose: sitting || kneeling ? base : 'stand', hands: kneeling ? 'pray' : 'hold', prop: kneeling ? null : 'songbook' };
        });
        spec.usher1 = { at: P.usher1, face: 0, pose: 'stand', hands: 'rest', prop: null };
        spec.usher2 = { at: P.usher2, face: 0, pose: 'stand', hands: 'rest', prop: null };

        const faithful = ['lector', 'emhc', 'bearer1', 'bearer2', ...this.faithful];
        faithful.forEach((id) => {
            const seat = this.seats.get(id);
            spec[id] = { at: this.seatSpot(seat, base), face: 0, pose: base, hands: sitting ? 'lap' : this.jitter.get(id) < 0.6 ? 'pray' : 'rest', prop: null };
        });
        const towardAmbo = (id) => ({ ...AMBO_POINT, clamp: 45 });

        switch (key) {
            case 'greeting':
                spec.priest.hands = 'open';
                break;
            case 'collect':
            case 'post_communion':
                spec.priest.hands = 'orans';
                break;
            case 'first_reading':
            case 'second_reading':
            case 'announcements':
                spec.lector = { at: P.ambo, face: 180, pose: 'stand', hands: 'hold', prop: null };
                break;
            case 'psalm':
                spec.psalmist = { at: P.ambo, face: 180, pose: 'stand', hands: 'hold', prop: 'songbook' };
                break;
            case 'acclamation':
                spec.deacon = { at: [210, 166], face: 0, pose: 'stand', hands: 'hold', prop: 'gospel' };
                spec.server1 = { at: [192, 168], face: 0, pose: 'stand', hands: 'hold', prop: 'candle' };
                spec.server2 = { at: [228, 168], face: 0, pose: 'stand', hands: 'hold', prop: 'candle' };
                break;
            case 'gospel':
                spec.deacon = { at: P.ambo, face: 180, pose: 'stand', hands: 'hold', prop: 'gospel' };
                spec.server1 = { at: P.candleL, face: 180, pose: 'stand', hands: 'hold', prop: 'candle' };
                spec.server2 = { at: P.candleR, face: 180, pose: 'stand', hands: 'hold', prop: 'candle' };
                spec.priest.face = { ...AMBO_POINT, clamp: 360 };
                break;
            case 'homily':
                spec.priest = { at: P.ambo, face: 180, pose: 'stand', hands: 'open' };
                break;
            case 'universal_prayer':
                spec.priest.hands = 'orans';
                spec.deacon = { at: P.ambo, face: 180, pose: 'stand', hands: 'hold', prop: null };
                break;
            case 'preparation':
                spec.priest.hands = 'hold';
                spec.priest.prop = 'bread';
                spec.deacon.prop = 'wine';
                spec.deacon.hands = 'hold';
                spec.usher1.hands = 'hold';
                spec.usher1.prop = 'basket';
                spec.usher2.hands = 'hold';
                spec.usher2.prop = 'basket';
                break;
            case 'preface':
                spec.priest.hands = 'open';
                break;
            case 'epiclesis':
                spec.priest.hands = 'extend';
                break;
            case 'consecration':
                spec.priest.hands = 'hold';
                break;
            case 'doxology':
                spec.priest.hands = 'raise';
                spec.priest.prop = 'doxology';
                spec.deacon = { ...spec.deacon, pose: 'stand', hands: 'raise', prop: 'chalice' };
                break;
            case 'peace':
                spec.priest.hands = 'open';
                break;
            case 'fraction':
                spec.priest.hands = 'raise';
                spec.priest.prop = 'host';
                break;
            case 'communion':
                spec.priest = { at: P.station1, face: 180, pose: 'stand', hands: 'hold', prop: 'ciborium' };
                spec.emhc = { at: P.station2, face: 180, pose: 'stand', hands: 'hold', prop: 'ciborium' };
                spec.deacon = { at: P.altarD, face: 180, pose: 'stand', hands: 'hold', prop: 'chalice' };
                this.communicants.forEach((id) => {
                    spec[id] = { ...spec[id], at: this.seatSpot(this.seats.get(id), 'kneel'), pose: 'kneel', hands: 'pray' };
                });
                break;
            case 'purification':
                spec.priest = { at: P.credence, face: 180, pose: 'stand', hands: 'hold', prop: 'chalice' };
                spec.deacon = { at: P.tabernacle, face: 0, pose: 'kneel', hands: 'pray', prop: null };
                break;
            case 'blessing':
                spec.priest.hands = 'bless';
                faithful.forEach((id) => {
                    spec[id].pose = 'bow';
                    spec[id].hands = 'pray';
                });
                break;
            case 'dismissal':
                ['priest', 'deacon', 'server1', 'server2'].forEach((id) => {
                    spec[id] = { ...spec[id], at: P.door, visible: false };
                });
                break;
            default:
        }
        // Everyone looks to the ambo while the Word is proclaimed and explained.
        if (['first_reading', 'psalm', 'second_reading', 'gospel', 'homily', 'universal_prayer', 'announcements'].includes(key)) {
            faithful.forEach((id) => {
                if (spec[id].at !== P.ambo) spec[id].face = towardAmbo(id);
            });
        }
        return spec;
    }

    /** Movements that come before everyone settles: processions, communion, the sign of peace. */
    prelude(key) {
        const ops = {};
        const door = (delay, prop, hands = 'hold') => [
            { tp: P.door, face: 0 }, { fade: 0 }, { set: { pose: 'stand', hands, prop } }, { wait: delay }, { fade: 1 },
        ];
        switch (key) {
            case 'entrance':
                ops.server1 = [...door(0.2, 'cross'), { goto: [210, 178] }, { face: 0 }, { wait: 0.6 }];
                ops.server2 = [...door(1.2, 'candle'), { goto: [222, 180] }, { face: 0 }, { wait: 0.6 }];
                ops.lector = [...door(2.2, 'book'), { goto: [200, 178] }, { face: 0 }, { wait: 0.6 }, { set: { prop: null, hands: 'pray' } }];
                ops.deacon = [...door(3.2, 'gospel'), { goto: P.altarFront }, { face: 0 }, { wait: 1.1 }, { set: { prop: null, hands: 'pray' } }];
                ops.priest = [...door(4.4, null, 'pray'), { goto: P.altarFront }, { face: 0 }, { set: { pose: 'bow' } }, { wait: 1.4 }, { set: { pose: 'stand' } }];
                break;
            case 'preparation': {
                const bearer = (id, prop, spot) => [{ wait: 0.8 }, { set: { pose: 'stand', hands: 'hold', prop } }, { goto: spot }, { face: 0 }, { wait: 3.2 }, { set: { hands: 'pray', prop: null } }];
                ops.bearer1 = bearer('bearer1', 'bread', [201, 182]);
                ops.bearer2 = bearer('bearer2', 'wine', [219, 182]);
                ops.priest = [{ wait: 5.5 }, { goto: [210, 166] }, { face: 180 }, { wait: 3 }, { set: { hands: 'hold', prop: 'bread' } }, { wait: 1 }];
                ops.deacon = [{ wait: 1 }, { goto: [323, 166] }, { face: 180 }, { wait: 1 }, { set: { hands: 'hold', prop: 'wine' } }];
                ops.server1 = [{ wait: 12 }, { set: { pose: 'stand', hands: 'hold', prop: 'wine' } }, { goto: P.lavabo }, { face: 270 }, { wait: 2.4 }];
                ops.usher1 = [{ set: { hands: 'hold', prop: 'basket' } }, { wait: 0.5 }, { goto: [57, 270] }, { wait: 0.4 }];
                ops.usher2 = [{ set: { hands: 'hold', prop: 'basket' } }, { wait: 1 }, { goto: [367, 330] }, { wait: 0.4 }];
                break;
            }
            case 'consecration':
                ops.priest = [{ goto: P.altar }, { face: 180 }, { set: { hands: 'extend', prop: null } }, { wait: 1.6 }, { set: { hands: 'raise', prop: 'host' } }, { wait: 2.8 }, { set: { hands: 'hold', prop: null } }, { wait: 1 }, { set: { hands: 'raise', prop: 'chalice' } }, { wait: 2.8 }];
                ops.server1 = [{ goto: P.kneel1 }, { face: 0 }, { set: { pose: 'kneel', hands: 'hold', prop: 'bell' } }, { wait: 7.4 }, { set: { hands: 'pray', prop: null } }];
                break;
            case 'epiclesis':
            case 'anamnesis':
            case 'intercessions':
                ops.server1 = [{ goto: P.kneel1 }, { face: 0 }];
                ops.server2 = [{ goto: P.kneel2 }, { face: 0 }];
                break;
            case 'peace':
                ops.priest = [{ goto: P.altar }, { face: 270 }, { set: { hands: 'open' } }, { wait: 2.2 }];
                ops.deacon = [{ goto: P.altarD }, { face: 90 }, { set: { hands: 'peace' } }, { wait: 2.2 }];
                [...this.faithful, 'lector', 'emhc', 'bearer1', 'bearer2'].forEach((id, i) => {
                    const first = i % 2 ? 90 : 270;
                    ops[id] = [{ set: { pose: 'stand' } }, { wait: this.jitter.get(id) * 0.8 }, { set: { hands: 'peace' } }, { face: first }, { wait: 1.3 }, { face: (first + 180) % 360 }, { wait: 1.3 }];
                });
                break;
            case 'communion': {
                ops.priest = [{ goto: P.altar }, { face: 180 }, { set: { hands: 'raise', prop: 'host' } }, { wait: 2.4 }, { set: { hands: 'hold', prop: 'ciborium' } }, { wait: 0.6 }];
                ops.emhc = [{ wait: 1.2 }, { goto: [232, 164] }, { face: 0 }, { wait: 1.2 }, { set: { hands: 'hold', prop: 'ciborium' } }];
                this.communicants.forEach((id, i) => {
                    const seat = this.seats.get(id);
                    const left = seat.x < 210;
                    const side = left ? [57, 246] : [367, 310];
                    ops[id] = [
                        { set: { pose: 'stand', hands: 'pray' } }, { wait: 5 + i * 1.7 },
                        { goto: left ? P.receive1 : P.receive2 }, { face: 0 }, { set: { hands: 'receive' } }, { wait: 1.1 },
                        { set: { hands: 'pray' } }, { goto: side }, { goto: [left ? 57 : 367, seat.row - 6.5] },
                    ];
                });
                break;
            }
            case 'dismissal': {
                const out = (delay, prop, hands = 'hold') => [{ wait: delay }, { set: { pose: 'stand', hands, prop } }, { goto: [210, 176] }, { face: 0 }, { wait: 0.7 }, { goto: P.door }];
                ops.deacon = [{ goto: P.dUp }, { face: 180 }, { set: { hands: 'open' } }, { wait: 2 }, ...out(0.6, null, 'pray')];
                ops.server1 = out(2.6, 'cross');
                ops.server2 = out(3.4, 'candle');
                ops.priest = [{ wait: 3.6 }, { set: { pose: 'stand', hands: 'pray' } }, { goto: P.altarFront }, { face: 0 }, { set: { pose: 'bow' } }, { wait: 1.2 }, { set: { pose: 'stand' } }, { goto: P.door }];
                break;
            }
            default:
        }
        return ops;
    }

    /** Plays a part of the Mass: preludes, then everyone settles into the final layout. */
    play(key, ctx) {
        const spec = this.layout(key, ctx);
        const pre = this.still ? {} : this.prelude(key);
        this.actors.forEach((actor, id) => {
            const s = spec[id];
            actor.queue = [];
            if (this.still) {
                if (s.visible === false) actor.opacity = 0;
                else {
                    actor.opacity = 1;
                    [actor.x, actor.y] = s.at;
                    actor.a = actor.faceTo(s.face);
                }
                actor.set({ pose: s.pose, hands: s.hands, prop: s.prop ?? null });
                actor.place();
                return;
            }
            const ops = pre[id] ? [...pre[id]] : [];
            // A fade cut short by a new part is completed first.
            if (actor.opacity > 0.5 && actor.opacity < 1) ops.unshift({ fade: 1 });
            // Where the actor will be (and whether visible) once the prelude is over.
            let at = { x: actor.x, y: actor.y };
            let visible = actor.opacity > 0.5;
            ops.forEach((op) => {
                if (op.tp) at = { x: op.tp[0], y: op.tp[1] };
                if (op.goto) at = { x: op.goto[0], y: op.goto[1] };
                if (op.fade !== undefined) visible = op.fade > 0.5;
            });
            const target = { x: s.at[0], y: s.at[1] };
            const props = { pose: s.pose, hands: s.hands, prop: s.prop ?? null };
            if (s.visible === false) {
                if (visible) ops.push({ goto: s.at }, { fade: 0 });
            } else if (!visible) {
                ops.push({ tp: s.at }, { face: s.face }, { set: props }, { fade: 1 });
            } else if (dist(at, target) > 6) {
                if (!pre[id]) ops.unshift({ wait: (this.jitter.get(id) ?? 0) * 0.5 });
                ops.push({ goto: s.at }, { face: s.face }, { set: props });
            } else {
                if (!pre[id]) ops.unshift({ wait: (this.jitter.get(id) ?? 0) * 0.7 });
                ops.push({ set: props }, { slide: s.at }, { face: s.face });
            }
            actor.queue = ops;
        });
        this.setLead(ctx.who);
        this.singing(ctx.who.includes('choir') || key === 'psalm');
        if (!this.running) {
            this.running = true;
            this.last = performance.now();
            requestAnimationFrame(this.tick);
        }
        this.placeLabel();
    }

    tick(now) {
        const dt = Math.min(0.1, (now - this.last) / 1000);
        this.last = now;
        let busy = false;
        this.actors.forEach((actor) => {
            if (actor.update(dt)) busy = true;
        });
        this.placeLabel();
        this.running = busy;
        if (busy) requestAnimationFrame(this.tick);
    }

    busy() {
        return [...this.actors.values()].some((actor) => actor.queue.length > 0);
    }

    /** The first person named for the part gets a soft ring and a name over the head. */
    setLead(who) {
        const role = who.find((r) => r !== 'assembly') ?? 'assembly';
        const id = { priest: 'priest', deacon: 'deacon', servers: 'server1', lector: 'lector', commentator: 'lector', psalmist: 'psalmist', choir: 'choir1', emhc: 'emhc', ushers: 'usher1' }[role];
        this.lead = id ? this.actors.get(id) : null;
        const roles = new Set(who);
        this.actors.forEach((actor) => actor.el.classList.toggle('is-who', actor === this.lead || (roles.has(actor.role) && actor.role !== 'assembly')));
    }

    singing(on) {
        ['psalmist', 'choir1', 'choir2'].forEach((id) => this.actors.get(id).el.classList.toggle('is-singing', on));
    }

    placeLabel() {
        const a = this.lead;
        if (!a || a.opacity < 0.5) {
            this.label.setAttribute('opacity', '0');
            return;
        }
        this.label.setAttribute('opacity', '1');
        this.label.setAttribute('x', (a.x + 12).toFixed(1));
        this.label.setAttribute('y', (a.y - 10).toFixed(1));
    }
}
