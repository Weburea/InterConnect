/**
 * InterConnect — Dynamic Animated Favicon
 *
 * Draws the InterConnect brand logo on an off-screen canvas and animates
 * its colors in a smooth neon pulse (Purple → White → Dark → Purple).
 * The canvas is exported as a data URL and written to the <link rel="icon">
 * element on every animation frame (throttled to ~12fps for tab performance).
 *
 * Color palette:
 *   Neon Purple  #4F47E6
 *   Light Purple #8B83FF
 *   White        #FFFFFF
 *   Deep Dark    #191C1D
 */
(function () {
    'use strict';

    /* ─── Config ─────────────────────────────────────────── */
    const SIZE        = 64;          // canvas resolution (px)
    const FPS         = 20;          // updates per second
    const CYCLE_MS    = 3000;        // full colour-cycle duration (ms)
    const INTERVAL_MS = 1000 / FPS;

    /* ─── Colour helpers ─────────────────────────────────── */
    function hexToRgb(hex) {
        const r = parseInt(hex.slice(1, 3), 16);
        const g = parseInt(hex.slice(3, 5), 16);
        const b = parseInt(hex.slice(5, 7), 16);
        return [r, g, b];
    }

    function lerpColour(c1, c2, t) {
        return [
            Math.round(c1[0] + (c2[0] - c1[0]) * t),
            Math.round(c1[1] + (c2[1] - c1[1]) * t),
            Math.round(c1[2] + (c2[2] - c1[2]) * t),
        ];
    }

    function rgbToHex([r, g, b]) {
        return '#' + [r, g, b].map(v => v.toString(16).padStart(2, '0')).join('');
    }

    /**
     * Given a t ∈ [0, 1] drive through three keyframes:
     *   0.0 → 0.33  Purple → White
     *   0.33 → 0.67 White  → Dark
     *   0.67 → 1.0  Dark   → Purple
     */
    const PURPLE = hexToRgb('#4F47E6');
    const LIGHT  = hexToRgb('#FFFFFF');
    const DARK   = hexToRgb('#191C1D');
    const ACCENT = hexToRgb('#8B83FF'); // subtle secondary path tint

    function neonColour(t) {
        // primary shape colour
        let primary;
        if (t < 0.33) {
            primary = lerpColour(PURPLE, LIGHT, t / 0.33);
        } else if (t < 0.67) {
            primary = lerpColour(LIGHT, DARK, (t - 0.33) / 0.34);
        } else {
            primary = lerpColour(DARK, PURPLE, (t - 0.67) / 0.33);
        }

        // secondary (slightly offset by 120°/cycle)
        const t2 = (t + 0.33) % 1;
        let secondary;
        if (t2 < 0.33) {
            secondary = lerpColour(ACCENT, LIGHT, t2 / 0.33);
        } else if (t2 < 0.67) {
            secondary = lerpColour(LIGHT, DARK, (t2 - 0.33) / 0.34);
        } else {
            secondary = lerpColour(DARK, ACCENT, (t2 - 0.67) / 0.33);
        }

        return { primary: rgbToHex(primary), secondary: rgbToHex(secondary) };
    }

    /* ─── Canvas setup ───────────────────────────────────── */
    const canvas  = document.createElement('canvas');
    canvas.width  = SIZE;
    canvas.height = SIZE;
    const ctx = canvas.getContext('2d');

    /* ─── SVG paths (from logo_color.svg, viewBox 0 0 340 166) ──
     *
     *  We scale from 340×166 → 64×64 (fit with padding).
     *  Scale factor: 64 / max(340, 166) ≈ 0.1882, but we want some
     *  padding so we use ~0.17 and centre the result.
     */
    const ORIG_W = 340;
    const ORIG_H = 166;
    const PAD    = 3;
    const scale  = Math.min((SIZE - PAD * 2) / ORIG_W, (SIZE - PAD * 2) / ORIG_H);
    const ox     = (SIZE - ORIG_W * scale) / 2;
    const oy     = (SIZE - ORIG_H * scale) / 2;

    /**
     * Build a Path2D that represents a scaled version of an SVG path string.
     * We apply the transform via ctx.setTransform before drawing, so the
     * Path2D is defined in the original SVG coordinate space.
     */
    // Small dot (top of logo) — circle approximated via arc
    const dotCx = 194.905, dotCy = 23.16, dotR = 23.16;

    // Main brand shape
    const mainD = new Path2D(
        'M 339.125 108.11 ' +
        'C 339.14 115.26 337.266 122.286 333.694 128.479 ' +
        'C 330.121 134.672 324.977 139.812 318.781 143.379 ' +
        'C 312.584 146.946 305.556 148.813 298.407 148.792 ' +
        'C 291.257 148.771 284.24 146.863 278.065 143.26 V 143.16 ' +
        'C 275.208 141.576 272.572 139.623 270.225 137.35 V 137.26 ' +
        'C 265.659 132.895 262.226 127.482 260.225 121.49 ' +
        'C 251.49 110.354 240.359 101.33 227.657 95.086 ' +
        'C 214.956 88.8423 201.011 85.5402 186.859 85.4249 ' +
        'C 172.707 85.3096 158.71 88.3841 145.909 94.42 ' +
        'C 133.107 100.456 121.83 109.298 112.915 120.29 ' +
        'C 110.615 131.27 105.056 141.3 96.9651 149.07 V 149.16 ' +
        'C 95.5425 150.545 94.0327 151.838 92.4451 153.03 ' +
        'C 82.4708 160.886 70.1632 165.193 57.4672 165.273 ' +
        'C 44.7713 165.352 32.4108 161.199 22.339 153.469 ' +
        'C 12.2672 145.739 5.0584 134.873 1.85167 122.588 ' +
        'C -1.35506 110.304 -0.376861 97.3008 4.63173 85.6343 ' +
        'C 9.64032 73.9677 18.3937 64.3028 29.5086 58.1667 ' +
        'C 40.6236 52.0306 53.4664 49.7731 66.0076 51.7511 ' +
        'C 78.5488 53.7292 90.0733 59.8298 98.76 69.0891 ' +
        'C 107.447 78.3484 112.8 90.2383 113.975 102.88 ' +
        'C 122.836 92.374 133.887 83.9326 146.354 78.1477 ' +
        'C 158.822 72.3627 172.403 69.3741 186.147 69.3913 ' +
        'C 199.891 69.4084 213.465 72.431 225.918 78.247 ' +
        'C 238.37 84.063 249.4 92.5319 258.235 103.06 ' +
        'C 259.547 92.8297 264.703 83.4819 272.655 76.9139 ' +
        'C 280.608 70.346 290.762 67.0502 301.056 67.6954 ' +
        'C 311.349 68.3406 321.012 72.8785 328.083 80.388 ' +
        'C 335.153 87.8975 339.101 97.816 339.125 108.13 Z'
    );

    /* ─── Draw one frame ─────────────────────────────────── */
    function drawFrame(colours) {
        ctx.clearRect(0, 0, SIZE, SIZE);

        // Apply scale + centering transform
        ctx.save();
        ctx.translate(ox, oy);
        ctx.scale(scale, scale);

        // Main brand shape
        ctx.fillStyle = colours.primary;
        ctx.fill(mainD);

        // Small dot
        ctx.beginPath();
        ctx.arc(dotCx, dotCy, dotR, 0, Math.PI * 2);
        ctx.fillStyle = colours.secondary;
        ctx.fill();

        ctx.restore();
    }

    /* ─── Favicon link reference ─────────────────────────── */
    function getFaviconLink() {
        let link = document.querySelector('link[rel="icon"]');
        if (!link) {
            link = document.createElement('link');
            link.rel  = 'icon';
            link.type = 'image/png';
            document.head.appendChild(link);
        }
        return link;
    }

    /* ─── Animation loop ─────────────────────────────────── */
    let lastFrameTime = 0;
    const faviconLink = getFaviconLink();

    function animate(timestamp) {
        if (timestamp - lastFrameTime >= INTERVAL_MS) {
            const t = (timestamp % CYCLE_MS) / CYCLE_MS;  // 0 → 1
            const colours = neonColour(t);
            drawFrame(colours);
            faviconLink.href = canvas.toDataURL('image/png');
            lastFrameTime = timestamp;
        }
        requestAnimationFrame(animate);
    }

    // Kick off animation when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => requestAnimationFrame(animate));
    } else {
        requestAnimationFrame(animate);
    }

})();
