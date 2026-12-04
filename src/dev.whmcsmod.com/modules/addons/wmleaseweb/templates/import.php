<?php

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"


$html .= "
</br>
<div class='alert alert-info' role='alert'>{$vars['_lang']['import_server_info']}</div>
<div>
    <h1>Region</h1>
    <select id='region'>
        <option value='de'>Germany</option>
        <option value='us'>United States of America</option>
        <option value='nl'>Netherlands</option>
        <option value='sg'>Singapore</option>
        <option value='uk'>United Kingdom</option>
        <option value='hk'>Hong Kong</option>
        <option value='au'>Australia</option>
        <option value='ca'>Canada</option>
    </select>
</div>
<div>
</br>
<input type='button' class='btn btn-success' id='servers-import' value='{$vars['_lang']['import_button']}'>
</div>
";
require dirname(__FILE__).'/modal.php';
$html .= "<script src='../modules/addons/wmleaseweb/assets/js/import.js'></script>";
