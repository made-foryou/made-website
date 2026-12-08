/**
 * Every strip but the hero at the top comes in along with the scroll
 * (components/beweging.css). Each moving part gets its progress in --t, from
 * 0s to 1s: it starts as its top passes 96% of the window and stands in place
 * at 54%. Scrolling back up undoes it, and at the bottom of the page all is in
 * place. What already stands in the window when the page opens plays in on
 * its own, from the top down.
 *
 * On a wide screen the parts of a timeline (data-tijdlijn) measure from its
 * top and follow each other, each in its own phase ("start,length" in
 * data-fase); on a phone every part measures from its own place.
 *
 * Without .beweging on <html> (the edit mode of the CMS) or with reduced
 * motion nothing moves, and without this module every strip simply stands.
 */

const MOVING_PARTS = [
    ':is([class^="an-"], [class*=" an-"]):not(.an-tekst)',
    '.an-tekst > :is(p, h3, .tabelwrap)',
    '.an-tekst li',
    '.an-tekst tr',
].join(', ');

const STARTS_AT = 0.96;
const STANDS_OVER = 0.42;
const TIMELINE_STARTS_AT = 0.8;
const EASING = 0.18;
const PLAY_IN_MILLISECONDS = 800;

const phone = window.matchMedia('(max-width: 760px)');

/**
 * @param {HTMLElement} main
 */
export function startStrips(main) {
    const moves = document.documentElement.classList.contains('beweging')
        && !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!moves) {
        return;
    }

    const strips = [...main.children].filter((strip) => strip.matches('.strook:not(.hero:first-child)'));
    const parts = strips.flatMap((strip) => [...strip.querySelectorAll(MOVING_PARTS)])
        .map((element) => ({ element, progress: null, playsInFrom: 0 }));

    if (parts.length === 0) {
        return;
    }

    strips.forEach((strip) => strip.classList.add('scrub'));

    let frame = null;
    const measureOnNextFrame = () => {
        frame ??= requestAnimationFrame((now) => {
            frame = null;

            if (follow(parts, now)) {
                measureOnNextFrame();
            }
        });
    };

    window.addEventListener('scroll', measureOnNextFrame, { passive: true });
    window.addEventListener('resize', measureOnNextFrame);
    window.addEventListener('load', measureOnNextFrame);
    measureOnNextFrame();
}

/**
 * Moves every part a step towards where the scroll wants it.
 *
 * @param {{ element: HTMLElement, progress: number|null, playsInFrom: number }[]} parts
 * @param {number} now
 * @returns {boolean} whether a part is still on its way
 */
function follow(parts, now) {
    const windowHeight = window.innerHeight;
    const atBottom = window.scrollY + windowHeight >= document.documentElement.scrollHeight - 2;
    let underway = false;

    for (const part of parts) {
        const goal = atBottom ? 1 : goalOf(part.element, windowHeight);
        let progress;

        if (part.progress === null && goal > 0) {
            const top = clamp(part.element.getBoundingClientRect().top / windowHeight);
            part.playsInFrom = now + 200 + top * 600;
        }

        if (part.playsInFrom) {
            const playedIn = (now - part.playsInFrom) / PLAY_IN_MILLISECONDS;

            if (playedIn >= 1) {
                part.playsInFrom = 0;
                progress = goal;
            } else {
                progress = goal * Math.max(0, playedIn);
                underway = true;
            }
        } else {
            progress = part.progress === null ? goal : part.progress + (goal - part.progress) * EASING;

            if (Math.abs(goal - progress) < 0.002) {
                progress = goal;
            } else {
                underway = true;
            }
        }

        if (progress !== part.progress) {
            part.progress = progress;
            part.element.style.setProperty('--t', `${progress.toFixed(3)}s`);
        }
    }

    return underway;
}

/**
 * Where the scroll wants a part: 0 before it starts, 1 once it stands.
 *
 * @param {HTMLElement} element
 * @param {number} windowHeight
 */
function goalOf(element, windowHeight) {
    const phase = phone.matches ? null : element.dataset.fase;

    if (phase) {
        const [start, length] = phase.split(',').map(Number);
        const top = (element.closest('[data-tijdlijn]') ?? element).getBoundingClientRect().top;
        const passed = (windowHeight * TIMELINE_STARTS_AT - top) / (windowHeight * STANDS_OVER);

        return clamp((passed - start) / length);
    }

    return clamp((windowHeight * STARTS_AT - element.getBoundingClientRect().top) / (windowHeight * STANDS_OVER));
}

/**
 * @param {number} value
 */
function clamp(value) {
    return Math.min(1, Math.max(0, value));
}
