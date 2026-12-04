<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

$deleteUrl  = htmlspecialchars($modulelink . '&action=deleteinstance&region=' . urlencode($_GET['region'] ?? '') . '&serverId=' . urlencode($serverInfo['id'] ?? ''));
$backUrl    = htmlspecialchars($modulelink . '&action=servers&region=' . urlencode($_GET['region'] ?? ''));
$state      = strtolower($serverInfo['state'] ?? '');
$badgeClass = $state === 'running' ? 'lwc-badge-running'
            : (in_array($state, ['stopped', 'terminated']) ? 'lwc-badge-stopped'
            : (in_array($state, ['starting', 'stopping'])  ? 'lwc-badge-starting' : 'lwc-badge-default'));

$html .= '<div id="lwc-content"><div class="lwc-alert lwc-alert-info"><i class="fa fa-cog fa-spin"></i> Loading&hellip;</div></div>';
$html .= '<script>window.lwcData=' . json_encode([
    'action'         => 'serverdetails',
    'back_url'       => $backUrl,
    'state'          => htmlspecialchars($serverInfo['state']                        ?? ''),
    'badge_class'    => $badgeClass,
    'id'             => htmlspecialchars($serverInfo['id']                           ?? ''),
    'type'           => htmlspecialchars($serverInfo['type']                         ?? ''),
    'region'         => htmlspecialchars($serverInfo['region']                       ?? ''),
    'contract_type'  => htmlspecialchars($serverInfo['contract']['type']             ?? ''),
    'start_date'     => htmlspecialchars($serverInfo['contract']['startsAt']         ?? '—'),
    'end_date'       => htmlspecialchars($serverInfo['contract']['endsAt']           ?? '—'),
    'cpu_value'      => htmlspecialchars((string)($serverInfo['resources']['cpu']['value']    ?? '')),
    'cpu_unit'       => htmlspecialchars($serverInfo['resources']['cpu']['unit']     ?? ''),
    'mem_value'      => htmlspecialchars((string)($serverInfo['resources']['memory']['value'] ?? '')),
    'mem_unit'       => htmlspecialchars($serverInfo['resources']['memory']['unit']  ?? ''),
    'disk_size'      => htmlspecialchars((string)($serverInfo['rootDiskSize']        ?? '')),
    'disk_type'      => htmlspecialchars($serverInfo['rootDiskStorageType']          ?? ''),
    'image'          => htmlspecialchars($serverInfo['image']['name']                ?? ''),
    'delete_url'     => $deleteUrl,
    'safe_server_id' => htmlspecialchars($serverInfo['id']                           ?? ''),
], JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) . ';</script>';
