/**
 * The step animations (components/process/step-animation.blade.php) run forever, and the process diagram can hold
 * thirty of them. Each one is paused while it is off screen (or inside a closed dialog), so only the few the
 * visitor can see are drawn.
 */
const animations = document.querySelectorAll('.sa');

if (animations.length > 0 && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(
        (entries) => {
            for (const { target, isIntersecting } of entries) {
                target.classList.toggle('is-paused', !isIntersecting);
            }
        },
        { rootMargin: '80px' },
    );

    animations.forEach((animation) => {
        animation.classList.add('is-paused');
        observer.observe(animation);
    });
}
