import gsap from 'gsap';

/**
 * The call-to-action card. It rises and settles as it enters, a soft light drifts behind it, and
 * with a pointer the three graphics on its right lean slightly toward it.
 */
export const cta = () => {
    const card = document.querySelector('[data-cta-card]');

    if (!card) {
        return;
    }

    const glow = card.querySelector('[data-cta-glow]');
    const stack = card.querySelector('[data-cta-art]');

    gsap.from(card, {
        y: 70,
        scale: 0.95,
        autoAlpha: 0,
        duration: 1.1,
        ease: 'expo.out',
        scrollTrigger: { trigger: card, start: 'top 88%', once: true },
    });

    if (glow) {
        gsap.to(glow, { x: -60, y: 40, duration: 7, ease: 'sine.inOut', repeat: -1, yoyo: true });
    }

    if (stack && window.matchMedia('(hover: hover)').matches) {
        const moveX = gsap.quickTo(stack, 'x', { duration: 0.8, ease: 'power3.out' });
        const moveY = gsap.quickTo(stack, 'y', { duration: 0.8, ease: 'power3.out' });

        card.addEventListener('mousemove', (event) => {
            const box = card.getBoundingClientRect();

            moveX(((event.clientX - box.left) / box.width - 0.5) * -22);
            moveY(((event.clientY - box.top) / box.height - 0.5) * -16);
        });

        card.addEventListener('mouseleave', () => {
            moveX(0);
            moveY(0);
        });
    }
};
