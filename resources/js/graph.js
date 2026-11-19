/**
 * Lightweight force-directed knowledge graph (SVG, no dependencies).
 *
 * Markup: <div data-graph data-src="/grafo/datos"></div>
 *     or: <div data-graph><script type="application/json">{"nodes":[],"links":[]}</script></div>
 */
const SVG_NS = 'http://www.w3.org/2000/svg';

function el(name, attrs = {}) {
    const node = document.createElementNS(SVG_NS, name);
    Object.entries(attrs).forEach(([key, value]) => node.setAttribute(key, value));
    return node;
}

class KnowledgeGraph {
    constructor(container, data) {
        this.container = container;
        this.width = container.clientWidth || 800;
        this.height = container.clientHeight || 600;
        this.view = { x: 0, y: 0, k: 1 };
        this.alpha = 1;
        this.frames = 0;
        this.touched = false;

        const index = new Map();
        this.nodes = data.nodes.map((node, i) => {
            const angle = (i / Math.max(data.nodes.length, 1)) * Math.PI * 2;
            const radius = 40 + Math.random() * Math.min(this.width, this.height) * 0.35;
            const n = { ...node, x: Math.cos(angle) * radius, y: Math.sin(angle) * radius, vx: 0, vy: 0 };
            index.set(node.id, n);
            return n;
        });
        this.links = data.links
            .map((link) => ({ ...link, source: index.get(link.source), target: index.get(link.target) }))
            .filter((link) => link.source && link.target);

        this.neighbours = new Map(this.nodes.map((n) => [n.id, new Set([n.id])]));
        this.links.forEach((l) => {
            this.neighbours.get(l.source.id).add(l.target.id);
            this.neighbours.get(l.target.id).add(l.source.id);
        });

        this.render();
        this.bind();
        this.tick();
    }

    render() {
        this.svg = el('svg', { width: '100%', height: '100%', role: 'img' });
        this.root = el('g');
        this.linkLayer = el('g');
        this.nodeLayer = el('g');
        this.root.append(this.linkLayer, this.nodeLayer);
        this.svg.append(this.root);
        this.container.append(this.svg);

        this.links.forEach((link) => {
            link.el = el('line', { class: 'af-link' });
            if (link.label) {
                const title = el('title');
                title.textContent = link.label;
                link.el.append(title);
            }
            this.linkLayer.append(link.el);
        });

        this.nodes.forEach((node) => {
            const g = el('g', { class: 'af-node', tabindex: '0' });
            const radius = (node.size || 6) * 1.7;
            const circle = el('circle', { r: radius, fill: node.color || '#a27b4f' });
            const label = el('text', {
                x: radius + 7,
                y: 5,
                'font-size': node.kind === 'stage' ? 17 : node.kind === 'topic' ? 14 : 13,
                'font-weight': node.kind === 'stage' ? 500 : 300,
            });
            label.textContent = node.label;
            const title = el('title');
            title.textContent = [node.type, node.reference].filter(Boolean).join(' · ');
            g.append(title, circle, label);
            node.el = g;
            this.nodeLayer.append(g);
        });
    }

