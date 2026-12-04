<?php

use Illuminate\Database\Capsule\Manager as Capsule;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

// ── Region selector options ──────────────────────────────────────────────────
$regionOptionData = [];
foreach ($allRegions as $slug => $name) {
    if (!isset($regionKeys[$slug])) continue;
    $regionOptionData[] = [
        'slug'     => htmlspecialchars($slug),
        'name'     => htmlspecialchars($name),
        'selected' => ($slug === $selectedRegion) ? 'selected' : '',
    ];
}

// ── Build instances array ────────────────────────────────────────────────────
$instances = [];
foreach ($servers['instances'] ?? [] as $server) {
    $ips   = $server['ips'] ?? [];
    $ipObj = reset($ips);
    $ip    = $ipObj ? ($ipObj['ip'] ?? '—') : '—';

    $state      = strtolower($server['state'] ?? '');
    $badgeClass = $state === 'running' ? 'lwc-badge-running'
                : (in_array($state, ['stopped', 'terminated']) ? 'lwc-badge-stopped'
                : (in_array($state, ['starting', 'stopping'])  ? 'lwc-badge-starting' : 'lwc-badge-default'));

    $dbRow = Capsule::table('tblservers')->where('accesshash', $server['id'])->first();
    if ($dbRow) { $dbRow = Capsule::table('tblhosting')->where('server', $dbRow->id)->first(); }
    $clientCell = $dbRow
        ? '<td><a href="clientssummary.php?userid=' . htmlspecialchars($dbRow->userid) . '" style="color:#0f3460;font-weight:600;">' . htmlspecialchars($dbRow->userid) . '</a></td>'
        : '<td><span style="color:#9ca3af;font-size:12px;">—</span></td>';

    $instances[] = [
        'id'          => htmlspecialchars($server['id']),
        'type'        => htmlspecialchars($server['type']   ?? ''),
        'region'      => htmlspecialchars($server['region'] ?? '—'),
        'state'       => htmlspecialchars($server['state']  ?? '—'),
        'badge_class' => $badgeClass,
        'ip'          => htmlspecialchars($ip),
        'client_cell' => $clientCell,
    ];
}

$totalCount = $servers['_metadata']['totalCount'] ?? count($instances);
$totalPages = $rowsPerPage > 0 ? (int) ceil($totalCount / $rowsPerPage) : 1;

$html .= '<div id="lwc-content"><div class="lwc-alert lwc-alert-info"><i class="fa fa-cog fa-spin"></i> Loading&hellip;</div></div>';
$html .= '<script>window.lwcData=' . json_encode([
    'action'         => 'servers',
    'info_msg'       => $lang['manage_servers_description'] ?? '',
    'deleted_id'     => htmlspecialchars($_GET['deleted'] ?? ''),
    'region_options' => $regionOptionData,
    'instances'      => $instances,
    'region_label'   => htmlspecialchars($allRegions[$selectedRegion] ?? $selectedRegion),
    'safe_region'    => htmlspecialchars($selectedRegion),
    'total_pages'    => $totalPages,
    'page'           => $page,
], JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) . ';</script>';
