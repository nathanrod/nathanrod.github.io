/**
 * LWC Client-side template engine
 *
 * PHP templates output:
 *   <div id="lwc-content"></div>
 *   <script>window.lwcData = { action: '...', ... };</script>
 *
 * This script runs on DOMContentLoaded, fetches the matching HTML template(s)
 * from templates/html/, replaces {{tokens}}, and injects the result.
 */
(function () {
    'use strict';

    var BASE  = '../modules/addons/leasewebcloud/templates/html/';
    var cache = {};

    /** Fetch an HTML template by name, with in-memory cache. */
    function tplFetch(name) {
        if (cache[name]) { return Promise.resolve(cache[name]); }
        return fetch(BASE + name + '.html')
            .then(function (r) {
                if (!r.ok) { throw new Error('Template not found: ' + name); }
                return r.text();
            })
            .then(function (t) { cache[name] = t; return t; });
    }

    /** Replace all {{token}} placeholders with values from data object. */
    function fill(tpl, data) {
        return tpl.replace(/\{\{([^}]+)\}\}/g, function (_, key) {
            var v = data[key.trim()];
            return (v !== undefined && v !== null) ? v : '';
        });
    }

    /** Fetch a template and fill it in one step. */
    function render(name, data) {
        return tplFetch(name).then(function (tpl) { return fill(tpl, data); });
    }

    /** Re-attach View Details button enabler after servers table is injected. */
    function attachViewDetails() {
        var btn = document.getElementById('lwc-view-details-btn');
        if (!btn) { return; }
        document.querySelectorAll("input[name='serverId']").forEach(function (r) {
            r.addEventListener('change', function () {
                btn.disabled      = false;
                btn.style.opacity = '';
                btn.style.cursor  = '';
            });
        });
    }

    /** Load a JS file by appending a <script> element (innerHTML won't run scripts). */
    function loadScript(src) {
        var s    = document.createElement('script');
        s.src    = src;
        s.async  = false;
        document.body.appendChild(s);
    }

    function init() {
        var d  = window.lwcData;
        if (!d) { return; }
        var el = document.getElementById('lwc-content');
        if (!el) { return; }

        var action = d.action;

        // ── Home ─────────────────────────────────────────────────────────────
        if (action === 'home') {
            render('home', d).then(function (html) { el.innerHTML = html; });

        // ── Import ───────────────────────────────────────────────────────────
        } else if (action === 'import') {
            // Build <option> HTML for the region selector from configured regions
            var importRegionOptions = '';
            (d.regions || []).forEach(function (r, i) {
                var sel = i === 0 ? ' selected' : '';
                importRegionOptions += '<option value="' + r.value + '"' + sel + '>' + r.label + '</option>';
            });
            d.region_options = importRegionOptions;

            Promise.all([render('import', d), tplFetch('modal')]).then(function (parts) {
                el.innerHTML = parts[0] + parts[1];
                loadScript('../modules/addons/leasewebcloud/assets/js/import.js');
            });

        // ── Settings ─────────────────────────────────────────────────────────
        } else if (action === 'settings') {
            tplFetch('settings-row').then(function (rowTpl) {
                var rows = '';
                (d.regions || []).forEach(function (r) { rows += fill(rowTpl, r); });

                d.saved_success = d.saved_success
                    ? '<div class="lwc-alert lwc-alert-success" style="margin-top:16px;"><i class="fa fa-check-circle"></i> <strong>Settings saved successfully.</strong></div>'
                    : '';
                d.rows = rows;
                return render('settings', d);
            }).then(function (html) { el.innerHTML = html; });

        // ── Servers list ─────────────────────────────────────────────────────
        } else if (action === 'servers') {
            Promise.all([
                tplFetch('servers-region-option'),
                tplFetch('servers-row'),
                tplFetch('servers-table'),
                tplFetch('servers-empty'),
                tplFetch('servers')
            ]).then(function (tpls) {
                var optTpl   = tpls[0];
                var rowTpl   = tpls[1];
                var tableTpl = tpls[2];
                var emptyTpl = tpls[3];
                var pageTpl  = tpls[4];

                // Region selector options
                var regionOptions = '';
                (d.region_options || []).forEach(function (o) {
                    regionOptions += fill(optTpl, o);
                });

                // Deleted notice
                var deletedNotice = d.deleted_id
                    ? '<div class="lwc-alert lwc-alert-success"><i class="fa fa-check-circle"></i> Instance <code>' + d.deleted_id + '</code> has been successfully terminated.</div>'
                    : '';

                // Server content
                var serverContent = '';
                if (d.instances && d.instances.length) {
                    var rows = '';
                    d.instances.forEach(function (s) { rows += fill(rowTpl, s); });

                    var pagination = '';
                    if (d.total_pages > 1) {
                        pagination = '<div class="lwc-pagination" style="padding:12px 20px;border-top:1px solid #f0f0f0;">';
                        for (var j = 1; j <= d.total_pages; j++) {
                            var active = (j === d.page) ? ' current' : '';
                            pagination += '<button type="submit" name="page" value="' + j + '" class="lwc-page-btn' + active + '">' + j + '</button>';
                        }
                        pagination += '</div>';
                    }

                    serverContent = fill(tableTpl, {
                        region_label: d.region_label,
                        safe_region:  d.safe_region,
                        rows:         rows,
                        pagination:   pagination
                    });
                } else {
                    serverContent = fill(emptyTpl, { region_label: d.region_label });
                }

                el.innerHTML = fill(pageTpl, {
                    info_msg:       d.info_msg,
                    deleted_notice: deletedNotice,
                    region_options: regionOptions,
                    server_content: serverContent
                });

                attachViewDetails();
            });

        // ── Server details ───────────────────────────────────────────────────
        } else if (action === 'serverdetails') {
            render('serverdetails', d).then(function (html) { el.innerHTML = html; });
        }
    }

    document.addEventListener('DOMContentLoaded', init);
}());
