/*
 * Service worker GEMMA.
 * Rend l'application installable (PWA) sans mettre en cache les pages :
 * les données médicales et les jetons CSRF doivent toujours venir du serveur.
 * Seule une page "hors connexion" est affichée si le réseau est coupé.
 */
const VERSION = "gemma-sw-v1";

self.addEventListener("install", (event) => {
  self.skipWaiting();
});

self.addEventListener("activate", (event) => {
  event.waitUntil(
    caches
      .keys()
      .then((keys) => Promise.all(keys.filter((key) => key !== VERSION).map((key) => caches.delete(key))))
      .then(() => self.clients.claim())
  );
});

const OFFLINE_PAGE = `<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>GEMMA — Hors connexion</title>
<style>
  body{margin:0;min-height:100vh;display:grid;place-items:center;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:#f8fafc;color:#0b2a42}
  .box{max-width:360px;margin:24px;padding:32px;background:#fff;border-radius:24px;box-shadow:0 10px 30px rgba(11,42,66,.08);text-align:center}
  h1{font-size:20px;margin:16px 0 8px} p{color:#475569;line-height:1.5;margin:0 0 20px}
  button{border:0;border-radius:12px;background:#007595;color:#fff;font-weight:600;padding:12px 20px;font-size:15px;cursor:pointer}
</style></head>
<body><div class="box">
  <img src="/icons/icon-192.png" alt="GEMMA" width="72" height="72">
  <h1>Pas de connexion</h1>
  <p>Vérifiez votre connexion Internet, puis réessayez.</p>
  <button onclick="location.reload()">Réessayer</button>
</div></body></html>`;

self.addEventListener("fetch", (event) => {
  const request = event.request;

  // Uniquement les navigations GET (ouverture de pages) : tout le reste passe normalement.
  if (request.method !== "GET" || request.mode !== "navigate") {
    return;
  }

  event.respondWith(
    fetch(request).catch(
      () =>
        new Response(OFFLINE_PAGE, {
          status: 503,
          headers: { "Content-Type": "text/html; charset=utf-8" },
        })
    )
  );
});
