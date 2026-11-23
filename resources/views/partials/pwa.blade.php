{{-- PWA : manifeste, icônes et enregistrement du service worker (inclus dans le <head> des layouts) --}}
<link rel="manifest" href="{{ asset('manifest.json') }}">
<meta name="theme-color" content="#007595">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="GEMMA">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(function (error) {
                console.warn('Service worker GEMMA non enregistré :', error);
            });
        });
    }
</script>
