/**
 * The right hand of the sign of the cross, drawn as line art over a skin fill (like the drawings
 * of catechism leaflets). Each drawing is a single anatomical silhouette with the inner lines of
 * the hand: finger joints, nails, palm creases. Drawn at double size and scaled by half, so the
 * local frame stays: fingers up, wrist at (0, 22).
 *
 * Positions follow the usual references:
 *  - open:  Latin cross; fingers extended and together, seen from the palm (close-up).
 *  - thumb: persignarse; the index raised and the thumb laid across it make a little cross, the
 *           other fingers folded.
 *  - three: Eastern; thumb, index and middle joined at the tips, ring and little folded into the
 *           palm.
 * Proportions: the middle finger is as long as the palm, index and ring about equal, the little
 * finger reaches the last joint of the ring finger, the thumb rises to the root of the index.
 */
const SVG_NS = 'http://www.w3.org/2000/svg';

function el(name, attrs = {}) {
    const node = document.createElementNS(SVG_NS, name);
    Object.entries(attrs).forEach(([key, value]) => node.setAttribute(key, value));
    return node;
}

const SKIN = 'var(--af-skin, var(--af-sand))';
const INK = 'var(--af-muted)';

let gradients = 0;

/** A soft skin gradient (lit from the upper left), defined once per drawing. */
function skinFill(group) {
    const id = `af-skin-${++gradients}`;
    const defs = el('defs');
    const grad = el('linearGradient', { id, x1: '0', y1: '0', x2: '1', y2: '1' });
    grad.append(el('stop', { offset: '0', 'stop-color': 'color-mix(in oklab, var(--af-skin, var(--af-sand)) 80%, white)' }));
    grad.append(el('stop', { offset: '0.55', 'stop-color': SKIN }));
    grad.append(el('stop', { offset: '1', 'stop-color': 'color-mix(in oklab, var(--af-skin, var(--af-sand)) 88%, var(--af-muted))' }));
    defs.append(grad);
    group.append(defs);
    group.dataset.fill = `url(#${id})`;
}

/** A filled part of the hand with its outline. */
function part(group, d, width = 1.8) {
    group.append(el('path', { d, fill: group.dataset.fill || SKIN, stroke: INK, 'stroke-width': width, 'stroke-linejoin': 'round', 'stroke-linecap': 'round' }));
}

