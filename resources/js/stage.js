/**
 * Shared three.js stage for the scenes modelled in Blender (scripts/blender/*.py):
 * renderer, lighting, orbit controls, a smooth camera glide and a scrubbable animation.
 */
import * as THREE from 'three';
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js';
import { RoomEnvironment } from 'three/examples/jsm/environments/RoomEnvironment.js';
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js';

export { THREE };

export class Stage {
    constructor(canvas, { fov = 35, exposure = 1.0 } = {}) {
        this.canvas = canvas;
        this.renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = exposure;
        this.renderer.outputColorSpace = THREE.SRGBColorSpace;

        this.scene = new THREE.Scene();
        const pmrem = new THREE.PMREMGenerator(this.renderer);
        this.scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
        const key = new THREE.DirectionalLight(0xfff1d6, 1.8);
        key.position.set(4, 8, 6);
        this.scene.add(key);
        const rim = new THREE.DirectionalLight(0xc9d6ff, 0.8);
        rim.position.set(-6, 4, -5);
        this.scene.add(rim);
        this.scene.add(new THREE.HemisphereLight(0xfff6e6, 0x40342a, 0.6));

        this.camera = new THREE.PerspectiveCamera(fov, 1, 0.05, 500);
        this.controls = new OrbitControls(this.camera, canvas);
        this.controls.enableDamping = true;
        this.controls.dampingFactor = 0.08;
        // The wheel scrolls the page until the reader clicks into the scene; then it zooms,
        // until the pointer leaves the scene again.
        this.controls.enableZoom = false;
        canvas.addEventListener('pointerdown', () => (this.controls.enableZoom = this.zoomable));
        canvas.addEventListener('pointerleave', () => (this.controls.enableZoom = false));
        this.zoomable = true;

        this.clock = new THREE.Clock();
        this.tween = null;
        this.onFrame = [];
        this.afterUpdate = [];
        this.overlays = [];
        this.resize();
        new ResizeObserver(() => this.resize()).observe(canvas.parentElement);
        this.renderer.setAnimationLoop(() => this.frame());
    }

    load(url) {
        return new Promise((resolve, reject) => new GLTFLoader().load(url, resolve, undefined, reject));
    }

    resize() {
        const parent = this.canvas.parentElement;
        const width = parent.clientWidth;
        const height = parent.clientHeight;
        this.renderer.setSize(width, height, false);
        this.overlays.forEach((overlay) => overlay.setSize(width, height));
        this.camera.aspect = width / height;
        this.camera.updateProjectionMatrix();
    }

    /** Glide the camera to look at `target` from `position`. */
    glide(target, position, seconds = 1.1) {
        this.tween = { fromTarget: this.controls.target.clone(), fromPosition: this.camera.position.clone(), target, position, t: 0, seconds };
    }

    place(target, position) {
        this.tween = null;
        this.controls.target.copy(target);
        this.camera.position.copy(position);
    }

    /** Normalised device coordinates of a pointer event, for raycasting. */
    pick(event, root) {
        const rect = this.canvas.getBoundingClientRect();
        const pointer = new THREE.Vector2(((event.clientX - rect.left) / rect.width) * 2 - 1, -((event.clientY - rect.top) / rect.height) * 2 + 1);
        const raycaster = new THREE.Raycaster();
        raycaster.setFromCamera(pointer, this.camera);
        return raycaster.intersectObject(root, true);
    }

    /** Calls `handler(event)` on a click that was not a drag. */
    onClick(handler) {
        let down = null;
        this.canvas.addEventListener('pointerdown', (e) => (down = { x: e.clientX, y: e.clientY }));
        this.canvas.addEventListener('pointerup', (e) => {
            if (down && Math.hypot(e.clientX - down.x, e.clientY - down.y) < 6) handler(e);
            down = null;
        });
    }

    frame() {
        const delta = Math.min(this.clock.getDelta(), 0.1);
        if (this.tween) {
            const tw = this.tween;
            tw.t = Math.min(1, tw.t + delta / tw.seconds);
            const k = tw.t < 0.5 ? 4 * tw.t ** 3 : 1 - (-2 * tw.t + 2) ** 3 / 2;
            this.controls.target.lerpVectors(tw.fromTarget, tw.target, k);
            this.camera.position.lerpVectors(tw.fromPosition, tw.position, k);
            if (tw.t >= 1) this.tween = null;
        }
        this.onFrame.forEach((fn) => fn(delta, this.clock.elapsedTime));
        this.controls.update();
        this.afterUpdate.forEach((fn) => fn());
        this.renderer.render(this.scene, this.camera);
        this.overlays.forEach((overlay) => overlay.render(this.scene, this.camera));
    }
}

/**
 * The Blender timeline as one scrubbable animation: set(t) poses everything at second t.
 */
export class Timeline {
    constructor(root, clips) {
        this.mixer = new THREE.AnimationMixer(root);
        this.actions = clips.map((clip) => {
            const action = this.mixer.clipAction(clip);
            action.play();
            return action;
        });
    }

    set(t) {
        this.actions.forEach((action) => {
            action.time = Math.max(0, Math.min(t, action.getClip().duration - 1e-4));
        });
        this.mixer.update(0);
    }
}

/** Gives a node its own copies of its materials, so it can be tinted on its own. */
export function ownMaterials(node) {
    const meshes = [];
    node.traverse((child) => {
        if (child.isMesh) {
            child.material = Array.isArray(child.material) ? child.material.map((m) => m.clone()) : child.material.clone();
            meshes.push(child);
        }
    });
    return meshes;
}

export function glow(meshes, color, strength) {
    meshes.forEach((mesh) => {
        (Array.isArray(mesh.material) ? mesh.material : [mesh.material]).forEach((m) => {
            if (!m.emissive) return;
            if (m.userData.baseEmissive === undefined) {
                m.userData.baseEmissive = m.emissive.clone();
                m.userData.baseIntensity = m.emissiveIntensity;
            }
            if (strength > 0) {
                m.emissive.set(color);
                m.emissiveIntensity = strength;
            } else {
                m.emissive.copy(m.userData.baseEmissive);
                m.emissiveIntensity = m.userData.baseIntensity;
            }
        });
    });
}
