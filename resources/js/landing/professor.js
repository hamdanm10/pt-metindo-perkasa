import wasmUrl from '@lottiefiles/dotlottie-web/dotlottie-player.wasm?url';

/**
 * The hero scene (the professor runs a plating line) and the pieces of the same lab used as ornaments further down,
 * each played from a .lottie file into a canvas.
 *
 * The player (and its WebAssembly, served from our own build rather than a CDN) is fetched when the first canvas needs
 * it: the hero when the browser is idle, an ornament when it comes near the screen. It stops rendering by itself while
 * the canvas is off screen (`freezeOnOffscreen`). With reduced motion nothing is played: the canvas shows one frame
 * (`data-still`, else the first) as a still picture. If a file or the player fails to load, the canvas stays as it was. Without JavaScript
 * there is no picture; they are decorative only.
 */
const play = (canvas) => {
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
            player.addEventListener('load', () => {
                // The still picture of reduced motion is the frame that tells the most.
                if (reducedMotion.matches && canvas.dataset.still) {
                    player.setFrame(Number(canvas.dataset.still));
                }

                canvas.classList.remove('opacity-0');
            });
            player.addEventListener('loadError', () => player.destroy());
            reducedMotion.addEventListener('change', ({ matches }) => (matches ? player.pause() : player.play()));
        } catch {
            // The canvas stays transparent.
        }
    };

    start();
};

const hero = document.querySelector('[data-professor-canvas]');

if (hero) {
    if ('requestIdleCallback' in window) {
        window.requestIdleCallback(() => play(hero), { timeout: 2000 });
    } else {
        window.setTimeout(() => play(hero), 200);
    }
}

// A canvas that is hidden (the headline graphics on phones) never intersects, so its file is never fetched.
const near = new IntersectionObserver(
    (entries) => {
        entries
            .filter((entry) => entry.isIntersecting)
            .forEach(({ target }) => {
                near.unobserve(target);
                play(target);
            });
    },
    { rootMargin: '200px' },
);

document.querySelectorAll('canvas[data-lottie]').forEach((canvas) => near.observe(canvas));
