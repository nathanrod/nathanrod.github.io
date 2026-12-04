<?php

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"


$html .="
<ol class='breadcrumb'>
    <li><a href='addonmodules.php?module=wmleaseweb'>Home</a></li>
    <li class='active'>Regions</li>
</ol>

<div class='text-center'>
<form method='post' action='?module=wmleaseweb'>
    <img src='../modules/addons/wmleaseweb/assets/images/de.png'><input type='radio' name='regionSufix' checked value='de'> Germany
    <img src='../modules/addons/wmleaseweb/assets/images/nl.png'><input type='radio' name='regionSufix' value='nl'> Netherlands
    <img src='../modules/addons/wmleaseweb/assets/images/us.png'><input type='radio' name='regionSufix' value='us'> USA
    <img src='../modules/addons/wmleaseweb/assets/images/sg.png'><input type='radio' name='regionSufix' value='sg'> Singapoure
    <input type='hidden' name='action' value='listservers'></br>
    <input type='submit'  name='list-servers' value='Manage dedicated servers' class='btn btn-info'>
<!--    <input type='submit' name= 'list-vservers' value='Manage virtual servers' class='btn btn-info'> -->
</form>
</div>
";
