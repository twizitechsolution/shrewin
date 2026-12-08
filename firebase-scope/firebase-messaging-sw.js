// Empty Firebase messaging service worker stub for local development
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', () => self.clients.claim());
