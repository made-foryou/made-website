/**
 * The cookie notice (components/site/cookie-notice.blade.php): Google Tag
 * Manager, with Google Analytics in it, loads only after "Akkoord". The choice
 * is kept in this browser for a year, after which the notice asks again;
 * "Cookie-instellingen" in the footer opens it at any time. Taking consent
 * back removes the cookies of Google Analytics and reloads the page, so the
 * container is gone.
 *
 * Without this module the notice stays hidden and nothing loads.
 */

const STORAGE_KEY = 'made-cookies';
const ACCEPTED = 'akkoord';
const REFUSED = 'geweigerd';
const KEPT_FOR_MILLISECONDS = 365 * 24 * 60 * 60 * 1000;

let containerLoaded = false;

/**
 * @param {HTMLElement} notice
 */
export function startCookies(notice) {
    const container = notice.dataset.cookies;
    const openers = document.querySelectorAll('[data-cookies-open]');
    let opener = null;

    const close = () => {
        notice.hidden = true;
        opener?.querySelector('button')?.focus();
        opener = null;
    };

    notice.querySelector('[data-cookies-accept]').addEventListener('click', () => {
        store(ACCEPTED);
        loadTagManager(container);
        close();
    });

    notice.querySelector('[data-cookies-refuse]').addEventListener('click', () => {
        const hadAccepted = containerLoaded;
        store(REFUSED);
        close();

        if (hadAccepted) {
            removeAnalyticsCookies();
            window.location.reload();
        }
    });

    openers.forEach((element) => {
        element.hidden = false;
        element.querySelector('button').addEventListener('click', () => {
            opener = element;
            notice.hidden = false;
            notice.tabIndex = -1;
            notice.focus();
        });
    });

    const choice = storedChoice();

    if (choice === ACCEPTED) {
        loadTagManager(container);
    } else if (choice === null) {
        notice.hidden = false;
    }
}

/**
 * The choice of this browser, or null when it made none or made it longer ago
 * than a year.
 *
 * @returns {string|null}
 */
function storedChoice() {
    try {
        const stored = JSON.parse(window.localStorage.getItem(STORAGE_KEY) ?? 'null');

        if (stored && [ACCEPTED, REFUSED].includes(stored.choice) && Date.now() - stored.at < KEPT_FOR_MILLISECONDS) {
            return stored.choice;
        }
    } catch {
        // No storage (a private window) or something else in it: ask again.
    }

    return null;
}

/**
 * @param {string} choice
 */
function store(choice) {
    try {
        window.localStorage.setItem(STORAGE_KEY, JSON.stringify({ choice, at: Date.now() }));
    } catch {
        // Without storage the choice holds for this page only.
    }
}

/**
 * Loads the container as Google's own snippet does. Consent covers statistics
 * only, so the storage and signals for advertising stay denied for every tag
 * of Google in it.
 *
 * @param {string} container
 */
function loadTagManager(container) {
    if (containerLoaded) {
        return;
    }

    containerLoaded = true;
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        // Google's tags read the arguments object itself, not an array.
        window.dataLayer.push(arguments);
    }

    gtag('consent', 'default', {
        analytics_storage: 'granted',
        ad_storage: 'denied',
        ad_user_data: 'denied',
        ad_personalization: 'denied',
    });
    window.dataLayer.push({ 'gtm.start': Date.now(), event: 'gtm.js' });

    const script = document.createElement('script');
    script.async = true;
    script.src = `https://www.googletagmanager.com/gtm.js?id=${encodeURIComponent(container)}`;
    document.head.append(script);
}

/**
 * Removes the cookies of Google Analytics (_ga, _ga_…, _gid), on this host and
 * on every domain above it, where Google Analytics may have set them.
 */
function removeAnalyticsCookies() {
    const names = document.cookie.split(';')
        .map((cookie) => cookie.split('=')[0].trim())
        .filter((name) => /^(_ga|_gid|_gat)/.test(name));
    const parts = window.location.hostname.split('.');
    const domains = parts.map((_, index) => parts.slice(index).join('.')).filter((domain) => domain.includes('.'));

    for (const name of names) {
        document.cookie = `${name}=; Max-Age=0; path=/`;

        for (const domain of domains) {
            document.cookie = `${name}=; Max-Age=0; path=/; domain=.${domain}`;
        }
    }
}
