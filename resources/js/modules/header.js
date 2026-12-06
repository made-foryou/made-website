/**
 * The header. Once the page has scrolled it floats as two islands, with the
 * reading progress between them. Below 760px its button opens the menu over
 * the whole screen, where one group of pages at a time opens under its
 * heading. The submenus of a wide screen open in CSS; this only tells a
 * screen reader whether one is open.
 */

const SCROLLED_AFTER_PIXELS = 24;
const phoneWidth = window.matchMedia('(max-width: 760px)');

/**
 * @param {HTMLElement} header
 */
export function startHeader(header) {
    followScroll(header);
    startMobileMenu(header);
    announceSubmenus(header);
}

/**
 * @param {HTMLElement} header
 */
function followScroll(header) {
    let frame = null;

    const measure = () => {
        frame = null;

        const scrolled = window.scrollY;
        const room = document.documentElement.scrollHeight - window.innerHeight;
        const progress = room > 0 ? Math.min(1, Math.max(0, scrolled / room)) : 0;

        header.classList.toggle('is-gescrold', scrolled > SCROLLED_AFTER_PIXELS);
        header.style.setProperty('--scrol', progress.toFixed(4));
        markDarkGround(header);
    };

    const measureOnNextFrame = () => {
        frame ??= requestAnimationFrame(measure);
    };

    window.addEventListener('scroll', measureOnNextFrame, { passive: true });
    window.addEventListener('resize', measureOnNextFrame);
    window.addEventListener('load', measureOnNextFrame);
    measure();
}

/**
 * Over a dark strip or the footer the logo and the menu would be nachtgroen on
 * nachtgroen. Each island says whether the ground under its middle is dark
 * (.op-donker), and kop.css turns it krijt there.
 *
 * @param {HTMLElement} header
 */
function markDarkGround(header) {
    header.querySelectorAll('[data-island]').forEach((island) => {
        const box = island.getBoundingClientRect();

        if (box.width === 0) {
            return;
        }

        const ground = document
            .elementsFromPoint(box.left + box.width / 2, box.top + box.height / 2)
            .find((element) => !header.contains(element));

        island.classList.toggle('is-op-donker', Boolean(ground?.closest('.op-donker')));
    });
}

/**
 * @param {HTMLElement} header
 */
function startMobileMenu(header) {
    const button = header.querySelector('[data-menu-button]');
    const menu = header.querySelector('[data-mobile-menu]');

    if (!button || !menu) {
        return;
    }

    const groups = [...menu.querySelectorAll('[data-menu-group]')];
    const isOpen = () => header.classList.contains('is-open');

    const setOpen = (open) => {
        header.classList.toggle('is-open', open);
        document.documentElement.classList.toggle('menu-open', open);
        button.setAttribute('aria-expanded', String(open));
        button.setAttribute('aria-label', open ? button.dataset.labelClose : button.dataset.labelOpen);
        keepFocusInHeader(header, open);

        if (open) {
            header.style.setProperty('--scherm', `${window.innerHeight}px`);
        }
    };

    button.addEventListener('click', () => setOpen(!isOpen()));

    groups.forEach((group) => {
        group.querySelector('button')?.addEventListener('click', () => {
            const opens = !group.classList.contains('is-uit');

            groups.forEach((other) => setGroupOpen(other, other === group && opens));
        });
    });

    menu.addEventListener('click', (event) => {
        if (event.target.closest('a')) {
            setOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen()) {
            setOpen(false);
            button.focus();
        }
    });

    phoneWidth.addEventListener('change', (event) => {
        if (!event.matches && isOpen()) {
            setOpen(false);
        }
    });
}

/**
 * @param {HTMLElement} group
 * @param {boolean} open
 */
function setGroupOpen(group, open) {
    group.classList.toggle('is-uit', open);
    group.querySelector('button')?.setAttribute('aria-expanded', String(open));
}

/**
 * While the menu covers the screen, the page under it cannot be reached
 * with the keyboard or a screen reader.
 *
 * @param {HTMLElement} header
 * @param {boolean} open
 */
function keepFocusInHeader(header, open) {
    [...header.parentElement.children]
        .filter((element) => element !== header)
        .forEach((element) => {
            element.inert = open;
        });
}

/**
 * @param {HTMLElement} header
 */
function announceSubmenus(header) {
    header.querySelectorAll('.sub').forEach((submenu) => {
        const trigger = submenu.querySelector(':scope > [aria-expanded]');

        if (!trigger) {
            return;
        }

        const announce = () => {
            trigger.setAttribute('aria-expanded', String(submenu.matches(':hover, :focus-within')));
        };

        ['mouseenter', 'mouseleave', 'focusin', 'focusout'].forEach((type) => {
            submenu.addEventListener(type, () => requestAnimationFrame(announce));
        });
    });
}
