<?php
/**
 * Leaseweb Cloud addon – admin area hooks.
 *
 * Injects JavaScript on WHMCS admin product/service pages so that the
 * "Instance Type" and "Image ID" configoption dropdowns are re-populated
 * via AJAX whenever the "Region" configoption dropdown changes.
 *
 * WHMCS automatically loads this file when the addon is active.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

add_hook('AdminAreaHeadOutput', 1, function (array $vars): string {
    // Only inject on pages that render server module configoptions.
    $filename = $vars['filename'] ?? '';
    if (!in_array($filename, ['configproducts', 'clientsservices'], true)) {
        return '';
    }

    $typesUrl  = 'index.php?m=leasewebcloud&action=instancetypes';
    $imagesUrl = 'index.php?m=leasewebcloud&action=images';

    return <<<HTML
<script>
(function () {
    'use strict';

    /**
     * Find a <select> by scanning for a table cell / label whose trimmed
     * text matches `labelText`, then returning the <select> in the same row.
     * Handles both <th>…</th> and <td class="…">…</td> label patterns used
     * across different WHMCS versions.
     */
    function findSelectByLabel(labelText) {
        var nodes = document.querySelectorAll('th, td, label, dt');
        for (var i = 0; i < nodes.length; i++) {
            var node = nodes[i];
            if (node.children.length === 0 &&
                node.textContent.trim() === labelText) {
                var row = node.closest('tr, dl');
                if (row) {
                    var sel = row.querySelector('select');
                    if (sel) return sel;
                }
                var sib = node.nextElementSibling;
                while (sib) {
                    var sel2 = sib.tagName === 'SELECT'
                        ? sib
                        : sib.querySelector('select');
                    if (sel2) return sel2;
                    sib = sib.nextElementSibling;
                }
            }
        }
        return null;
    }

    function repopulate(sel, items, key) {
        if (!sel || !items || !items.length) return;
        var current = sel.value;
        sel.innerHTML = '';
        items.forEach(function (v) {
            var opt = document.createElement('option');
            opt.value = v;
            opt.textContent = v;
            if (v === current) opt.selected = true;
            sel.appendChild(opt);
        });
    }

    function init() {
        var regionSel = findSelectByLabel('Region');
        var typeSel   = findSelectByLabel('Instance Type');
        var imageSel  = findSelectByLabel('Image ID');

        if (!regionSel) return;

        function loadAll(region) {
            if (!region) return;

            if (typeSel) {
                fetch('{$typesUrl}&region=' + encodeURIComponent(region), {credentials: 'same-origin'})
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        if (data.result === 'success') repopulate(typeSel, data.instanceTypes);
                    })
                    .catch(function () {});
            }

            if (imageSel) {
                fetch('{$imagesUrl}', {credentials: 'same-origin'})
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        if (data.result === 'success') repopulate(imageSel, data.images);
                    })
                    .catch(function () {});
            }
        }

        regionSel.addEventListener('change', function () {
            loadAll(this.value);
        });

        if (regionSel.value) {
            loadAll(regionSel.value);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
</script>
HTML;
});
