/**
 * Virtual rosary: renders the Blender model (public/models/rosary.glb) with three.js.
 *
 * Every piece of the model is named "rb_NN", NN being its place in the prayer order
 * (see scripts/blender/rosary.py). Touching a piece, or stepping through the prayer,
 * shows what is prayed on it, the mystery contemplated and what it means.
 */
import * as THREE from 'three';
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js';
import { RoomEnvironment } from 'three/examples/jsm/environments/RoomEnvironment.js';
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js';

const PIECES = 61;
const MEDAL = 6;

/** Order in which the beads are prayed: the medal is visited at the start and at the end. */
const SEQUENCE = [0, 1, 2, 3, 4, 5, MEDAL, ...Array.from({ length: 54 }, (_, i) => i + 7), MEDAL];

function escapeHtml(text) {
    return String(text).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
}

function fill(template, values) {
    return Object.entries(values).reduce((text, [key, value]) => text.replaceAll(`:${key}`, value), template);
}

/**
 * Everything about one piece: which prayers, which mystery, what it is.
 * `phase` distinguishes the two visits to the medal ("begin" or "end"; null shows both).
 */
function describe(index, setKey, data, phase = null) {
    const { content } = data;
    const labels = content.labels;
    const mysteries = content.sets[setKey].mysteries;
    const info = { index, prayers: [], mystery: null, mysteryRole: null, piece: null, subtitle: '', note: '' };

    if (index === 0) {
        info.piece = 'crucifix';
        info.prayers = ['sign_of_cross', 'creed'];
    } else if (index === 1) {
        info.piece = 'large';
        info.prayers = ['our_father'];
    } else if (index >= 2 && index <= 4) {
        info.piece = 'intro_small';
        info.prayers = ['hail_mary'];
        info.subtitle = fill(labels.intention, { virtue: content.virtues[index - 2] });
    } else if (index === 5) {
        info.piece = 'large';
        info.prayers = ['glory_be', 'announce', 'our_father'];
        info.mystery = 0;
        info.mysteryRole = 'announce';
        info.subtitle = fill(labels.decade, { n: 1 });
    } else if (index === MEDAL) {
        info.piece = 'medal';
        info.phase = phase;
        info.prayers = phase === 'begin' ? [] : ['glory_be', 'fatima', 'hail_holy_queen', 'final_prayer', 'sign_of_cross'];
        info.note = phase === 'end' ? '' : labels.medal_begin;
    } else {
        const offset = index - 7;
        const decade = Math.floor(offset / 11);
        const position = offset % 11;
        if (position === 10) {
            info.piece = 'large';
            info.prayers = ['glory_be', 'fatima', 'announce', 'our_father'];
            info.mystery = decade + 1;
            info.mysteryRole = 'announce';
            info.subtitle = fill(labels.decade, { n: decade + 2 });
        } else {
            info.piece = 'small';
            info.prayers = ['hail_mary'];
            info.mystery = decade;
            info.mysteryRole = 'contemplate';
            info.subtitle = `${fill(labels.decade, { n: decade + 1 })} · ${fill(labels.hail_mary_of, { n: position + 1 })}`;
        }
    }

    if (info.mystery !== null) info.mysteryData = mysteries[info.mystery];
    return info;
}

