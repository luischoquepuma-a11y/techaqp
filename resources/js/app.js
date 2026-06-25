import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const scrollStoragePrefix = 'tech-aqp:scroll:';

const currentScrollKey = () => (
    `${scrollStoragePrefix}${window.location.pathname}${window.location.search}`
);

const saveScrollPosition = () => {
    sessionStorage.setItem(currentScrollKey(), JSON.stringify({
        x: window.scrollX,
        y: window.scrollY,
        savedAt: Date.now(),
    }));
};

const restoreScrollPosition = () => {
    if (!document.body.hasAttribute('data-preserve-scroll')) {
        return;
    }

    const key = currentScrollKey();
    const storedPosition = sessionStorage.getItem(key);

    if (!storedPosition) {
        return;
    }

    sessionStorage.removeItem(key);

    try {
        const position = JSON.parse(storedPosition);
        const isRecent = Date.now() - position.savedAt < 60_000;

        if (!isRecent) {
            return;
        }

        const restore = () => window.scrollTo({
            left: Number(position.x) || 0,
            top: Number(position.y) || 0,
            behavior: 'instant',
        });

        requestAnimationFrame(restore);
        window.addEventListener('load', restore, { once: true });
    } catch {
        sessionStorage.removeItem(key);
    }
};

if (document.body.hasAttribute('data-preserve-scroll')) {
    if ('scrollRestoration' in history) {
        history.scrollRestoration = 'manual';
    }

    document.addEventListener('submit', (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement)
            || event.defaultPrevented
            || form.hasAttribute('data-no-preserve-scroll')
            || form.method.toUpperCase() === 'GET') {
            return;
        }

        saveScrollPosition();
    });

    restoreScrollPosition();
}