    bind() {
        let drag = null;
        let pan = null;

        const point = (event) => {
            const rect = this.svg.getBoundingClientRect();
            return {
                x: (event.clientX - rect.left - this.width / 2 - this.view.x) / this.view.k,
                y: (event.clientY - rect.top - this.height / 2 - this.view.y) / this.view.k,
            };
        };

        this.nodes.forEach((node) => {
            node.el.addEventListener('pointerdown', (event) => {
                event.stopPropagation();
                drag = { node, moved: false };
                node.el.setPointerCapture?.(event.pointerId);
            });
            node.el.addEventListener('mouseenter', () => this.highlight(node));
            node.el.addEventListener('mouseleave', () => this.highlight(null));
            node.el.addEventListener('focus', () => this.highlight(node));
            node.el.addEventListener('blur', () => this.highlight(null));
            node.el.addEventListener('keydown', (event) => {
                if (event.key === 'Enter' && node.url) window.location.href = node.url;
            });
            node.el.addEventListener('pointerup', () => {
                if (drag && !drag.moved && node.url) window.location.href = node.url;
                if (drag) drag.node.fixed = false;
                drag = null;
            });
        });

        this.svg.addEventListener('pointerdown', (event) => {
            this.touched = true;
            pan = { x: event.clientX - this.view.x, y: event.clientY - this.view.y };
        });

        window.addEventListener('pointermove', (event) => {
            if (drag) {
                const p = point(event);
                drag.moved = true;
                drag.node.fixed = true;
                drag.node.x = p.x;
                drag.node.y = p.y;
                this.alpha = Math.max(this.alpha, 0.3);
                this.kick();
            } else if (pan) {
                this.view.x = event.clientX - pan.x;
                this.view.y = event.clientY - pan.y;
                this.transform();
            }
        });

        window.addEventListener('pointerup', () => {
            if (drag) drag.node.fixed = false;
            drag = null;
            pan = null;
        });

        // The wheel scrolls the page normally; Ctrl/⌘ + wheel (or pinch on trackpads) zooms the graph.
        const hint = this.container.querySelector('[data-graph-wheel-hint]');
        let hintTimer;
        this.svg.addEventListener('wheel', (event) => {
            if (!event.ctrlKey && !event.metaKey) {
                if (hint) {
                    hint.classList.remove('opacity-0');
                    clearTimeout(hintTimer);
                    hintTimer = setTimeout(() => hint.classList.add('opacity-0'), 1400);
                }
                return;
            }
            event.preventDefault();
            this.touched = true;
            const rect = this.svg.getBoundingClientRect();
            this.zoomBy(event.deltaY < 0 ? 1.12 : 0.89, event.clientX - rect.left, event.clientY - rect.top);
        }, { passive: false });

        new ResizeObserver(() => {
            this.width = this.container.clientWidth;
            this.height = this.container.clientHeight;
            if (!this.touched) this.fit();
            this.transform();
        }).observe(this.container);
    }

    /** Zoom around a screen point (defaults to the centre of the canvas). */
    zoomBy(factor, sx = this.width / 2, sy = this.height / 2) {
        const k = Math.min(5, Math.max(0.15, this.view.k * factor));
        const ratio = k / this.view.k;
        const cx = sx - this.width / 2;
        const cy = sy - this.height / 2;
        this.view.x = cx - (cx - this.view.x) * ratio;
        this.view.y = cy - (cy - this.view.y) * ratio;
        this.view.k = k;
        this.transform();
    }

    /** Scale and centre so the whole graph fills the canvas. */
    fit() {
        if (!this.nodes.length) return;
        const xs = this.nodes.map((n) => n.x);
        const ys = this.nodes.map((n) => n.y);
        const minX = Math.min(...xs) - 40;
        const maxX = Math.max(...xs) + 180; // room for labels
        const minY = Math.min(...ys) - 40;
        const maxY = Math.max(...ys) + 40;
        const k = Math.min(this.width / (maxX - minX), this.height / (maxY - minY), 2.2);
        this.view.k = Math.max(0.15, k);
        this.view.x = -((minX + maxX) / 2) * this.view.k;
        this.view.y = -((minY + maxY) / 2) * this.view.k;
        this.transform();
    }

    reset() {
        this.touched = false;
        this.fit();
    }

    fullscreen() {
        if (document.fullscreenElement) {
            document.exitFullscreen();
        } else {
            this.container.requestFullscreen?.();
        }
    }

    search(term) {
        const q = term.trim().toLowerCase();
        if (!q) return this.highlight(null);
        const match = this.nodes.find((n) => (n.label || '').toLowerCase().includes(q));
        this.highlight(match || null);
        if (match) {
            this.view.x = -match.x * this.view.k;
            this.view.y = -match.y * this.view.k;
            this.transform();
        }
    }

    highlight(node) {
        const keep = node ? this.neighbours.get(node.id) : null;
        this.nodes.forEach((n) => n.el.classList.toggle('is-dim', !!keep && !keep.has(n.id)));
        this.links.forEach((l) => {
            const active = !!node && (l.source === node || l.target === node);
            l.el.classList.toggle('is-active', active);
            l.el.classList.toggle('is-dim', !!node && !active);
        });
    }

