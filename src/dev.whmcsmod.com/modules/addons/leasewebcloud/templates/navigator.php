<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

$action        = $_GET['action'] ?? '';
$homeClass     = ($action === '' || $action === 'index') ? 'active' : '';
$serversClass  = $action === 'servers'  ? 'active' : '';
$importClass   = $action === 'import'   ? 'active' : '';
$settingsClass = $action === 'settings' ? 'active' : '';

$html = strtr(
    file_get_contents(__DIR__ . '/html/navigator.html'),
    [
        '{{home_class}}'     => $homeClass,
        '{{servers_class}}'  => $serversClass,
        '{{import_class}}'   => $importClass,
        '{{settings_class}}' => $settingsClass,
        '{{modulelink}}'     => htmlspecialchars($modulelink),
        '{{nav_home}}'       => $lang['navigator_home']           ?? 'Home',
        '{{nav_servers}}'    => $lang['navigator_manage_servers']  ?? 'Manage Servers',
        '{{nav_settings}}'   => $lang['navigator_settings']        ?? 'Settings',
        '{{nav_help}}'       => $lang['navigator_help']            ?? 'Help',
    ]
);
