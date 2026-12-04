<?php

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"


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
                    break;
                case 'us':
                    $region1 = '';
                    $region2 = 'active';
                    $region3 = '';
                    $region4 = '';
                    $region5 = '';
                    $region6 = '';
                    $region7 = '';
                    $region8 = '';
                    break;
                case 'nl':
                    $region1 = '';
                    $region2 = '';
                    $region3 = 'active';
                    $region4 = '';
                    $region5 = '';
                    $region6 = '';
                    $region7 = '';
                    $region8 = '';
                    break;
                case 'sg':
                    $region1 = '';
                    $region2 = '';
                    $region3 = '';
                    $region4 = 'active';
                    $region5 = '';
                    $region6 = '';
                    $region7 = '';
                    $region8 = '';
                    break;
                case 'uk':
                     $region1 = '';
                     $region2 = '';
                     $region3 = '';
                     $region4 = '';
                     $region5 = 'active';
                     $region6 = '';
                     $region7 = '';
                     $region8 = '';
                     break;
                case 'hk':
                      $region1 = '';
                      $region2 = '';
                      $region3 = '';
                      $region4 = '';
                      $region5 = '';
                      $region6 = 'active';
                      $region7 = '';
                      $region8 = '';
                      break;
                case 'au':
                      $region1 = '';
                      $region2 = '';
                      $region3 = '';
                      $region4 = '';
                      $region5 = '';
                      $region6 = '';
                      $region7 = 'active';
                      $region8 = '';
                      break;
                case 'ca':
                       $region1 = '';
                       $region2 = '';
                       $region3 = '';
                       $region4 = '';
                       $region5 = '';
                       $region6 = '';
                       $region7 = '';
                       $region8 = 'active';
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
}
$html = "
<div class='licensinglinksbar'>
    <ul class='nav nav-pills'>
        <li role='presentation' class='{$homeClass}'><a href='addonmodules.php?module=wmleaseweb'>{$lang['navigator_home']}</a></li>
        <li role='presentation' class='{$region1}'><a href='{$modulelink}&action=servers&region=de'>{$lang['navigator_manage_servers']} (DE)</a></li>
        <li role='presentation' class='{$region2}'><a href='{$modulelink}&action=servers&region=us'>{$lang['navigator_manage_servers']} (US)</a></li>
        <li role='presentation' class='{$region3}'><a href='{$modulelink}&action=servers&region=nl'>{$lang['navigator_manage_servers']} (NL)</a></li>
        <li role='presentation' class='{$region4}'><a href='{$modulelink}&action=servers&region=sg'>{$lang['navigator_manage_servers']} (SG)</a></li>
        <li role='presentation' class='{$region5}'><a href='{$modulelink}&action=servers&region=uk'>{$lang['navigator_manage_servers']} (UK)</a></li>
        <li role='presentation' class='{$region6}'><a href='{$modulelink}&action=servers&region=hk'>{$lang['navigator_manage_servers']} (HK)</a></li>
        <li role='presentation' class='{$region7}'><a href='{$modulelink}&action=servers&region=au'>{$lang['navigator_manage_servers']} (AU)</a></li>
        <li role='presentation' class='{$region8}'><a href='{$modulelink}&action=servers&region=ca'>{$lang['navigator_manage_servers']} (CA)</a></li>
        <li role='presentation' class='{$importClass}'><a href='{$modulelink}&action=import'>{$lang['navigator_import_servers']}</a></li>
        <li role='presentation' class='{$importClass}'><a href='https://docs.whmcsmod.com/index.php?title=Leaseweb'>{$lang['navigator_help']}</a></li>
        <li><img src='../modules/addons/wmleaseweb/assets/images/leaseweb-logo.png' style='width:150px;'></li>
    </ul>
</div>
";
