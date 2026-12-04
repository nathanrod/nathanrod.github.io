<?php


$settings1 = $trial_start?'checked':'';
$settings2 = $trial_autoterminate?'checked':'';
$settings3 = $trial_customers?'checked':'';
$html .= '
<div class="panel panel-default">
    <div class="panel-heading">' . $vars["_lang"]["trial_settings_title"] . '</div>
    <div class="panel-body">

        <div class="alert alert-info">' . $vars["_lang"]["trial_settings_info"] . ' </div>
        <form>
            <div class="form-group row">
                <div class="col-sm-10">
                    <input type="hidden" name="module" value="chartmogul">
                    <input type="hidden" name="action" value="settings">
                    <input type="checkbox" name="trial_start" class="" name="client-sync-create" ' . $settings1 . ' >&nbsp;' . $vars["_lang"]["trial_settings_start"] . '</span></br>
                    <input type="checkbox" name="trial_autoterminate" class="" name="client-syn-updated" ' . $settings2 . '>&nbsp;<span>' . $vars["_lang"]["trial_settings_autoterminate"] . '</span></br>
                    <input type="checkbox" name="trial_customers" class="" name="client-syn-customers" ' . $settings3 . '>&nbsp;<span>' . $vars["_lang"]["trial_settings_customers"] . '</span></br>
                </div>
            </div>
            <input type="submit" name="save-settings" class="btn btn-success" value ="' . $vars["_lang"]["save"] . '">
        </form>
    </div>
</div>
';
