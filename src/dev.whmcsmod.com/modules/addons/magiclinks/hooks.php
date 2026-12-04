<?php

require_once __DIR__ . '/lib/CPanel.php';
require_once __DIR__ . '/lib/Cache.php';

require_once __DIR__ . '/vendor/autoload.php';
use Nette\Caching\Cache;
use Nette\Caching\Storages\SQLiteStorage;

// Helper function to generate HTML rows for main domain, subdomains, and addons
function generateRowHtml($icon, $domain, $docroot, $links)
{
    $rapidweaverLink = $links['rapidweaver'];
    // Generates a single row for a domain with its links
    return <<<HTML
        <div class="row">
            <div>
                <span class="horizontal-line"></span>
                <span class="icon mobile" style="background:#6659F3;">{$icon}</span>
                <span class="domain"><a href="https://{$domain}" target="_blank">{$domain}</a></span>
                <span class="mobile publishing-path text-overflow-ellipses">{$docroot}</span>
                <div class="dropdown dropdown-actions">
                    <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                        Add to&nbsp;<b class="ls ls-caret"></b>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="$rapidweaverLink">Rapidweaver</a>
                    </div>
                </div>
            </div>
        </div>
    HTML;
}



add_hook('ClientAreaProductDetailsOutput', 1, function($params) {
    try {
        $settings = \WHMCS\Database\Capsule::table("tbladdonmodules")
            ->where("module", "magiclinks")
            ->where("setting", "cpanel_module")
            ->first();
        $service = \WHMCS\Database\Capsule::table("tblhosting")
            ->join("tblproducts", "tblproducts.id", "tblhosting.packageid")
            ->join("tblservers", "tblservers.id", "tblhosting.server")
            ->where("tblhosting.id", $params['service']->id)
            ->where("domainstatus", "Active")
            ->where("servertype", $settings->value)
            ->select("tblhosting.username as cp_username", "tblhosting.password as cp_password", "tblhosting.domain", "tblservers.*")
            ->first();
        if(!$service){
            return;
        }
        $service->cp_password = decrypt($service->cp_password);

        $client = new MagicLinks\Api\Libs\CPanel(
            $service->ipaddress,
            $service->hostname,
            $service->username,
            decrypt($service->password),
            $service->accesshash,
            $service->secure

        );

        $storage = new SQLiteStorage(__DIR__ . '/cache/cache.sdb');
        $cache = new  Cache($storage, 'magiclinks');

        $domainInfo = $client->getDomainUserData($service->domain);
        $documentRoot =  $domainInfo->data->userdata->documentroot;
        $subdomains = $cache->load(strtolower($service->hostname)."-domains", function () use ($client) {
            return $client->getDomainsInfo();
        }, [Cache::Expire => '60 minutes']);
        $subdomains =  $client->filterDomainsInfo($subdomains->data->domains, $service->cp_username);
        $magicLinks[$service->domain] = array_reduce(
            array_merge(
                [
                    [
                        'type' => 'main',
                        'key' => $service->domain,
                        'link' => [
                            "rapidweaver" => "rapidweaver://createPublishingDestination?method=FTP&server={$service->ipaddress}&port=21&path={$documentRoot}&username={$service->cp_username}&website=https://{$service->domain}",
                            "forklift" => "forklift://{$service->cp_username}:{$service->cp_password}@{$service->domain}:21",
                            "transmit" => "txmt://open?url=ftp://{$service->cp_username}:{$service->cp_password}@{$service->domain}:21",
                            "cyberduck" => "duck:///{$service->cp_username}:{$service->cp_password}@{$service->domain}:21",
                            "docroot" => $documentRoot
                        ]
                    ]
                ],
                array_map(function ($subdomain) use ($service) {
                    return [
                        'type' => $subdomain->domain_type,
                        'key' => $subdomain->domain,
                        'link' => [
                            "rapidweaver" => "rapidweaver://createPublishingDestination?method=SFTP&server={$service->ipaddress}&port=23261&path={$subdomain->docroot}&username={$service->cp_username}&website=https://{$subdomain->domain}",
                            "forklift" => "forklift://{$service->cp_username}:{$service->cp_password}@{$service->domain}:21",
                            "transmit" => "txmt://open?url=ftp://{$service->cp_username}:{$service->cp_password}@{$service->domain}:21",
                            "cyberduck" => "duck:///{$service->cp_username}:{$service->cp_password}@{$service->domain}:21",
                            "docroot" => $subdomain->docroot
                        ]
                    ];
                }, $subdomains)
            ),
            function ($carry, $item) {
                $carry[$item['type']][$item['key']] = $item['link'];
                return $carry;
            }, []);


        $html = '<link rel="stylesheet" href="modules/addons/magiclinks/assets/style.css"><script>function toggleDropdown(element) {element.classList.toggle("active");}</script>'; 
        // Reduce the HTML structure for all main domains and their subdomains/addons
        $html .= array_reduce(
        // Iterate over each main domain in the $magicLinks array
            array_keys($magicLinks), function ($carry, $domainName) use ($magicLinks, $service) {
            $magicLink = $magicLinks[$domainName];
            // Generate the row for the main domain
            $mainRow = generateRowHtml("D", $service->domain, $magicLink["main"][$domainName]["docroot"], $magicLink["main"][$service->domain]);

            // Generate rows for subdomains
            $subdomainRows = array_map(
            // Use map to process each subdomain item
                fn($sk, $subdomain) => generateRowHtml("S", $sk, $subdomain["docroot"], $subdomain),
                array_keys($magicLink["sub"] ?? []),
                $magicLink["sub"] ?? []
            );

            // Generate rows for addon domains
            $addonRows = array_map(
            // Use map to process each addon item
                fn($sk, $subdomain) => generateRowHtml("A", $sk, $subdomain["docroot"], $subdomain),
                array_keys($magicLink["addon"] ?? []),
                $magicLink["addon"] ?? []
            );

            // We cannot use implode directly inside HEREDOC, so concatenate the properly imploded rows
            $rowContent = $mainRow . implode("", $subdomainRows) . implode("", $addonRows);

            // Build the dropdown content for the domain
            $dropdownContent = <<<HTML
            <div class="row dropdown" onclick="toggleDropdown(this)">
                <div>
                    <span class="icon" style="background:#6659F3;">P</span>{$domainName}&nbsp;<b class="ls ls-caret"></b>
                </div>
            </div>
            <div class="dropdown-content">
                <div class="child-container">
                    <div class="vertical-line"></div>
                    {$rowContent}
                </div>
            </div>
        HTML;

            // Wrap everything inside the section container and add to the final HTML
            return $carry . <<<HTML
            <div class="section mobile magiclinks-panel">
                <div class="section-header">
                    <h2 class="section-title">Quick publishing links</h2>
                </div>
                <div class="section-body">
                    <div class="panel panel-default" id="cPanelQuickShortcutsPanel">
                        <div class="panel-body">
                            <div class="row">
                                <div>
                                    <span class="domain-header">Domain</span>
                                    <span class="mobile publishing-path">Publishing Path</span>
                                    <span class="mobile quick-actions">Quick Actions</span>
                                </div>
                            </div>
                            {$dropdownContent}
                        </div>
                    </div>
                </div>
            </div>
        HTML;
        },
            // Passing an empty string as the initial value for $carry
            ""
        );

        return $html;
    } catch(Exception $e){
        logModuleCall("magiclinks","hook","error",$e->getMessage());
    }
});

