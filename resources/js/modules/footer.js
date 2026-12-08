/**
 * The footer comes in once, as it scrolls into view (voet.css). Without an
 * IntersectionObserver, with reduced motion or in the edit mode of the CMS
 * (no .beweging on <html>) it simply stands there: only then would
 * .voet-wacht hold it back.
 */

/**
 * @param {HTMLElement} footer
 */
export function startFooter(footer) {
    const moves = document.documentElement.classList.contains('beweging')
        && !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!('IntersectionObserver' in window) || !moves) {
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