function renderInfo(info, data) {
    const { content, prayers } = data;
    const labels = content.labels;
    const piece = content.pieces[info.piece];
    const parts = [];

    parts.push(`<p class="devotion-label">${escapeHtml(fill(labels.bead_number, { n: info.index + 1 }))}</p>`);
    parts.push(`<h2 class="mt-2 font-serif text-3xl">${escapeHtml(piece.name)}</h2>`);
    if (info.subtitle) parts.push(`<p class="mt-1 font-serif text-lg italic text-camel-strong">${escapeHtml(info.subtitle)}</p>`);

    if (info.mysteryData) {
        const m = info.mysteryData;
        const role = info.mysteryRole === 'announce' ? labels.mystery_to_announce : labels.mystery_contemplated;
        parts.push(`<div class="mt-5 border-l-2 border-camel pl-4">
            <p class="devotion-label">${escapeHtml(role)} · ${['I', 'II', 'III', 'IV', 'V'][info.mystery]}</p>
            <p class="mt-1 font-serif text-xl">${escapeHtml(m.title)}</p>
            <p class="font-serif text-sm italic text-muted">${m.ref_html ?? escapeHtml(m.ref)}</p>
            <p class="mt-2 font-serif leading-relaxed">${escapeHtml(m.body)}</p>
            <p class="mt-2 font-serif text-sm"><span class="italic text-muted">${escapeHtml(labels.fruit)}:</span> ${escapeHtml(m.fruit)}</p>
        </div>`);
    }

    if (info.note) parts.push(`<p class="mt-5 font-serif italic text-muted">${escapeHtml(info.note)}</p>`);

    if (info.prayers.length) {
        const heading = info.piece === 'medal' ? `${labels.prayed_here} · ${labels.end}` : labels.prayed_here;
        parts.push(`<p class="devotion-label mt-6">${escapeHtml(heading)}</p>`);
        info.prayers.forEach((key, i) => {
            const prayer = prayers[key];
            const long = prayer.text.length > 260;
            parts.push(`<details class="mt-2 border border-line bg-sand/30 px-4 py-3" ${long && info.prayers.length > 1 ? '' : 'open'}>
                <summary class="cursor-pointer font-serif text-lg"><span class="font-display text-xs text-camel">${i + 1}.</span> ${escapeHtml(prayer.title)}</summary>
                <p class="prayer-text mt-2 text-base">${escapeHtml(prayer.text)}</p>
            </details>`);
        });
    }

    parts.push(`<p class="devotion-label mt-6">${escapeHtml(labels.meaning)}</p>
        <p class="mt-2 font-serif leading-relaxed">${escapeHtml(piece.symbol)}</p>`);
    if (piece.why) {
        parts.push(`<p class="devotion-label mt-5">${escapeHtml(labels.why)}</p>
            <p class="mt-2 font-serif leading-relaxed text-muted">${escapeHtml(piece.why)}</p>`);
    }
    return parts.join('');
}

class RosaryViewer {
    constructor(root) {
        this.root = root;
        this.data = JSON.parse(root.querySelector('[data-rosary-data]').textContent);
        this.setKey = this.data.todaySet;
        this.step = -1;
        this.selected = null;
        this.hovered = null;
        this.pieces = new Map();
        this.canvas = root.querySelector('[data-rosary-canvas]');
        this.info = root.querySelector('[data-rosary-info]');

        this.bindUi();
        this.updateProgress();

        try {
            this.initScene();
        } catch (error) {
            root.querySelector('[data-rosary-loading]').textContent = this.data.ui.webgl;
            return;
        }
        this.load();
    }

    bindUi() {
        this.root.querySelectorAll('[data-rosary-set]').forEach((button) => {
            button.addEventListener('click', () => {
                this.setKey = button.dataset.rosarySet;
                this.root.querySelectorAll('[data-rosary-set]').forEach((b) => b.setAttribute('aria-pressed', String(b === button)));
                if (this.selected !== null) this.show(this.selected, this.currentPhase());
            });
        });
        this.root.querySelector('[data-rosary-next]').addEventListener('click', () => this.go(this.step + 1));
        this.root.querySelector('[data-rosary-prev]').addEventListener('click', () => this.go(this.step - 1));
        this.root.querySelector('[data-rosary-reset]').addEventListener('click', () => this.resetView());
        const auto = this.root.querySelector('[data-rosary-autorotate]');
        auto.addEventListener('click', () => {
            const on = auto.getAttribute('aria-pressed') !== 'true';
            auto.setAttribute('aria-pressed', String(on));
            if (this.controls) this.controls.autoRotate = on;
        });
    }

    currentPhase() {
        if (this.selected !== MEDAL) return null;
        if (this.step === SEQUENCE.length - 1) return 'end';
        if (this.step === 6) return 'begin';
        return null;
    }

