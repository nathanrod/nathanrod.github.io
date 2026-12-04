<?php

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"


$html = '
    <link href="../modules/addons/wmleaseweb/css/style.css" rel="stylesheet" type="text/css">
<!--
    <div>
        <div class="navbar">
        <div class="navbar-inner">
            <div class="container">
                <ul class="nav">
                    <li class="brand">Leaseweb</li>

                    <li><a href="?module=wmleaseweb&action=listregions">Manage dedicated servers</a></li>
                    <li><a href="?module=wmleaseweb&action=listvservers">Manage virtual servers</a></li>
                    <li><a href="?module=wmleaseweb&action=listcloud">Manage cloud servers</a></li>
                    <li><a href="?module=wmleaseweb">About</a></li>
                </ul>
            </div>
        </div>
    </div>
-->
';


