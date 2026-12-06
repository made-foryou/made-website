/**
 * The footer comes in once, as it scrolls into view (voet.css). Without an
 * IntersectionObserver or with reduced motion it simply stands there: only
 * then would .voet-wacht hold it back.
 */

/**
 * @param {HTMLElement} footer
 */
export function startFooter(footer) {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!('IntersectionObserver' in window) || prefersReducedMotion) {
        return;
    }

    footer.classList.add('voet-wacht');

    const observer = new IntersectionObserver((entries) => {
        if (entries.some((entry) => entry.isIntersecting)) {
            footer.classList.add('is-in');
            observer.disconnect();
        }
    }, { rootMargin: '0px 0px -12% 0px' });

    observer.observe(footer);
}
