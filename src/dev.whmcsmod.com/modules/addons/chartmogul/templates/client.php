<?php

$html .= "
</br>
<div class='alert alert-info' role='alert'>{$vars['_lang']['import_client_info']}</div>
<div class='panel panel-primary'>
    <div class = 'panel-heading'>
      <h3 class = 'panel-title'>{$vars['_lang']['import_client']}</h3>
    </div>
    <div class = 'panel-body'>
        <table class='table' id='customers-table'>
            <thead><tr><th><input type='checkbox' id='select-all'  value='filter'></th><th>{$vars['_lang']['import_client_id']}</th><th>{$vars['_lang']['import_client_name']}</th><th>{$vars['_lang']['import_client_email']}</th><th>{$vars['_lang']['import_client_date']}</th><th>{$vars['_lang']['import_client_group']}</th></tr></thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>
<input type='button' class='btn btn-success' id='start-client-import' value='{$vars['_lang']['import_button_client']}'>
";
require dirname(__FILE__).'/modal.php';
$html .= "<script src='../modules/addons/chartmogul/assets/js/import.js'></script>";