    kick() {
        if (!this.running) this.tick();
    }

    tick() {
        this.running = true;
        const step = () => {
            this.simulate();
            this.draw();
            this.alpha *= 0.985;
            // Keep the graph framed while it settles, until the user takes control.
            if (!this.touched && this.frames++ % 10 === 0) this.fit();
            if (this.alpha > 0.01) {
                requestAnimationFrame(step);
            } else {
                this.running = false;
                if (!this.touched) this.fit();
            }
        };
        requestAnimationFrame(step);
    }

    simulate() {
        const nodes = this.nodes;
        const a = this.alpha;

        for (let i = 0; i < nodes.length; i++) {
            for (let j = i + 1; j < nodes.length; j++) {
                const n1 = nodes[i];
                const n2 = nodes[j];
                let dx = n2.x - n1.x;
                let dy = n2.y - n1.y;
                let d2 = dx * dx + dy * dy || 0.01;
                if (d2 > 640000) continue;
                const force = (2600 * a) / d2;
                dx *= force;
                dy *= force;
                n1.vx -= dx;
                n1.vy -= dy;
                n2.vx += dx;
                n2.vy += dy;
            }
        }

        this.links.forEach((link) => {
            const dx = link.target.x - link.source.x;
            const dy = link.target.y - link.source.y;
            const dist = Math.sqrt(dx * dx + dy * dy) || 1;
            const ideal = link.source.kind === 'stage' ? 170 : 130;
            const k = ((dist - ideal) / dist) * 0.06 * a;
            link.source.vx += dx * k;
            link.source.vy += dy * k;
            link.target.vx -= dx * k;
            link.target.vy -= dy * k;
        });

        nodes.forEach((n) => {
            n.vx -= n.x * 0.004 * a;
            n.vy -= n.y * 0.004 * a;
            if (n.fixed) {
                n.vx = 0;
                n.vy = 0;
                return;
            }
            n.vx *= 0.82;
            n.vy *= 0.82;
            n.x += n.vx;
            n.y += n.vy;
        });
    }

    draw() {
        this.links.forEach((l) => {
            l.el.setAttribute('x1', l.source.x);
            l.el.setAttribute('y1', l.source.y);
            l.el.setAttribute('x2', l.target.x);
            l.el.setAttribute('y2', l.target.y);
        });
        this.nodes.forEach((n) => n.el.setAttribute('transform', `translate(${n.x},${n.y})`));
        this.transform();
    }

    transform() {
        const tx = this.width / 2 + this.view.x;
        const ty = this.height / 2 + this.view.y;
        this.root.setAttribute('transform', `translate(${tx},${ty}) scale(${this.view.k})`);
    }
}

export async function mountGraphs() {
    for (const container of document.querySelectorAll('[data-graph]')) {
        let data;
        const inline = container.querySelector('script[type="application/json"]');
        if (inline) {
            data = JSON.parse(inline.textContent);
        } else if (container.dataset.src) {
            const response = await fetch(container.dataset.src, { headers: { Accept: 'application/json' } });
            data = await response.json();
        } else {
            continue;
        }

        container.querySelector('[data-graph-loading]')?.remove();
        const graph = new KnowledgeGraph(container, data);
        container.graph = graph;

        const id = container.id;
        if (id) {
            const on = (attr, handler) => document.querySelector(`[${attr}="${id}"]`)?.addEventListener('click', (event) => {
                event.stopPropagation();
                handler();
            });
            document.querySelector(`[data-graph-search="${id}"]`)?.addEventListener('input', (e) => graph.search(e.target.value));
            on('data-graph-reset', () => graph.reset());
            on('data-graph-zoom-in', () => { graph.touched = true; graph.zoomBy(1.25); });
            on('data-graph-zoom-out', () => { graph.touched = true; graph.zoomBy(0.8); });
            on('data-graph-fullscreen', () => graph.fullscreen());
        }
    }
}
