<?php

namespace WHMCS\Module\Addon\Leaseweb\Cloud\Admin;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use Illuminate\Database\Capsule\Manager as Capsule;
use LeasewebCloud\Addon\RegionService;
use LeasewebCloud\Addon\View;

class Controller
{
    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    /** Returns common variables every view needs. */
    private function base(array $vars): array
    {
        return [
            'vars'       => $vars,
            'modulelink' => $vars['modulelink'],
            'lang'       => $vars['_lang'],
        ];
    }

    /** Renders the navigator + one or more content templates, returns combined HTML. */
    private function page(array $vars, array $templates, array $extra = []): string
    {
        $data = array_merge($this->base($vars), $extra);
        return View::renderMany(array_merge(['navigator'], $templates), $data);
    }

    /** Logs and returns a full page (navigator + styled error card). */
    private function error(string $context, array $vars, \Exception $e): string
    {
        logModuleCall('leasewebcloud', $context, $vars, $e->getMessage());

        $message = htmlspecialchars($e->getMessage());

        $isNoKey = stripos($e->getMessage(), 'No Leaseweb API key') !== false
                || stripos($e->getMessage(), 'No region API keys')  !== false;

        $settingsUrl = htmlspecialchars(($vars['modulelink'] ?? '') . '&action=settings');

        $hint = $isNoKey
            ? '<p style="margin:10px 0 0;font-size:13px;">'
              . 'Open <a href="' . $settingsUrl . '" '
              . 'style="color:#991b1b;font-weight:600;text-decoration:underline;">Settings</a> '
              . 'and enter at least one Leaseweb API key to get started.'
              . '</p>'
            : '';

        $nav  = View::render('navigator', $this->base($vars));

        $card = '
<div style="max-width:560px;margin:48px auto;padding:0 16px;">
  <div style="
    background:#fef2f2;
    border:1px solid #fecaca;
    border-radius:12px;
    padding:28px 32px;
    color:#991b1b;
    font-family:-apple-system,BlinkMacSystemFont,\'Segoe UI\',Roboto,sans-serif;
    box-shadow:0 2px 8px rgba(153,27,27,0.08);
  ">
    <div style="display:flex;align-items:center;gap:14px;margin-bottom:14px;">
      <span style="font-size:28px;line-height:1;">&#9888;&#65039;</span>
      <div>
        <div style="font-size:16px;font-weight:700;line-height:1.3;">Configuration Required</div>
        <div style="font-size:12px;font-weight:500;opacity:0.7;margin-top:2px;text-transform:uppercase;letter-spacing:.04em;">' . htmlspecialchars($context) . '</div>
      </div>
    </div>
    <p style="margin:0;font-size:13px;line-height:1.7;border-top:1px solid #fecaca;padding-top:14px;">' . $message . '</p>
    ' . $hint . '
  </div>
</div>
</div><!-- /.lwc-wrap -->';

        return $nav . $card;
    }

    // -------------------------------------------------------------------------
    // Pages
    // -------------------------------------------------------------------------

    public function index(array $vars): string
    {
        try {
            return $this->page($vars, ['home']);
        } catch (\Exception $e) {
            return $this->error('Home', $vars, $e);
        }
    }

    public function import(array $vars): string
    {
        try {
            $configured = RegionService::configured();
            return $this->page($vars, ['import'], [
                'configuredRegions' => $configured,
            ]);
        } catch (\Exception $e) {
            return $this->error('Import', $vars, $e);
        }
    }

