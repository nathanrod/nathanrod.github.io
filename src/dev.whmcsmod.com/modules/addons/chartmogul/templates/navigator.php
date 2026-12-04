<?php
if( isset( $_GET['action'] ) ){
    switch( $_GET['action'] ){
        case 'plans':
            $homeClass = '';
            $plansClass = 'active';
            $clientsClass = '';
            $clientClass = '';
            $settingsClass = '';
            break;
        case 'clients':
            $homeClass = '';
            $plansClass = '';
            $clientsClass = 'active';
            $settingsClass = '';
            $clientClass = '';
            break;
        case 'client':
            $homeClass = '';
            $plansClass = '';
            $clientsClass = '';
            $settingsClass = '';
            $clientClass = 'active';
            break;
        case 'logs':
            $homeClass = '';
            $plansClass = '';
            $clientsClass = '';
            $clientClass = '';
            $settingsClass = '';
            $logClass = 'active';
            break;
        case 'cron':
            $homeClass = '';
            $plansClass = '';
            $clientsClass = '';
            $clientClass = '';
            $logClass = '';
            $settingsClass = '';
            $cronClass = 'active';
            break;

        case 'settings':
             $homeClass = '';
             $plansClass = '';
             $clientsClass = '';
             $clientClass = '';
             $logClass = '';
             $cronClass = '';
             $settingsClass = 'active';
             break;

        default:
            $homeClass = 'active';
            $plansClass = '';
            $clientsClass = '';
            $clientClass = '';
            $settingsClass = '';
            break;
    }
}else{
    $homeClass = 'active';
    $plansClass = '';
    $clientsClass = '';
    $clientClass = '';
}
$html = "
<script src='../modules/addons/chartmogul/assets/js/datatables.min.js'></script>
<script src='../modules/addons/chartmogul/assets/js/app.js'></script>
<link rel='stylesheet' type='text/css'  href='../modules/addons/chartmogul/assets/css/datatables.min.css'>
<link rel='stylesheet' type='text/css'  href='../modules/addons/chartmogul/assets/css/app.css'>

<div class='licensinglinksbar'>
    <ul class='nav nav-pills'>
        <li role='presentation' class='{$homeClass}'><a href='addonmodules.php?module=chartmogul'>Home</a></li>
        <li role='presentation' class='{$plansClass}'><a href='{$modulelink}&action=plans'>{$vars['_lang']['import_products']}</a></li>
        <li role='presentation' class='{$clientClass}'><a href='{$modulelink}&action=client'>{$vars['_lang']['import_client']}</a></li>
        <li role='presentation' class='{$settingsClass}'><a href='{$modulelink}&action=settings'>{$vars['_lang']['trial_settings_title']}</a></li>        
        <li role='presentation' class='{$cronClass}'><a href='{$modulelink}&action=cron'>{$vars['_lang']['cron']}</a></li>
        <li role='presentation' class='{$logClass}'><a href='{$modulelink}&action=logs'>{$vars['_lang']['logs']}</a></li>
        <li role='presentation' ><a target='_blank' href='https://docs.whmcsmod.com/index.php?title=Chartmogul'>{$vars['_lang']['help']}</a></li>
        <li><img src='../modules/addons/chartmogul/assets/images/wordmark.svg' style='width:150px;padding-top:8px;'></li>
    </ul>
</div>
";
