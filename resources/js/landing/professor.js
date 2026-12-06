import wasmUrl from '@lottiefiles/dotlottie-web/dotlottie-player.wasm?url';

/**
 * The hero scene: the professor runs a plating line, played from public/animations/professor.lottie into a canvas.
 *
 * The player (and its WebAssembly, served from our own build rather than a CDN) is fetched when the browser is idle,
 * and it stops rendering by itself while the canvas is off screen (`freezeOnOffscreen`). With reduced motion the
 * animation is not played: the canvas shows its first frame as a still picture. If the file or the player fails to
 * load, the canvas stays transparent. Without JavaScript the hero simply has no picture; it is decorative only.
 */
const professorScene = () => {
    const canvas = document.querySelector('[data-professor-canvas]');

    if (!canvas) {
        return;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    const start = async () => {
        try {
            const { DotLottie } = await import('@lottiefiles/dotlottie-web');

            // Must come before the first player: an explicit URL also turns off the CDN fallback.
            DotLottie.setWasmUrl(wasmUrl);

            const player = new DotLottie({
                canvas,
                src: canvas.dataset.src,
                loop: true,
                autoplay: !reducedMotion.matches,
                renderConfig: {
                    autoResize: true,
                    freezeOnOffscreen: true,
                    // Rendering cost grows with the pixel count, and the scene is shown at most about 640 px wide.
                    devicePixelRatio: Math.min(window.devicePixelRatio || 1, 2),
                },
            });

            // A paused (reduced motion) player draws its first frame as soon as it has loaded, before any later event.
            player.addEventListener('load', () => canvas.classList.remove('opacity-0'));
            player.addEventListener('loadError', () => player.destroy());
            reducedMotion.addEventListener('change', ({ matches }) => (matches ? player.pause() : player.play()));
        } catch {
            // The canvas stays transparent.
        }
    };

    if ('requestIdleCallback' in window) {
        window.requestIdleCallback(start, { timeout: 2000 });
    } else {
        window.setTimeout(start, 200);
    }
};

professorScene();
