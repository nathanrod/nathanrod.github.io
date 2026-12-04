<?php


$html .= "
</br>
<div class='alert alert-info' role='alert'>{$vars['_lang']['import_server_info']}</div>
<input type='button' class='btn btn-success' id='servers-import' value='{$vars['_lang']['import_button']}'>
</div>
";
require dirname(__FILE__).'/modal.php';
$html .= "<script src='../modules/addons/oneprovider/assets/js/import.js'></script>";
