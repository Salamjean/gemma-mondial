{{--
    1. Bandeau affiché quand un administrateur a ouvert un hôpital (bouton pour revenir à son espace).
    2. Pour le compte hôpital : masque les liens et boutons des actions retirées par l'administrateur
       (l'action reste de toute façon bloquée côté serveur).
--}}
@php
    $guardUser = auth()->user();
    $guardImpersonating = \App\Support\HospitalPermissions::isImpersonating();
    $guardPatterns = [];
    if ($guardUser && $guardUser->role_as === 'hospital' && !$guardImpersonating && $guardUser->hospital) {
        $guardPatterns = \App\Support\HospitalPermissions::forbiddenUrlPatterns($guardUser->hospital->id);
    }
@endphp

@if ($guardImpersonating && $guardUser)
    <div id="adminImpersonationBar" role="status"
        style="position: sticky; top: 0; z-index: 2000; background: #0b2a42; color: #fff; padding: 8px 16px; display: flex; align-items: center; justify-content: center; gap: 14px; flex-wrap: wrap; font-size: 14px;">
        <span>
            <i class="fa fa-user-shield me-1" style="color:#7ee08f"></i>
            Vous agissez en tant qu'administrateur dans <b>{{ optional($guardUser->hospital)->label ?? $guardUser->name }}</b> — tous les droits.
        </span>
        <form method="POST" action="{{ route('admin.leave') }}" class="m-0">
            @csrf
            <button type="submit" class="btn btn-sm btn-light fw-bold">
                <i class="fa fa-arrow-left me-1"></i> Revenir à mon espace
            </button>
        </form>
    </div>
@endif

@if (!empty($guardPatterns))
    <script>
        (function () {
            var patterns = @json($guardPatterns).map(function (p) { return new RegExp(p); });

            function isForbidden(url) {
                if (!url) return false;
                var path;
                try { path = new URL(url, window.location.href).pathname; } catch (e) { return false; }
                return patterns.some(function (re) { return re.test(path); });
            }

            function apply(root) {
                // Liens (modifier, activer/désactiver, supprimer, ajouter…)
                root.querySelectorAll('a[href]').forEach(function (a) {
                    if (!a.dataset.guarded && isForbidden(a.getAttribute('href'))) {
                        a.dataset.guarded = '1';
                        a.style.display = 'none';
                    }
                });
                // Éléments qui portent l'adresse dans un attribut data-*
                root.querySelectorAll('[data-url], [data-href], [data-action]').forEach(function (el) {
                    var url = el.getAttribute('data-url') || el.getAttribute('data-href') || el.getAttribute('data-action');
                    if (!el.dataset.guarded && isForbidden(url)) {
                        el.dataset.guarded = '1';
                        el.style.display = 'none';
                    }
                });
                // Formulaires : champs en lecture seule et boutons d'envoi masqués
                root.querySelectorAll('form[action]').forEach(function (form) {
                    if (form.dataset.guarded || !isForbidden(form.getAttribute('action'))) return;
                    form.dataset.guarded = '1';
                    form.querySelectorAll('input, select, textarea').forEach(function (f) {
                        if (f.type !== 'hidden') f.disabled = true;
                    });
                    form.querySelectorAll('button[type="submit"], input[type="submit"], button:not([type])').forEach(function (b) {
                        b.style.display = 'none';
                    });
                    // Formulaire réduit à un simple bouton (ex. suppression) : on le masque entièrement
                    if (!form.querySelector('input:not([type="hidden"]), select, textarea')) {
                        form.style.display = 'none';
                    }
                });
            }

            function run() { apply(document); }
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', run);
            } else {
                run();
            }
            // Contenus ajoutés plus tard (tableaux paginés, fenêtres chargées en AJAX…)
            new MutationObserver(function (mutations) {
                mutations.forEach(function (m) {
                    m.addedNodes.forEach(function (n) { if (n.nodeType === 1) apply(n.parentNode || n); });
                });
            }).observe(document.documentElement, { childList: true, subtree: true });
        })();
    </script>
@endif
