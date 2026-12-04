<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

$html .= "
</br>
<div class='alert alert-info' role='alert'>{$vars['_lang']['import_server_info']}</div>

<div>
    <h1>Region</h1>
    <select id='region'>
        <option value='lon_01'>LON-01</option>
        <option value='tyo_11'>TYO-11</option>
        <option value='mtl_02'>MTL-02</option>
        <option value='ams_01'>AMS-01</option>
        <option value='fra_01'>FRA-01</option>
        <option value='sfo_12'>SFO-12</option>
        <option value='wdc_02'>WFC-02</option>
        <option value='lax_12'>LAX-12</option>
        <option value='sin_01'>SIN-01</option>
     </select>
</div>

<div>
    </br>
    <input type='button' class='btn btn-success' id='servers-import' value='{$vars['_lang']['import_button']}'>
</div>
";
require dirname(__FILE__).'/modal.php';
$html .= "<script src='../modules/addons/leasewebvps/assets/js/import.js'></script>";
