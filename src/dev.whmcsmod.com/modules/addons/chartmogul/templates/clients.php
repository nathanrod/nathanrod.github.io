<?php

$html .= "
</br>
<div class='alert alert-warning' role='alert'>{$vars['_lang']['import_step_1']}</div>
";
if (!$lastImported || $lastImported[0]->completed) {
    $html .= "<div class='alert alert-success' role='alert'>{$vars['_lang']['import_no_pending']}</div>
    <input type='button' class='btn btn-info' id='start-import' value='Start new import'>
";
} else {
    $html .= "
        <div class='alert alert-danger' role='alert'>{$vars['_lang']['import_pending']} <a href='clientssummary.php?userid={$lastImported[0]->last_imported}'>{$lastImported[0]->last_imported}</a></div>
        <input type='button' class='btn btn-info' id='resume-import' value='{$vars['_lang']['import_button_resume']}'>
        <input type='button' class='btn btn-success' id='start-import' value='{$vars['_lang']['import_button_start']}'>
";
}

/*
$html .= "
    <div>
    <label>Import only clients( for error debugging purposes in case not all clients are imported):</label><input type='checkbox' id='clients-only'></br>
    <label>Import all client invoices at once ( NOT RECOMMENDED, can cause timeout issues ):</label><input type='checkbox' id='all-invoices'>
    </div>
";
 */
require dirname(__FILE__).'/modal.php';
$html .= "<script src='../modules/addons/chartmogul/assets/js/import.js'></script>";
