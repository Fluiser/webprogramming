const CACHE_NAME = "pizza-pwa-v1";
const STATIC_ASSETS = [
    "./",
    "./index.html",
    "./catalog.html",
    "./product.html",
    "./cart.html",
    "./checkout.html",
    "./coming-soon.html",
    "./contacts.html",
    "./team.html",
    "./style.css",
    "./pwa.js",
    "./manifest.json",
    "./icons/icon-192.png",
    "./icons/icon-512.png"
];

self.addEventListener("install", (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_ASSETS))
    );
    self.skipWaiting();
});

self.addEventListener("activate", (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys
                    .filter((key) => key !== CACHE_NAME)
                    .map((key) => caches.delete(key))
            )
        )
    );
    self.clients.claim();
});

self.addEventListener("fetch", (event) => {
    const req = event.request;
    if (req.method !== "GET") {
        return;
    }

    const isStyleOrImage =
        req.destination === "style" ||
        req.destination === "image" ||
        req.url.endsWith(".css");

    if (isStyleOrImage) {
        event.respondWith(
            caches.match(req).then((cached) => {
                if (cached) {
                    return cached;
                }
                return fetch(req).then((networkResponse) => {
                    const clone = networkResponse.clone();
                    caches.open(CACHE_NAME).then((cache) => cache.put(req, clone));
                    return networkResponse;
                });
            })
        );
        return;
    }

    event.respondWith(
        caches.match(req).then((cached) => cached || fetch(req))
    );
});