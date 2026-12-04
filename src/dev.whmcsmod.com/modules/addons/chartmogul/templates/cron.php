<?php

$html .= '
<div class="panel panel-default">
    <div class="panel-heading">' . $vars["_lang"]["cron_settings_title"] . '</div>
    <div class="panel-body">';
/*
        <div class="alert alert-info">' . $vars["_lang"]["cron_settings_info"] . ' </div>
        <form>
            <div class="form-group row">
                <label for="staticEmail" class="col-sm-2 col-form-label">' . $vars["_lang"]["cron_clients_label"] . '</label>
                <div class="col-sm-10">
                    <input type="checkbox" class="" name="client-sync-create" checked>' . $vars["_lang"]["created"] . '</span></br>
                    <input type="checkbox" class="" name="client-syn-updated" checked><span>' . $vars["_lang"]["updated"] . '</span></br>
                    <input type="checkbox" class="" name="client-sync-delete" checked><span>' . $vars["_lang"]["deleted"] . '</span></br>
                </div>
            </div>

            <div class="form-group row">
                <label for="staticEmail" class="col-sm-2 col-form-label">' . $vars["_lang"]["cron_invoices_label"] . '</label>
                <div class="col-sm-10">
                    <input type="checkbox" class="" name="invoice-sync-paid" checked><span>' . $vars["_lang"]["paid"] . '</span></br>
                    <input type="checkbox" class="" name="invoice-sync-refund" checked><span>' . $vars["_lang"]["refunded"] . '</span></br>
                    <input type="checkbox" class="" name="invoice-sync-update" checked><span>' . $vars["_lang"]["updated"] . '</span></br>
                    <input type="checkbox" class="" name="invoice-sync-cancel" checked><span>' . $vars["_lang"]["cancelled"] . '</span></br>
                </div>
            </div>
        </form>
 */
$html .='
        <div class="alert alert-info">' . $vars["_lang"]["cron_command_info"] . '</div>
        <div class="cron-command input-group">
            <span class="input-group-addon" id="cronPhp">Cron Command</span>
            <input type="text" id="cronPhp" value="*/5 * * * * php -q ' . dirname(dirname( __FILE__) ) . '/crons/sync.php 5" class="form-control"  disabled>
        </div>
        <div class="alert alert-warning">' . $vars["_lang"]["cron_command_warning"] . '</div>
    </div>
    <div class="panel-footer">
        <span>Last invoice imported:</span> ' . $crons->last_imported . ' at ' . $crons->updated_at . '
    </div>
</div>
';
