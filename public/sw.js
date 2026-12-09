// Service worker do PWA SciBlock.
// As páginas são autenticadas e dinâmicas, então NÃO são cacheadas: tudo vai para a rede.
// Só a página offline e os ícones ficam em cache, para mostrar um aviso quando não houver conexão.
const CACHE = 'sciblock-pwa-v1';
const OFFLINE_URL = '/offline.html';
const PRECACHE = [OFFLINE_URL, '/pwa/icon-192.png'];

self.addEventListener('install', (event) => {
    event.waitUntil(caches.open(CACHE).then((cache) => cache.addAll(PRECACHE)));
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k))))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    if (event.request.mode !== 'navigate') return; // assets e requisições AJAX seguem o fluxo normal do navegador
    event.respondWith(fetch(event.request).catch(() => caches.match(OFFLINE_URL)));
});
