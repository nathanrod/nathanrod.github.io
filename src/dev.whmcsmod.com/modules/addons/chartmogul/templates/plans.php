<?php

$html .= "
</br>
<div class='alert alert-info' role='alert'>{$vars['_lang']['import_products_info']}</div>
<div class='panel panel-primary'>
    <div class = 'panel-heading'>
      <h3 class = 'panel-title'>{$vars['_lang']['import_products']}</h3>
    </div>
    <div class = 'panel-body'>
        <table class='table' id='products-table' style='word-wrap:break-word;'>
            <thead><tr><th><input type='checkbox' ' id='select-all' value='filter'></th><th>{$vars['_lang']['import_client_id']}</th><th>{$vars['_lang']['import_client_name']}</th><th>{$vars['_lang']['import_product_retired']}</th><th>{$vars['_lang']['import_product_hidden']}</th><th>{$vars['_lang']['import_product_group']}</th></tr></thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>
<input type='button' class='btn btn-success' id='start-import-plans' value='{$vars['_lang']['import_button_client']}'>
";
require dirname(__FILE__).'/modal.php';
$html .= "<script src='../modules/addons/chartmogul/assets/js/import.js'></script>";
