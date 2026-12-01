import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

const INTERVAL = 4;

/**
 * The hero professor's speech bubble: its lines take turns every few seconds. The old line lifts away, the bubble
 * grows or shrinks to fit the next line (it stays anchored at its tail), and the next line rises in. It runs only
 * while the bubble is on screen; without this script, or with reduced motion, the first line simply stays.
 */
export const professorBubble = () => {
    const bubble = document.querySelector('[data-professor-bubble]');
    const lines = bubble ? gsap.utils.toArray('[data-bubble-message]', bubble) : [];

    if (lines.length < 2) {
        return;
    }

    let current = 0;

    // offsetWidth and offsetHeight ignore the hero panel's scroll scale, so they are the bubble's own size.
    const size = () => ({ width: bubble.offsetWidth, height: bubble.offsetHeight });

    const swap = (from, to) => {
        const start = size();

        from.classList.add('hidden');
        gsap.set(from, { clearProps: 'opacity,visibility,transform' });
        to.classList.remove('hidden');
        gsap.set(to, { autoAlpha: 0, y: '0.5em' });
        gsap.set(bubble, { clearProps: 'width,height' });

        gsap.fromTo(bubble, start, {
            ...size(),
            duration: 0.5,
            ease: 'power3.inOut',
            onComplete: () => gsap.set(bubble, { clearProps: 'width,height' }),
        });
        gsap.to(to, { autoAlpha: 1, y: 0, duration: 0.55, ease: 'expo.out', delay: 0.35 });
    };

    const next = () => {
        const from = lines[current];
        current = (current + 1) % lines.length;
        const to = lines[current];

        gsap.to(from, { autoAlpha: 0, y: '-0.5em', duration: 0.25, ease: 'power2.in', onComplete: () => swap(from, to) });
    };

    const timer = gsap.timeline({ repeat: -1, paused: true }).call(next, [], INTERVAL);

    ScrollTrigger.create({
        trigger: bubble,
        start: 'top bottom',
        end: 'bottom top',
        onToggle: ({ isActive }) => timer.paused(!isActive),
    });

    return () => timer.kill();
};
