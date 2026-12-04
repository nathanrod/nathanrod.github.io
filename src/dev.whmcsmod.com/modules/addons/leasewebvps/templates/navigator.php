<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

if( isset( $_GET['action'] ) ){
    switch( $_GET['action'] ){
        case 'servers':
            switch( $_GET['region'] ){
                case 'de':
                    $region1 = 'active';
                    $region2 = '';
                    $region3 = '';
                    $region4 = '';
                    $region5 = '';
                    $region6 = '';
                    $region7 = '';
                    $region8 = '';
                    $region9 = '';
                    break;
            };
            $homeClass = '';
            $importClass = '';
            break;
        case 'import':
            $homeClass = '';
            $importClass = 'active';
            $region1 = '';
            $region2 = '';
            $region3 = '';
            $region4 = '';
            $region5 = '';
            $region6 = '';
            $region7 = '';
            $region8 = '';
            $region9 = '';
            break;
        default:
            $homeClass = 'active';
            $serversClass = '';
            $importClass = '';
            $region1 = '';
            $region2 = '';
            $region3 = '';
            $region4 = '';
            $region5 = '';
            $region6 = '';
            $region7 = '';
            $region8 = '';
            $region9 = '';
            break;
    }
}else{
    $homeClass = 'active';
    $importClass = '';
    $region1 = '';
    $region2 = '';
    $region3 = '';
    $region4 = '';
    $region5 = '';
    $region6 = '';
    $region7 = '';
    $region8 = '';
    $region9 = '';
}
$html = "
<div class='licensinglinksbar'>
    <ul class='nav nav-pills'>
        <li role='presentation' class='{$homeClass}'><a href='addonmodules.php?module=leasewebvps'>{$lang['navigator_home']}</a></li>
        <li role='presentation' class='{$region1}'><a href='{$modulelink}&action=servers&region=lon_01'>{$lang['navigator_manage_servers']} (LON-01)</a></li>
        <li role='presentation' class='{$region2}'><a href='{$modulelink}&action=servers&region=tyo_11'>{$lang['navigator_manage_servers']} (TYO-11)</a></li>
        <li role='presentation' class='{$region3}'><a href='{$modulelink}&action=servers&region=mtl_02'>{$lang['navigator_manage_servers']} (MTL-02)</a></li>
        <li role='presentation' class='{$region4}'><a href='{$modulelink}&action=servers&region=ams_01'>{$lang['navigator_manage_servers']} (AMS-01)</a></li>
        <li role='presentation' class='{$region5}'><a href='{$modulelink}&action=servers&region=fra_01'>{$lang['navigator_manage_servers']} (FRA-01)</a></li>
        <li role='presentation' class='{$region6}'><a href='{$modulelink}&action=servers&region=sfo_12'>{$lang['navigator_manage_servers']} (SF0-12)</a></li>
        <li role='presentation' class='{$region7}'><a href='{$modulelink}&action=servers&region=wdc_02'>{$lang['navigator_manage_servers']} (WDC-02)</a></li>
        <li role='presentation' class='{$region8}'><a href='{$modulelink}&action=servers&region=lax_12'>{$lang['navigator_manage_servers']} (LAX-12)</a></li>
        <li role='presentation' class='{$region9}'><a href='{$modulelink}&action=servers&region=sin_01'>{$lang['navigator_manage_servers']} (SIN-01)</a></li>
        <li role='presentation' class='{$importClass}'><a href='{$modulelink}&action=import'>{$lang['navigator_import_servers']}</a></li>
        <li role='presentation' ><a href='https://docs.whmcsmod.com/index.php?title=leasewebvps' target='_blank'>{$lang['navigator_help']}</a></li>
        <li><img src='../modules/addons/leasewebvps/assets/images/leaseweb-logo.png' style='width:150px;'></li>
    </ul>
</div>
";