    initScene() {
        const renderer = new THREE.WebGLRenderer({ canvas: this.canvas, antialias: true, alpha: true });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.toneMapping = THREE.ACESFilmicToneMapping;
        renderer.toneMappingExposure = 1.05;
        renderer.outputColorSpace = THREE.SRGBColorSpace;
        this.renderer = renderer;

        const scene = new THREE.Scene();
        const pmrem = new THREE.PMREMGenerator(renderer);
        scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
        this.scene = scene;

        const key = new THREE.DirectionalLight(0xfff1d6, 2.2);
        key.position.set(4, 6, 8);
        scene.add(key);
        const rim = new THREE.DirectionalLight(0xc9d6ff, 1.1);
        rim.position.set(-6, 2, -4);
        scene.add(rim);
        scene.add(new THREE.AmbientLight(0xffffff, 0.25));

        this.camera = new THREE.PerspectiveCamera(35, 1, 0.05, 200);
        this.controls = new OrbitControls(this.camera, this.canvas);
        this.controls.enableDamping = true;
        this.controls.dampingFactor = 0.08;
        this.controls.autoRotate = true;
        this.controls.autoRotateSpeed = 0.6;
        this.controls.minDistance = 1.2;
        this.controls.maxDistance = 40;
        this.controls.enablePan = true;
        // The wheel scrolls the page until the reader clicks into the rosary.
        this.controls.enableZoom = false;
        this.canvas.addEventListener('pointerdown', () => (this.controls.enableZoom = true));
        this.canvas.addEventListener('pointerleave', () => (this.controls.enableZoom = false));

        this.raycaster = new THREE.Raycaster();
        this.pointer = new THREE.Vector2();
        this.bindPointer();

        this.resize();
        new ResizeObserver(() => this.resize()).observe(this.canvas.parentElement);

        this.tween = null;
        this.clock = new THREE.Clock();
        renderer.setAnimationLoop(() => this.frame());
    }

    load() {
        new GLTFLoader().load(
            this.data.model,
            (gltf) => {
                const model = gltf.scene;
                this.model = model;
                model.traverse((object) => {
                    const match = /^rb_(\d+)/.exec(object.name);
                    if (match && !this.pieces.has(Number(match[1]))) {
                        const index = Number(match[1]);
                        const meshes = [];
                        object.traverse((child) => {
                            if (child.isMesh) {
                                child.material = child.material.clone();
                                child.material.emissive = new THREE.Color(0x000000);
                                child.userData.piece = index;
                                meshes.push(child);
                            }
                        });
                        this.pieces.set(index, { object, meshes, baseScale: object.scale.clone() });
                    }
                });
                // Centre the rosary on its bounding box.
                const box = new THREE.Box3().setFromObject(model);
                const center = box.getCenter(new THREE.Vector3());
                model.position.sub(center);
                this.size = box.getSize(new THREE.Vector3());
                this.scene.add(model);
                this.root.querySelector('[data-rosary-loading]').remove();
                this.resetView(true);
            },
            undefined,
            () => {
                this.root.querySelector('[data-rosary-loading]').textContent = this.data.ui.webgl;
            },
        );
    }

    bindPointer() {
        let down = null;
        this.canvas.addEventListener('pointerdown', (event) => {
            down = { x: event.clientX, y: event.clientY };
            this.controls.autoRotate = false;
        });
        this.canvas.addEventListener('pointerup', (event) => {
            if (!down) return;
            const moved = Math.hypot(event.clientX - down.x, event.clientY - down.y);
            down = null;
            if (moved > 6) return;
            const index = this.pick(event);
            if (index !== null) {
                const at = SEQUENCE.indexOf(index);
                this.step = index === MEDAL ? -1 : at;
                this.select(index, null);
            }
        });
        this.canvas.addEventListener('pointermove', (event) => {
            if (event.buttons) return;
            const index = this.pick(event);
            this.setHover(index);
        });
        this.canvas.addEventListener('pointerleave', () => this.setHover(null));
    }

    pick(event) {
        if (!this.model) return null;
        const rect = this.canvas.getBoundingClientRect();
        this.pointer.set(((event.clientX - rect.left) / rect.width) * 2 - 1, -((event.clientY - rect.top) / rect.height) * 2 + 1);
        this.raycaster.setFromCamera(this.pointer, this.camera);
        const hits = this.raycaster.intersectObject(this.model, true);
        const hit = hits.find((h) => h.object.userData.piece !== undefined);
        return hit ? hit.object.userData.piece : null;
    }

    setHover(index) {
        if (this.hovered === index) return;
        this.hovered = index;
        this.canvas.style.cursor = index === null ? 'grab' : 'pointer';
        this.paint();
    }

