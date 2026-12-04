<?php


if (isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'servers':
            $homeClass = '';
            $importClass = '';
            $helpClass = '';
            break;
        case 'import':
            $homeClass = '';
            $importClass = 'active';
            $helpClass = '';
            break;
        default:
            $homeClass = 'active';
            $serversClass = '';
            $importClass = '';
            $helpCLass = '';
            break;
    }
} else {
    $homeClass = 'active';
    $importClass = '';
    $region1 = '';
    $region2 = '';
    $region3 = '';
    $region4 = '';
}
$html = "
<div class='licensinglinksbar'>
    <ul class='nav nav-pills'>
        <li role='presentation' class='{$homeClass}'><a href='{$modulelink}'>{$lang['navigator_home']}</a></li>
        <li role='presentation' class='{$region4}'><a href='{$modulelink}&action=servers'>{$lang['navigator_manage_servers']}</a></li>
        <li role='presentation' class='{$importClass}'><a href='{$modulelink}&action=import'>{$lang['navigator_import_servers']}</a></li>
        <li role='presentation' class='{$helpClass}'><a href='https://docs.whmcsmod.com/index.php?title=Oneprovider'>{$lang['navigator_help']}</a></li>
        <li><img src='../modules/addons/oneprovider/assets/images/logo.png'></li>
    </ul>
</div>
";
