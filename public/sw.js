/* Service Worker tur ayam petelur: halaman tetap bisa dibuka di area kandang yang sinyalnya lemah. */
const V = 'tur-v1', FOTO = 'tur-foto-v1';
const BASE = new URL('./', self.location).pathname;
const INTI = [BASE, BASE + 'data'];

self.addEventListener('install', e => {
  e.waitUntil(caches.open(V).then(c => c.addAll(INTI)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', e => {
  e.waitUntil(caches.keys().then(ks => Promise.all(ks.filter(k => k !== V && k !== FOTO).map(k => caches.delete(k)))).then(() => self.clients.claim()));
});

// HTML: ambil dari jaringan (maks. 4 detik), jika gagal pakai salinan tersimpan.
function jaringanDulu(req) {
  return new Promise(resolve => {
    let selesai = false;
    const dariCache = () => caches.match(req, { ignoreSearch: true }).then(r => r || caches.match(BASE));
    const t = setTimeout(() => dariCache().then(r => { if (r && !selesai) { selesai = true; resolve(r); } }), 4000);
    fetch(req).then(res => {
      if (res.ok) { const salin = res.clone(); caches.open(V).then(c => c.put(req, salin)); }
      if (!selesai) { selesai = true; clearTimeout(t); resolve(res); }
    }).catch(() => dariCache().then(r => { if (!selesai) { selesai = true; clearTimeout(t); resolve(r || new Response('Sedang offline. Coba lagi saat ada sinyal.', { status: 503, headers: { 'Content-Type': 'text/plain; charset=utf-8' } })); } }));
  });
}

// Foto: pakai salinan tersimpan bila ada (hemat kuota), simpan maksimal 40 foto.
function cacheDulu(req) {
  return caches.open(FOTO).then(c => c.match(req).then(r => r || fetch(req).then(res => {
    if (res.ok) {
      c.put(req, res.clone());
      c.keys().then(ks => { if (ks.length > 40) c.delete(ks[0]); });
    }
    return res;
  })));
}

self.addEventListener('fetch', e => {
  const req = e.request, url = new URL(req.url);
  if (req.method !== 'GET' || url.origin !== location.origin || url.pathname.startsWith(BASE + 'admin')) return;
  if (url.pathname.startsWith(BASE + 'uploads/')) return e.respondWith(cacheDulu(req));
  if (req.mode === 'navigate' || INTI.includes(url.pathname)) return e.respondWith(jaringanDulu(req));
});
