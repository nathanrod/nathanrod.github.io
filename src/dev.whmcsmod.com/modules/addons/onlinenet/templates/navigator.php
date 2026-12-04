<?php

if( isset( $_GET['action'] ) ){
    switch( $_GET['action'] ){
        case 'servers':
            $homeClass = '';
            $serversClass = 'active';
            $importClass = '';
            $abuseClass = '';
            $failoverClass = '';
            break;
        case 'import':
            $homeClass = '';
            $serversClass = '';
            $importClass = 'active';
            $abuseClass = '';
            $failoverClass = '';
            break;
        case 'abuse':
            $homeClass = '';
            $serversClass = '';
            $importClass = '';
            $abuseClass = 'active';
            $failoverClass = '';
            break;
        case 'abusereply':
             $homeClass = '';
             $serversClass = '';
             $importClass = '';
             $abuseClass = 'active';
             $failoverClass = '';
             break;

        case 'failover':
            $homeClass = '';
            $serversClass = '';
            $importClass = '';
            $abuseClass = '';
            $failoverClass = 'active';
            break;

        default:
            $homeClass = 'active';
            $serversClass = '';
            $importClass = '';
            $abuseClass = '';
            $failoverClass = '';
            break;
    }
}else{
    $homeClass = 'active';
    $plansClass = '';
    $clientsClass = '';
    $clientClass = '';
}

$html = "
<div class='licensinglinksbar'>
    <ul class='nav nav-pills'>
        <li role='presentation' class='{$homeClass}'><a href='addonmodules.php?module=onlinenet'>" . $vars["_lang"]["menu_home"] . "</a></li>
        <li role='presentation' class='{$serversClass}'><a href='{$modulelink}&action=servers'>" . $vars["_lang"]["menu_servers"] . "</a></li>
        <li role='presentation' class='{$importClass}'><a href='{$modulelink}&action=import'>" . $vars["_lang"]["menu_import"] . "</a></li>
        <li role='presentation' class='{$failoverClass}'><a href='{$modulelink}&action=failover'>" . $vars["_lang"]["menu_failover"] . "</a></li>
        <li role='presentation' class='{$abuseClass}'><a href='{$modulelink}&action=abuse'>" . $vars["_lang"]["menu_abuse"] . "</a></li>
        <li role='presentation' class='{$importClass}'><a href='https://docs.whmcsmod.com/index.php?title=Onlinenet' target='_blank'>{$vars["_lang"]['navigator_help']}</a></li>
        <li><img src='../modules/addons/onlinenet/assets/images/logo.png'' style='height:50px;'></li>
    </ul>
</div>
";         
