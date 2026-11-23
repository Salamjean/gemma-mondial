{{--
    Indicateur de chargement sur les boutons d'enregistrement.
    - Envoi classique : bouton désactivé + « Enregistrement… » jusqu'au rechargement de la page.
    - Envoi AJAX (formulaire qui bloque l'envoi puis appelle $.ajax) : même chose, puis retour
      à la normale quand la réponse arrive (succès ou erreur).
    - Formulaire bloqué sans appel serveur (champ manquant, confirmation) : le bouton n'est pas bloqué.
    - Formulaire envoyé par script après confirmation (form.submit()) : l'indicateur s'affiche aussi.
    Ne s'applique pas aux formulaires target="_blank" ni à ceux marqués data-no-loading.
--}}
<script>
    (function () {
        if (window.__gemmaSubmitLoading) return;
        window.__gemmaSubmitLoading = true;

        var LABEL = 'Enregistrement…';
        var SAFETY_DELAY = 60000; // réactivation de secours si rien ne se passe
        var lastClicked = null;

        function isSubmitButton(el) {
            return el && el.form && (
                (el.tagName === 'BUTTON' && (el.type === 'submit' || !el.getAttribute('type'))) ||
                (el.tagName === 'INPUT' && el.type === 'submit')
            );
        }

        function buttonFor(form) {
            if (lastClicked && lastClicked.form === form) return lastClicked;
            return form.querySelector('button[type="submit"], input[type="submit"], button:not([type])');
        }

        function skip(form) {
            return !form || form.target === '_blank' || form.hasAttribute('data-no-loading');
        }

        function lock(btn) {
            if (!btn || btn.dataset.loading) return;
            btn.dataset.loading = '1';
            btn.disabled = true;
            btn.setAttribute('aria-busy', 'true');
            if (btn.tagName === 'INPUT') {
                btn.dataset.originalValue = btn.value;
                btn.value = LABEL;
            } else {
                btn.dataset.originalHtml = btn.innerHTML;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' + LABEL;
            }
            btn._gemmaSafety = setTimeout(function () { unlock(btn); }, SAFETY_DELAY);
        }

        function unlock(btn) {
            if (!btn || !btn.dataset.loading) return;
            clearTimeout(btn._gemmaSafety);
            delete btn.dataset.loading;
            btn.disabled = false;
            btn.removeAttribute('aria-busy');
            if (btn.tagName === 'INPUT') {
                btn.value = btn.dataset.originalValue;
            } else {
                btn.innerHTML = btn.dataset.originalHtml;
            }
        }

        // Mémorise le bouton réellement cliqué (une page peut avoir plusieurs formulaires)
        document.addEventListener('click', function (e) {
            var btn = e.target.closest ? e.target.closest('button, input[type="submit"]') : null;
            if (isSubmitButton(btn)) lastClicked = btn;
        }, true);

        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (skip(form)) return;
            var btn = buttonFor(form);

            // On attend la fin des autres gestionnaires pour savoir ce qu'ils ont fait
            setTimeout(function () {
                if (!e.defaultPrevented) {
                    lock(btn); // envoi classique : la page va se recharger
                    return;
                }
                var $ = window.jQuery;
                if ($ && $.active > 0) {
                    lock(btn); // appel AJAX en cours
                    $(document).one('ajaxStop', function () { unlock(btn); });
                }
                // sinon : champ manquant ou confirmation en attente => pas de blocage
            }, 0);
        });

        // Formulaires envoyés par script après une confirmation (ex. hospitalisation)
        var nativeSubmit = HTMLFormElement.prototype.submit;
        HTMLFormElement.prototype.submit = function () {
            if (!skip(this)) lock(buttonFor(this));
            return nativeSubmit.apply(this, arguments);
        };

        // Retour arrière du navigateur : on remet les boutons dans leur état normal
        window.addEventListener('pageshow', function () {
            document.querySelectorAll('[data-loading]').forEach(unlock);
        });
    })();
</script>