    paint() {
        this.pieces.forEach((piece, index) => {
            const color = index === this.selected ? 0x7a4b10 : index === this.hovered ? 0x3a260a : 0x000000;
            piece.meshes.forEach((mesh) => mesh.material.emissive.setHex(color));
        });
    }

    select(index, phase) {
        this.selected = index;
        this.paint();
        this.show(index, phase);
        this.focus(index);
        this.updateProgress();
    }

    show(index, phase) {
        this.info.innerHTML = renderInfo(describe(index, this.setKey, this.data, phase), this.data);
        this.info.scrollTop = 0;
    }

    go(step) {
        const next = Math.max(0, Math.min(SEQUENCE.length - 1, step));
        this.step = next;
        const index = SEQUENCE[next];
        const phase = index === MEDAL ? (next === 6 ? 'begin' : 'end') : null;
        if (this.controls) this.controls.autoRotate = false;
        this.root.querySelector('[data-rosary-autorotate]').setAttribute('aria-pressed', 'false');
        this.select(index, phase);
    }

    updateProgress() {
        const total = SEQUENCE.length;
        const current = this.step < 0 ? 0 : this.step + 1;
        this.root.querySelector('[data-rosary-progress]').textContent = fill(this.data.ui.progress, { current, total });
        this.root.querySelector('[data-rosary-bar]').style.width = `${(current / total) * 100}%`;
    }

    /** Glide the camera towards a piece. */
    focus(index) {
        const piece = this.pieces.get(index);
        if (!piece || !this.camera) return;
        const target = new THREE.Box3().setFromObject(piece.object).getCenter(new THREE.Vector3());
        const distance = index === 0 ? 3.4 : index === MEDAL ? 2.4 : 2.0;
        const direction = this.camera.position.clone().sub(this.controls.target).normalize();
        if (direction.z < 0.35) direction.set(direction.x * 0.5, direction.y * 0.5, 1).normalize();
        this.animateTo(target, target.clone().add(direction.multiplyScalar(distance)));
    }

    resetView(instant = false) {
        if (!this.size) return;
        this.selected = null;
        this.paint();
        const fov = THREE.MathUtils.degToRad(this.camera.fov);
        const fit = Math.max(this.size.y, this.size.x / this.camera.aspect) / 2 / Math.tan(fov / 2);
        const target = new THREE.Vector3(0, 0, 0);
        const position = new THREE.Vector3(0, 0.4, fit * 1.12);
        if (instant) {
            this.controls.target.copy(target);
            this.camera.position.copy(position);
        } else {
            this.animateTo(target, position);
        }
    }

    animateTo(target, position) {
        this.tween = {
            fromTarget: this.controls.target.clone(),
            fromPosition: this.camera.position.clone(),
            target,
            position,
            t: 0,
        };
    }

    resize() {
        const parent = this.canvas.parentElement;
        const width = parent.clientWidth;
        const height = parent.clientHeight;
        this.renderer.setSize(width, height, false);
        this.camera.aspect = width / height;
        this.camera.updateProjectionMatrix();
    }

    frame() {
        const delta = this.clock.getDelta();
        if (this.tween) {
            this.tween.t = Math.min(1, this.tween.t + delta / 0.9);
            const k = this.tween.t < 0.5 ? 4 * this.tween.t ** 3 : 1 - (-2 * this.tween.t + 2) ** 3 / 2;
            this.controls.target.lerpVectors(this.tween.fromTarget, this.tween.target, k);
            this.camera.position.lerpVectors(this.tween.fromPosition, this.tween.position, k);
            if (this.tween.t >= 1) this.tween = null;
        }
        // The selected piece breathes gently.
        const time = this.clock.elapsedTime;
        this.pieces.forEach((piece, index) => {
            const s = index === this.selected && index !== 0 ? 1 + Math.sin(time * 3) * 0.06 + 0.08 : 1;
            piece.object.scale.copy(piece.baseScale).multiplyScalar(s);
        });
        this.controls.update();
        this.renderer.render(this.scene, this.camera);
    }
}

function mount() {
    document.querySelectorAll('[data-rosary]').forEach((root) => {
        if (root.dataset.mounted) return;
        root.dataset.mounted = '1';
        new RosaryViewer(root);
    });
}

export { describe, SEQUENCE, PIECES };

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mount);
} else {
    mount();
}
