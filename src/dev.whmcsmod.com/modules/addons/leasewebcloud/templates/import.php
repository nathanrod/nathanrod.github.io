<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

$allRegions  = \LeasewebCloud\Addon\RegionService::all();
$regionsList = [];
foreach (($configuredRegions ?? []) as $slug => $apiKey) {
    $regionsList[] = [
        'value' => $slug,
        'label' => $allRegions[$slug] ?? $slug,
    ];
}

$html .= '<div id="lwc-content"><div class="lwc-alert lwc-alert-info"><i class="fa fa-cog fa-spin"></i> Loading&hellip;</div></div>';
$html .= '<script>window.lwcData=' . json_encode([
    'action'        => 'import',
    'import_info'   => $lang['import_server_info'] ?? '',
    'import_button' => $lang['import_button']      ?? 'Import',
    'regions'       => $regionsList,
], JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) . ';</script>';
