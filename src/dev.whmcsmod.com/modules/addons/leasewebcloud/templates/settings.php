<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

// $regions and $regionKeys are provided by Controller::settings()

$regionData = [];
foreach ($regions as $regionId => $displayLabel) {
    $regionData[] = [
        'slug'  => htmlspecialchars($regionId),
        'name'  => htmlspecialchars($displayLabel),
        'value' => htmlspecialchars($regionKeys[$regionId] ?? ''),
    ];
}

$html .= '<div id="lwc-content"><div class="lwc-alert lwc-alert-info"><i class="fa fa-cog fa-spin"></i> Loading&hellip;</div></div>';
$html .= '<script>window.lwcData=' . json_encode([
    'action'        => 'settings',
    'saved_success' => !empty($savedSuccess),
    'modulelink'    => htmlspecialchars($modulelink),
    'regions'       => $regionData,
], JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) . ';</script>';
