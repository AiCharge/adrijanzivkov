/*
 * Makes the site installable and keeps it usable on a weak connection.
 * Pages always come from the network first, so nothing goes stale. Built files (their names change with every build)
 * are kept once seen. Images are shown from the cache at once but checked again in the background, because an image
 * can be replaced under the same name (a supporter's logo, a mentor's photo); kept forever, the old one would stay.
 * Forms, the admin and other sites are left alone.
 * Raise VERSION to throw away everything this worker has kept.
 */
const VERSION = 'v2';
const PAGES = `pages-${VERSION}`;
const ASSETS = `assets-${VERSION}`;

self.addEventListener('install', () => self.skipWaiting());

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches
            .keys()
            .then((keys) => Promise.all(keys.filter((key) => !key.endsWith(VERSION)).map((key) => caches.delete(key))))
            .then(() => self.clients.claim()),
    );
});

self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);

    if (request.method !== 'GET' || url.origin !== self.location.origin || url.pathname.startsWith('/admin')) {
        return;
    }

    if (request.mode === 'navigate' || request.headers.get('X-Inertia')) {
        event.respondWith(
            fetch(request)
                .then((response) => {
                    if (response.ok && !request.headers.get('X-Inertia')) {
                        const copy = response.clone();
                        caches.open(PAGES).then((cache) => cache.put(request, copy));
                    }

                    return response;
                })
                .catch(() => caches.match(request).then((cached) => cached || caches.match('/'))),
        );

        return;
    }

    if (url.pathname.startsWith('/build/')) {
        event.respondWith(caches.match(request).then((cached) => cached || fetchAndKeep(request)));

        return;
    }

    if (url.pathname.startsWith('/images/') || url.pathname.startsWith('/icons/')) {
        const fresh = fetchAndKeep(request);
        event.waitUntil(fresh.catch(() => undefined));
        event.respondWith(caches.match(request).then((cached) => cached || fresh));
    }
});

/** Fetches a file and keeps a copy of a good answer for the next visit. */
function fetchAndKeep(request) {
    return fetch(request).then((response) => {
        if (response.ok) {
            const copy = response.clone();
            caches.open(ASSETS).then((cache) => cache.put(request, copy));
        }

        return response;
    });
}
