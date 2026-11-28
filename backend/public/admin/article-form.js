/*
 * Lignes ajoutées et retirées du formulaire d'article.
 *
 * Ce code vivait dans un <script> au bas du Blade. La CSP bloquante
 * (docs/SECURITE.md) refuse les scripts en ligne : servi par la même origine,
 * ce fichier permet de garder `script-src 'self'` sans 'unsafe-inline'.
 *
 * Le numéro d'une nouvelle ligne se lit dans le DOM — le plus grand index déjà
 * présent, plus un — et non dans le nombre de lignes affichées. Compter les
 * lignes ne suffit pas : après la suppression d'une ligne, les index restants
 * sont troués, et un numéro calculé sur le compte retomberait sur un index
 * existant. Les deux lignes porteraient alors le même nom (`infobox[1]`), le
 * navigateur enverrait deux fois le même champ et PHP ne garderait que le
 * dernier : la ligne saisie serait écrasée en silence.
 */
(function () {
    'use strict';

    function nextIndex(kind, target) {
        var highest = -1;
        var pattern = new RegExp('^' + kind + '\\[(\\d+)\\]');

        target.querySelectorAll('input').forEach(function (field) {
            var match = pattern.exec(field.name || '');

            if (match) {
                highest = Math.max(highest, parseInt(match[1], 10));
            }
        });

        return highest + 1;
    }

    document.querySelectorAll('[data-add-row]').forEach(function (button) {
        button.addEventListener('click', function () {
            var kind = button.getAttribute('data-add-row');
            var template = document.getElementById(kind + '-template');
            var target = document.getElementById(kind + '-rows');

            if (!template || !target) {
                return;
            }

            target.insertAdjacentHTML(
                'beforeend',
                template.innerHTML.replace(/__INDEX__/g, String(nextIndex(kind, target)))
            );
        });
    });

    document.addEventListener('click', function (event) {
        if (!(event.target instanceof Element)) {
            return;
        }

        var button = event.target.closest('[data-remove-row]');

        if (!button) {
            return;
        }

        var row = button.closest('.pair-row, .ref-row');

        if (row) {
            row.remove();
        }
    });
})();