/** An inner line (joint, crease, edge of a finger behind another). */
function line(group, d, opacity = 0.6, width = 1.1) {
    group.append(el('path', { d, fill: 'none', stroke: INK, 'stroke-width': width * 0.85, 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-opacity': opacity }));
}

/** A soft shadow that gives the volume (palm hollow, sides of the fingers). */
function shade(group, d, opacity = 0.1) {
    group.append(el('path', { d, fill: INK, opacity }));
}

/** A nail: a light rounded shape with its outline. */
function nail(group, d) {
    group.append(el('path', { d, fill: 'color-mix(in oklab, var(--af-surface) 60%, transparent)', stroke: INK, 'stroke-width': 1, 'stroke-opacity': 0.7, 'stroke-linejoin': 'round' }));
}

/** Open hand seen from the palm: fingers extended and together, the thumb a little apart. */
function openHand(g) {
    part(g, [
        // Wrist and the outer edge of the palm.
        'M-19 52 C-19.6 44 -23 36 -26 26 C-28.4 18 -28.6 8 -28 -2',
        // Little finger, tapering to a rounded tip.
        'C-27.6 -10 -26.6 -18 -25.8 -24 C-25.2 -29 -22.8 -31.6 -20.6 -31.6 C-18.2 -31.6 -16.6 -29.4 -16.4 -26',
        // Ring finger.
        'C-16.2 -32 -15.6 -38 -14.6 -42 C-13.8 -46 -11.4 -48 -9 -48 C-6.4 -48 -4.4 -46 -3.8 -42.4',
        // Middle finger, the longest.
        'C-3.4 -47 -2.6 -51 -1 -53 C0.4 -54.8 2.2 -55.4 4 -55.4 C6 -55.4 8 -54 8.8 -51 C9.4 -49 9.6 -47.6 9.6 -46',
        // Index finger and its outer side down to the web of the thumb.
        'C10.6 -48.6 12.8 -50 15 -50 C17.6 -50 20 -48 20.6 -44 C21.4 -38 22 -26 22.4 -14 C22.6 -10 22.8 -7 23.2 -5',
        // Thumb, a little apart: inner side, tip, outer side and the ball of the thumb.
        'C24 -8 26 -12.4 28.8 -15.6 C31 -18.2 34.6 -18.8 36.8 -16.4 C39 -14 38.6 -10 37.6 -6',
        'C35.6 2 33 10 31 18 C29 28 24 38 20.6 52 Z',
    ].join(' '));
    // Shadows: between the fingers, under the thumb and along the edge of the palm.
    shade(g, 'M-16.4 -26 C-16.2 -16 -16 -8 -15.6 -2 L-14 -2 C-14.4 -10 -14.6 -18 -14.6 -26 Z M-3.8 -42.4 C-3.4 -28 -3.2 -14 -3 -5 L-1.4 -5 C-1.8 -16 -2 -30 -2.2 -42 Z M9.6 -46 C9.8 -30 9.8 -16 9.8 -4 L11.4 -4 C11.4 -16 11.2 -32 11 -46 Z', 0.07);
    shade(g, 'M-28 -2 C-28.6 8 -28.4 18 -26 26 C-23 36 -19.6 44 -19 52 L-15 52 C-17 42 -21 32 -22.6 22 C-23.8 14 -24 6 -23.6 -2 Z', 0.07);
    shade(g, 'M21 4 C14 12 12 26 15 40 L20.6 52 C24 38 29 28 31 18 C28 12 24 6 21 4 Z', 0.05);
    // Lines between the fingers.
    line(g, 'M-16.4 -26 C-16.2 -16 -16.1 -8 -15.8 -3 M-3.8 -42.4 C-3.5 -28 -3.3 -14 -3.2 -6 M9.6 -46 C9.8 -30 9.9 -16 9.9 -5', 0.55, 1.2);
    // Creases where the fingers meet the palm.
    line(g, 'M-26.8 2.6 C-23 0.6 -19.6 -0.4 -16.2 -1.6 M-15.6 -2.6 C-11.6 -4.2 -7.4 -4.6 -3.4 -5 M-2.8 -5.4 C1.4 -6 5.6 -5.6 9.6 -4.8 M10.2 -4.4 C14 -4 18 -3 22 -1.4', 0.5, 1.1);
    // Joints of the fingers (two creases each).
    line(g, [
        'M-25.6 -11 q4.4 1.6 8.6 -0.2 M-25.2 -21 q4 1.2 7.8 -0.2',
        'M-14.8 -18 q5 1.6 10.4 0 M-14.6 -32 q4.8 1.4 10 0',
        'M-2.4 -21 q5.4 1.6 11.2 0 M-2 -38 q5 1.4 10.4 0',
        'M10.8 -18 q5 1.6 10.6 0 M11 -33 q4.6 1.4 9.6 0',
    ].join(' '), 0.42, 1);
    // Thumb: its joint and the crease round the ball of the thumb (life line).
    line(g, 'M27 -6.6 q5 2 10.4 0.4', 0.42, 1);
    line(g, 'M22 2 C15 12 12.4 26 15 40', 0.5, 1.2);
    // Heart line and head line.
    line(g, 'M-27.4 9 C-19 5 -9 4 1 2.6 C5 2 8.6 0.6 11 -1.4', 0.5, 1.2);
    line(g, 'M21.6 4 C12 8.4 -1 11 -13 17', 0.45, 1.1);
    // Creases of the wrist.
    line(g, 'M-17.8 46 C-6 48.4 7 48.4 19.4 45.6', 0.35, 1);
}

/** Persignarse: the index raised and the thumb laid across it make a little cross; the other
 * three fingers are folded into the palm. */
function thumbCross(g) {
    part(g, [
        // Wrist and outer edge of the palm, then the knuckles of the folded fingers.
        'M-19 52 C-19.6 44 -23 36 -26 26 C-28.4 18 -28.6 10 -27.6 2',
        'C-27 -4 -23.6 -7 -19.8 -6 C-18.4 -10 -13.4 -11.6 -9.8 -9 C-8 -12.4 -2 -13.6 1.6 -11 C4.4 -12 7.4 -11.6 9.4 -10',
        // The index finger raised, tapering to its tip.
        'C9.6 -20 10 -32 10.8 -40 C11.4 -45.6 13.4 -48.4 16 -48.4 C18.8 -48.4 20.6 -45.6 21 -40 C21.6 -30 22.2 -18 22.6 -8',
        // Side of the palm under the thumb, to the wrist.
        'C23.6 0 26.4 8 27.6 16 C28.6 26 24 38 20.6 52 Z',
    ].join(' '));
    shade(g, 'M-27.6 2 C-28.6 10 -28.4 18 -26 26 C-23 36 -19.6 44 -19 52 L-15 52 C-17 42 -21 32 -22.6 22 C-23.6 14 -23.6 8 -23 2 Z', 0.07);
    line(g, 'M12.4 -37 q4 1.4 8 0', 0.42, 1);
    // Folded little, ring and middle fingers: the backs of the fingers, the tips on the palm.
    part(g, 'M-27 -1 C-27.6 6 -25.6 13 -21.6 14.6 C-18 16 -15.8 13 -16.2 9 C-16.6 4 -17.6 -2 -19.8 -6 C-23 -6.4 -26.2 -4.6 -27 -1 Z', 1.5);
    part(g, 'M-18.4 -4 C-19 4 -16.4 13.6 -11.4 15.4 C-7.2 16.6 -4.8 13 -5.4 8.6 C-6 3 -7 -3.6 -9.8 -9 C-13.6 -9.4 -17.4 -7.6 -18.4 -4 Z', 1.5);
    part(g, 'M-6.4 -6 C-7 3 -4.4 13 0.8 15 C5 16.2 7.6 12.4 7 8 C6.4 2 5 -5 1.6 -11 C-2 -11.4 -5.6 -9.4 -6.4 -6 Z', 1.5);
    nail(g, 'M-23.4 9.4 C-23.6 12.4 -21.6 14 -19.4 13.6 C-18 11.6 -18.2 9 -19.8 7.6 C-21.4 7.2 -23 7.8 -23.4 9.4 Z');
    nail(g, 'M-14 9.6 C-14.2 12.8 -12 14.4 -9.6 14 C-8 11.8 -8.2 9 -10 7.6 C-11.8 7.2 -13.6 7.8 -14 9.6 Z');
    nail(g, 'M-2.6 9.2 C-2.8 12.4 -0.6 14 1.8 13.6 C3.4 11.4 3.2 8.6 1.4 7.2 C-0.4 6.8 -2.2 7.4 -2.6 9.2 Z');
    line(g, 'M-24.6 -1.6 q2.4 1 4.6 0 M-15.6 -4.6 q2.6 1 5 0 M-3.6 -6.6 q2.6 1 5 0', 0.4, 1);
    // Palm under the folded fingers and the creases of the wrist.
    line(g, 'M-25.6 24 C-14 20 -2 21 13 19', 0.45, 1.1);
    line(g, 'M-17.8 46 C-6 48.4 7 48.4 19.4 45.6', 0.35, 1);
    // The thumb rises from its ball, bends at the knuckle and lies across the index.
    part(g, [
        'M27 30 C31 18 30 4 26.6 -8 C25.4 -14 24 -19.6 22.4 -22.6 C21 -25 18.6 -26.4 15 -26.4',
        'L1 -26.4 C-3.6 -26.4 -6 -23.8 -6 -20.8 C-6 -17.8 -3.6 -15.2 0.6 -15.2',
        'L10.4 -15 C13.6 -14.8 15.4 -12 15.8 -6 C16.4 4 17 14 18.6 22 C20.6 28 24 31 27 30 Z',
    ].join(' '));
    nail(g, 'M-4.6 -20.8 C-4.6 -23.4 -2.8 -25 -0.2 -25 L3.6 -25 C4.6 -22.8 4.6 -19 3.6 -16.6 L-0.2 -16.6 C-2.8 -16.6 -4.6 -18.4 -4.6 -20.8 Z');
    line(g, 'M9.2 -26 q-1.2 5.4 0 10.8', 0.42, 1);
    line(g, 'M16.6 -6 C13.6 4 13 16 15 28', 0.45, 1.1);
    shade(g, 'M16 -6 C16.4 4 17 14 18.6 22 C20.6 28 24 31 27 30 C24 26 21 18 20 8 C19.6 2 18.6 -4 16 -6 Z', 0.06);
    // A faint golden light where thumb and index cross.
    g.append(el('circle', { cx: 16, cy: -20.8, r: 8, fill: 'var(--af-accent)', opacity: 0.1 }));
}

/** Eastern: thumb, index and middle joined at the tips (the Trinity); ring and little fingers
 * folded into the palm (the two natures of Christ). Seen from the palm, like the other hands. */
function threeFingers(g) {
    part(g, [
        // Wrist and outer edge of the palm, then the knuckles of the folded little and ring fingers.
        'M-19 52 C-19.6 44 -23 36 -26 26 C-28.4 18 -28.6 10 -27.6 2',
        'C-27 -4 -23.6 -7 -19.8 -6 C-18.4 -10 -13.4 -11.6 -9.8 -9 C-8.8 -10.2 -7.6 -10.8 -6.6 -11',
        // Middle and index fingers rise and bend forward at the middle joint: a rounded crown.
        'C-7.8 -18 -7.6 -26 -5.8 -31.4 C-3.8 -36.8 0.6 -39.4 5 -39 C8.4 -41 13.6 -40.8 17.2 -37.6',
        'C20.6 -34.4 22 -28 21.8 -20 C21.8 -14 22.2 -10.4 22.6 -8',
        // Side of the palm under the thumb, to the wrist.
        'C23.6 0 26.4 8 27.6 16 C28.6 26 24 38 20.6 52 Z',
    ].join(' '));
    shade(g, 'M-27.6 2 C-28.6 10 -28.4 18 -26 26 C-23 36 -19.6 44 -19 52 L-15 52 C-17 42 -21 32 -22.6 22 C-23.6 14 -23.6 8 -23 2 Z', 0.07);
    // The bent fingers: the middle joints at the top, the line between them, and the last
    // phalanges curling down towards the viewer with the pads at the bottom.
    line(g, 'M-4.6 -31.6 q4.4 -2.6 9.4 -1.6 M6 -33.4 q5.4 -2.6 11.4 -0.4', 0.45, 1);
    line(g, 'M5 -39 C4.6 -34 4.6 -30 4.8 -26', 0.55, 1.2);
    part(g, 'M-6.6 -27.6 C-7.6 -22 -5.8 -17.4 -2 -16.8 C1.4 -16.4 3.8 -19 4.4 -22.6 C4.8 -25 4.8 -27.4 4.6 -29.4 C1 -31.4 -3.4 -30.8 -6.6 -27.6 Z', 1.5);
    part(g, 'M4.6 -29.4 C4.2 -24 6 -19.2 9.8 -18.6 C13.6 -18.2 16 -21.4 16.6 -25.4 C16.8 -27.4 16.8 -29.4 16.4 -31 C12.6 -32.8 8.2 -32 4.6 -29.4 Z', 1.5);
    shade(g, 'M-6 -26 C-6 -21 -4.4 -18 -2 -17.6 C-4 -19.6 -4.6 -23 -4.2 -27 Z M5.4 -27.4 C5.6 -22.6 7.4 -19.6 9.8 -19.2 C7.8 -21.2 7.2 -24.6 7.4 -28.4 Z', 0.07);
    // Folded ring and little fingers: the backs of the fingers, the tips on the palm.
    part(g, 'M-27 -1 C-27.6 6 -25.6 13 -21.6 14.6 C-18 16 -15.8 13 -16.2 9 C-16.6 4 -17.6 -2 -19.8 -6 C-23 -6.4 -26.2 -4.6 -27 -1 Z', 1.5);
    part(g, 'M-18.4 -4 C-19 4 -16.4 13.6 -11.4 15.4 C-7.2 16.6 -4.8 13 -5.4 8.6 C-6 3 -6.4 -3.6 -6.4 -9.6 C-10 -10.6 -16.4 -8.6 -18.4 -4 Z', 1.5);
    nail(g, 'M-23.4 9.4 C-23.6 12.4 -21.6 14 -19.4 13.6 C-18 11.6 -18.2 9 -19.8 7.6 C-21.4 7.2 -23 7.8 -23.4 9.4 Z');
    nail(g, 'M-14 9.6 C-14.2 12.8 -12 14.4 -9.6 14 C-8 11.8 -8.2 9 -10 7.6 C-11.8 7.2 -13.6 7.8 -14 9.6 Z');
    line(g, 'M-24.6 -1.6 q2.4 1 4.6 0 M-15.6 -4.6 q2.6 1 5 0', 0.4, 1);
    // Palm and the creases of the wrist.
    line(g, 'M-25.6 24 C-14 20 -2 21 13 19', 0.45, 1.1);
    line(g, 'M-17.8 46 C-6 48.4 7 48.4 19.4 45.6', 0.35, 1);
    // The thumb rises from its ball, upright in front of the fingers, and presses its tip against
    // their pads; its nail faces the viewer.
    part(g, [
        'M27 30 C31.4 18 31.6 4 28.6 -4 C26.4 -10 22 -15.4 16.6 -19.4 C12.6 -22.4 7.6 -24.4 4.2 -23',
        'C1 -21.6 0.6 -17 3.2 -14.8 C6.6 -12 11.6 -10.6 14.6 -7.6 C17.4 -4 17 8 18.6 22 C20.6 28 24 31 27 30 Z',
    ].join(' '));
    nail(g, 'M4.8 -21.2 C7.4 -22.6 11.2 -21.6 13 -19.2 C12.2 -16.4 9 -15 6 -15.8 C4.2 -17 3.8 -19.6 4.8 -21.2 Z');
    line(g, 'M20 -14 q4 2.6 8.2 2', 0.42, 1);
    line(g, 'M16.6 -4 C13.6 6 13 16 15 28', 0.45, 1.1);
    shade(g, 'M15 -6 C16.4 2 17 14 18.6 22 C20.6 28 24 31 27 30 C24 26 21 18 20 8 C19.6 2 18 -3 15 -6 Z', 0.06);
    // A faint golden light where the three tips meet.
    g.append(el('circle', { cx: 6, cy: -20, r: 8, fill: 'var(--af-accent)', opacity: 0.1 }));
}

export const HAND_SHAPES = { open: openHand, thumb: thumbCross, three: threeFingers };

/** Draws the hand of the given shape into the group, replacing what was there. */
export function drawHand(group, shape) {
    group.replaceChildren();
    const g = el('g', { transform: 'scale(0.5)' });
    skinFill(g);
    (HAND_SHAPES[shape] || openHand)(g);
    group.append(g);
}
