var staticCacheName = "Viral24-N" + new Date().getTime();
var filesToCache = [
    '/offline',
    'https://cdnjs.cloudflare.com/ajax/libs/jquery-easy-ticker/2.0.0/jquery.easy-ticker.min.js',
    '/assets/front/js/ticker.js',
    '/assets/front/js/demo.js',
    '/assets/front/vendors/aos/dist/aos.js/aos.js',
    '/assets/front/vendors/js/vendor.bundle.base.js',
    '/assets/front/css/ticker.css',
    '/assets/front/css/style.css',
    '/assets/front/vendors/mdi/css/materialdesignicons.min.css',
    '/assets/images/icons/icon-72x72.png',
    '/assets/images/icons/icon-96x96.png',
    '/assets/images/icons/icon-128x128.png',
    '/assets/images/icons/icon-144x144.png',
    '/assets/images/icons/icon-152x152.png',
    '/assets/images/icons/icon-192x192.png',
    '/assets/images/icons/icon-384x384.png',
    '/assets/images/icons/icon-512x512.png',
];

// Cache on install
self.addEventListener("install", event => {
    this.skipWaiting();
    event.waitUntil(
        caches.open(staticCacheName)
            .then(cache => {
                return cache.addAll(filesToCache);
            })
    )
});

// Clear cache on activate
self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(cacheNames => {
            return Promise.all(
                cacheNames
                    .filter(cacheName => (cacheName.startsWith("pwa-")))
                    .filter(cacheName => (cacheName !== staticCacheName))
                    .map(cacheName => caches.delete(cacheName))
            );
        })
    )
});

// Serve from Cache
self.addEventListener("fetch", event => {
    event.respondWith(
        caches.match(event.request)
            .then(response => {
                return response || fetch(event.request);
            })
            .catch(() => {
                return caches.match('offline');
            })
    )
});

// PUSH Notification Service Worker Viral24...
'use strict';

function isFunction(obj) {
    return obj && {}.toString.call(obj) === '[object Function]';
}

function runFunctionString(funcStr) {
    if (funcStr.trim().length > 0) {
        var func = new Function(funcStr);
        if (isFunction(func)) {
            func();
        }
    }
}

self.addEventListener('message', function(event) {
    self.client = event.source;
});

self.onnotificationclose = function(event) {
    runFunctionString(event.notification.data.onClose);

    /* Tell Push to execute close callback */
    self.client.postMessage(
        JSON.stringify({
            id: event.notification.data.id,
            action: 'close'
        })
    );
};

self.onnotificationclick = function(event) {
    var link, origin, href;

    if (
        typeof event.notification.data.link !== 'undefined' &&
        event.notification.data.link !== null
    ) {
        origin = event.notification.data.origin;
        link = event.notification.data.link;
        href = origin.substring(0, origin.indexOf('/', 8)) + '/';

        /* Removes prepending slash, as we don't need it */
        if (link[0] === '/') {
            link = link.length > 1 ? link.substring(1, link.length) : '';
        }

        event.notification.close();

        /* This looks to see if the current is already open and focuses if it is */
        event.waitUntil(
            clients
                .matchAll({
                    type: 'window'
                })
                .then(function(clientList) {
                    var client, full_url;

                    for (var i = 0; i < clientList.length; i++) {
                        client = clientList[i];
                        full_url = href + link;

                        /* Covers case where full_url might be http://example.com/john and the client URL is http://example.com/john/ */
                        if (
                            full_url[full_url.length - 1] !== '/' &&
                            client.url[client.url.length - 1] === '/'
                        ) {
                            full_url += '/';
                        }

                        if (client.url === full_url && 'focus' in client) {
                            return client.focus();
                        }
                    }

                    if (clients.openWindow) {
                        return clients.openWindow('/' + link);
                    }
                })
                .catch(function(error) {
                    throw new Error(
                        'A ServiceWorker error occurred: ' + error.message
                    );
                })
        );
    }

    runFunctionString(event.notification.data.onClick);
};