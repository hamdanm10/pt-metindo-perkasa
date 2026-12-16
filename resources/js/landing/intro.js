import gsap from 'gsap';

/**
 * The opening screen, shown once per browser session on the home page: the headline and the way in
 * above a muted plating line. Entering (no motion preference): the monogram hangs raw on the hoist,
 * dips into the bath while the ammeter climbs, and comes out plated, dripping. The button does not
 * wait for it. Leaving: the line fades, the monogram flies to its place in the header while the ink
 * clears, and the home page starts its own entrance (`intro:closing`); `intro:closed` follows.
 */
const intro = document.getElementById('intro');

if (intro && getComputedStyle(intro).display !== 'none') {
    const root = document.documentElement;
    const button = intro.querySelector('[data-intro-close]');
    const items = intro.querySelectorAll('[data-intro-item]');
    const rest = document.querySelectorAll('header, main > :not(#intro), footer, [data-widgets]');
    const mm = gsap.matchMedia();

    window.__introReady = true;

    let closing = false;
    let closingSent = false;
    let animateClose = () => finish();

    rest.forEach((element) => element.setAttribute('inert', ''));

    // The focus goes into the dialog itself, so the bar does not react on its own. Enter and Escape work from anywhere, and Tab reaches the bar.
    const focusDialog = () => intro.focus({ preventScroll: true });

    function announceClosing() {
        if (!closingSent) {
            closingSent = true;
            document.dispatchEvent(new Event('intro:closing'));
        }
    }

    function finish() {
        announceClosing();
        root.classList.remove('intro-pending');
        gsap.set(intro, { clearProps: 'all' });
        rest.forEach((element) => element.removeAttribute('inert'));

        try {
            sessionStorage.setItem('intro-seen', '1');
        } catch (error) {}

        const main = document.getElementById('main');

        main?.setAttribute('tabindex', '-1');
        main?.focus({ preventScroll: true });
        document.dispatchEvent(new Event('intro:closed'));
    }

    function close() {
        if (closing) {
            return;
        }

        closing = true;
        animateClose();
    }

    mm.add('(prefers-reduced-motion: no-preference)', () => {
        const one = (name) => intro.querySelector(`[data-intro-${name}]`);
        const all = (name) => intro.querySelectorAll(`[data-intro-${name}]`);
        const [scene, well, hoist, mark, plate] = ['scene', 'well', 'hoist', 'mark', 'plate'].map(one);
        const texts = [...items].filter((item) => item !== scene);

        gsap.set(plate, { opacity: 0 });

        const entrance = gsap.timeline()
            .fromTo(texts, { autoAlpha: 0, y: 10 }, { autoAlpha: 1, y: 0, duration: 0.8, ease: 'power2.out', stagger: 0.08 }, 0.2)
            .fromTo(scene, { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.8, ease: 'power1.out' }, 0.1)
            .to(hoist, { yPercent: 74, duration: 1.3, ease: 'power2.inOut' }, 1)
            .fromTo(all('needle'), { rotation: 0, svgOrigin: '0 12' }, { rotation: 100, duration: 0.9, ease: 'power2.out' }, 1.9)
            .fromTo(all('ripple'), { opacity: 0.8, scale: 0.55, transformOrigin: '50% 50%' }, { opacity: 0, scale: 1.3, duration: 1.4, ease: 'power1.out', stagger: 0.25, immediateRender: false }, 1.8)
            .set(plate, { opacity: 1 }, 2.4)
            .to(hoist, { yPercent: 0, duration: 1.6, ease: 'power2.inOut' }, 2.7)
            .fromTo(all('ripple'), { opacity: 0.8, scale: 0.6 }, { opacity: 0, scale: 1.35, duration: 1.4, ease: 'power1.out', stagger: 0.25, immediateRender: false }, 3.2)
            .to(all('needle'), { rotation: 0, duration: 1, ease: 'power2.inOut' }, 3.6)
            .fromTo(plate, { backgroundPosition: '100% 0' }, { backgroundPosition: '0% 0', duration: 1.5, ease: 'power2.inOut' }, 4)
            .fromTo(all('drip'), { opacity: 0.9, y: 0 }, { opacity: 0, y: () => well.offsetHeight * 0.22, duration: 0.7, ease: 'power2.in', stagger: 0.3, repeat: 1, immediateRender: false }, 4.1)
            .call(focusDialog, null, 1);

        animateClose = () => {
            entrance.progress(1);

            const logo = document.querySelector('.header-mark');
            const from = mark.getBoundingClientRect();
            const to = logo.getBoundingClientRect();
            const ink = getComputedStyle(intro).backgroundColor;

            gsap.set(logo, { autoAlpha: 0 });
            gsap.set(well, { overflow: 'visible' });

            gsap.timeline({
                onComplete: () => {
                    gsap.set(logo, { clearProps: 'opacity,visibility' });
                    finish();
                },
            })
                .to(texts, { autoAlpha: 0, duration: 0.3, ease: 'power1.in' }, 0)
                .to([scene.querySelector('svg'), one('raw'), ...all('chain'), ...all('drip')], { autoAlpha: 0, duration: 0.4 }, 0)
                .to(mark, {
                    x: to.left + to.width / 2 - (from.left + from.width / 2),
                    y: to.top + to.height / 2 - (from.top + from.height / 2),
                    scale: to.width / from.width,
                    duration: 1,
                    ease: 'power3.inOut',
                }, 0.1)
                .to(one('flat'), { opacity: 1, duration: 0.5 }, 0.5)
                .to(intro, { backgroundColor: ink.replace('rgb(', 'rgba(').replace(')', ', 0)'), backgroundImage: 'none', duration: 0.8, ease: 'power1.inOut' }, 0.3)
                .call(announceClosing, null, 0.5);
        };
    });

    mm.add('(prefers-reduced-motion: reduce)', () => {
        gsap.set(items, { autoAlpha: 1 });
        focusDialog();
        animateClose = finish;
    });

    button?.addEventListener('click', close);

    document.addEventListener('keydown', (event) => {
        if ((event.key === 'Escape' || event.key === 'Enter') && root.classList.contains('intro-pending')) {
            close();
        }
    });
}