    public function settings(array $vars): string
    {
        try {
            $savedSuccess = false;

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apikeys'])) {
                RegionService::saveKeys($_POST['apikeys']);
                $savedSuccess = true;
            }

            return $this->page($vars, ['settings'], [
                'regions'      => RegionService::all(),
                'regionKeys'   => RegionService::allStored(),
                'savedSuccess' => $savedSuccess,
            ]);
        } catch (\Exception $e) {
            return $this->error('Settings', $vars, $e);
        }
    }

    public function servers(array $vars): string
    {
        try {
            if (!isset($_GET['page']) && !empty($_GET['serverId'])) {
                return $this->serverinfo($vars);
            }

            $configured     = RegionService::configured();
            $selectedRegion = RegionService::resolve($_GET['region'] ?? '', $configured);
            $client         = RegionService::client($selectedRegion);

            $rowsPerPage = 20;
            $page        = max(1, (int) ($_GET['page'] ?? 1));
            $offset      = ($page - 1) * $rowsPerPage;
            $response    = $client->instances()->list($offset, $rowsPerPage);

            return $this->page($vars, ['servers'], [
                'servers'        => $response['body'],
                'allRegions'     => RegionService::all(),
                'regionKeys'     => $configured,
                'selectedRegion' => $selectedRegion,
                'rowsPerPage'    => $rowsPerPage,
                'page'           => $page,
            ]);
        } catch (\Exception $e) {
            return $this->error('Manage servers', $vars, $e);
        }
    }

    public function serverinfo(array $vars): string
    {
        try {
            $region     = $_GET['region']   ?? '';
            $serverId   = $_GET['serverId'] ?? '';
            $client     = RegionService::client($region);
            $response   = $client->instances()->getDetails($serverId);
            $serverInfo = $response['body'];

            return $this->page($vars, ['serverdetails'], [
                'serverInfo' => $serverInfo,
            ]);
        } catch (\Exception $e) {
            return $this->error('Server info', $vars, $e);
        }
    }

    public function deleteinstance(array $vars): string
    {
        try {
            $region   = $_GET['region']   ?? '';
            $serverId = $_GET['serverId'] ?? '';

            if (empty($serverId)) {
                throw new \Exception('No instance ID provided.');
            }

            RegionService::client($region)->instances()->terminate($serverId);

            logActivity("Leaseweb Cloud: Instance {$serverId} (region: {$region}) deleted by admin.");

            header('Location: ' . $vars['modulelink'] . '&action=servers'
                . '&region='  . urlencode($region)
                . '&deleted=' . urlencode($serverId));
            exit;
        } catch (\Exception $e) {
            return $this->error('Delete instance', $vars, $e);
        }
    }

    // -------------------------------------------------------------------------
    // AJAX
    // -------------------------------------------------------------------------

    /**
     * Returns JSON array of instance type names for a given region.
     * Called by the admin JS when the Region dropdown changes.
     */
    public function instancetypes(array $vars): string
    {
        header('Content-Type: application/json');
        try {
            $region     = trim($_GET['region'] ?? '');
            $configured = RegionService::configured();
            if (empty($configured)) {
                throw new \Exception('No API keys configured.');
            }
            $resolved = isset($configured[$region]) ? $region : (string) array_key_first($configured);
            $client   = RegionService::client($resolved);
            $response = $client->instanceTypes()->list($region);
            $types    = array_values(array_filter(array_column(
                $response['body']['instanceTypes'] ?? [],
                'name'
            )));
            sort($types);
            echo json_encode(['result' => 'success', 'instanceTypes' => $types]);
        } catch (\Exception $e) {
            echo json_encode(['result' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }

    public function images(array $vars): string
    {
        header('Content-Type: application/json');
        try {
            $configured = RegionService::configured();
            if (empty($configured)) {
                throw new \Exception('No API keys configured.');
            }
            // Images are not region-specific but use the first available key
            $client   = RegionService::client((string) array_key_first($configured));
            $response = $client->images()->list(200);
            $ids = array_values(array_filter(array_column(
                $response['body']['images'] ?? [],
                'id'
            )));
            sort($ids);
            echo json_encode(['result' => 'success', 'images' => $ids]);
        } catch (\Exception $e) {
            echo json_encode(['result' => 'error', 'message' => $e->getMessage()]);
        }
        exit;
    }

    public function importservers(array $vars): string
    {
        try {
            $configured = RegionService::configured();
            if (empty($configured)) {
                throw new \Exception('No region API keys configured.');
            }

            $serverGroupName = 'Leaseweb Cloud import';
            $serverGroup     = Capsule::table('tblservergroups')->where('name', $serverGroupName)->first();
            $serverGroupId   = $serverGroup
                ? $serverGroup->id
                : Capsule::table('tblservergroups')->insertGetId(['name' => $serverGroupName, 'filltype' => 2]);

            $imported = 0;
            $skipped  = 0;

            // Use the region submitted by the UI; fall back to first configured.
            $region = trim($_REQUEST['region'] ?? '');
            if (empty($region) || !isset($configured[$region])) {
                reset($configured);
                $region = (string) key($configured);
            }

            $client     = RegionService::client($region);
            $firstPage  = $client->instances()->list(0, 50);
            $body       = $firstPage['body'];
            $totalCount = $body['_metadata']['totalCount'] ?? count($body['instances'] ?? []);

            for ($offset = 0; $offset < $totalCount; $offset += 50) {
                $page = $offset === 0 ? $body : $client->instances()->list($offset, 50)['body'];
                foreach ($page['instances'] ?? [] as $server) {
                    if (Capsule::table('tblservers')->where('accesshash', $server['id'])->exists()) {
                        $skipped++;
                        continue;
                    }

                    $mainIp = '';
                    $ipList = '';
                    foreach ($server['ips'] ?? [] as $ip) {
                        if ($ip['mainIp'] ?? false) {
                            $mainIp = $ip['ip'];
                        }
                        $ipList .= ($ipList ? PHP_EOL : '') . $ip['ip'];
                    }
                    $mainIp = $mainIp ?: ($server['ips'][0]['ip'] ?? 'Not found');
                    $ipList = $ipList ?: 'Not set';

                    $whmcsServerId = Capsule::table('tblservers')->insertGetId([
                        'name'        => $server['reference'] ?? $server['id'],
                        'ipaddress'   => $mainIp,
                        'assignedips' => $ipList,
                        'accesshash'  => $server['id'],
                        'active'      => 1,
                        'maxaccounts' => 1,
                        'type'        => 'leasewebcloud',
                    ]);
                    Capsule::table('tblservergroupsrel')->insert([
                        'groupid'  => $serverGroupId,
                        'serverid' => $whmcsServerId,
                    ]);
                    $imported++;
                }
            }

            echo json_encode([
                'result'   => 'success',
                'message'  => "Import complete from region '{$region}': {$imported} imported, {$skipped} skipped.",
                'imported' => $imported,
                'skipped'  => $skipped,
            ]);
            exit;
        } catch (\Exception $e) {
            logModuleCall('leasewebcloud', 'Import servers', $vars, $e->getMessage());
            echo json_encode(['result' => 'error', 'message' => $e->getMessage()]);
            exit;
        }
    }
}

