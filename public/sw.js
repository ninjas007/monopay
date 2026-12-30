self.addEventListener('install', event => {
    event.waitUntil(
        caches.open('financeflow-v2').then(cache =>
            cache.addAll([
                '/',
                '/login',
                '/manifest.webmanifest',
                '/icons/icon-192.png',
                '/icons/icon-512.png',
                '/icons/icon-maskable-512.png',
            ])
        ).then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys()
            .then(keys => Promise.all(
                keys
                    .filter(key => key.startsWith('financeflow-') && key !== 'financeflow-v2')
                    .map(key => caches.delete(key))
            ))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', event => {
    if (event.request.method !== 'GET') {
        return;
    }

    event.respondWith(
        fetch(event.request).catch(async () => {
            const cached = await caches.match(event.request);
            if (cached) {
                return cached;
            }

            if (event.request.mode === 'navigate') {
                const fallback = await caches.match('/login');
                if (fallback) {
                    return fallback;
                }
            }

            return new Response('Jaringan tidak tersedia.', {
                status: 503,
                headers: { 'Content-Type': 'text/plain; charset=utf-8' },
            });
        })
    );
});
self.addEventListener('push', event => { const data = event.data?.json() || {title:'FinanceFlow', body:'Ada pembaruan transaksi.'}; event.waitUntil(self.registration.showNotification(data.title, {body:data.body, icon:'/favicon.ico'})); });
