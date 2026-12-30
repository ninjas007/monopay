self.addEventListener('install', event => event.waitUntil(caches.open('financeflow-v1').then(cache => cache.addAll(['/','/login','/manifest.webmanifest']))));
self.addEventListener('fetch', event => event.respondWith(fetch(event.request).catch(() => caches.match(event.request))));
self.addEventListener('push', event => { const data = event.data?.json() || {title:'FinanceFlow', body:'Ada pembaruan transaksi.'}; event.waitUntil(self.registration.showNotification(data.title, {body:data.body, icon:'/favicon.ico'})); });
