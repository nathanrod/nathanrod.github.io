<?php
namespace LeaseWebCloud;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWebCloud\Endpoints\Instances;
use LeaseWebCloud\Endpoints\Power;
use LeaseWebCloud\Endpoints\Credentials;
use LeaseWebCloud\Endpoints\ISOs;
use LeaseWebCloud\Endpoints\Snapshots;
use LeaseWebCloud\Endpoints\IPs;
use LeaseWebCloud\Endpoints\Metrics;
use LeaseWebCloud\Endpoints\Reinstall;
use LeaseWebCloud\Endpoints\NotificationSettings;
use LeaseWebCloud\Endpoints\Monitoring;
use LeaseWebCloud\Endpoints\Console;
use LeaseWebCloud\Endpoints\Regions;
use LeaseWebCloud\Endpoints\Images;
use LeaseWebCloud\Endpoints\InstanceTypes;
use LeaseWebCloud\Endpoints\SecurityGroups;

/**
 * Entry-point client for the Leaseweb Public Cloud API.
 *
 * Usage:
 *   $client = new \LeaseWebCloud\PublicCloudClient($apiKey);
 *   $client->instances()->list();
 *   $client->power()->start($instanceId);
 */
class PublicCloudClient
{
    private HttpClient $httpClient;

    public function __construct(string $apiKey)
    {
        $this->httpClient = new HttpClient($apiKey);
    }

    // -----------------------------------------------------------------------
    // Instances
    // -----------------------------------------------------------------------

    /** Instance lifecycle: list, create, get, update, terminate */
    public function instances(): Instances
    {
        return new Instances($this->httpClient);
    }

    // -----------------------------------------------------------------------
    // Power
    // -----------------------------------------------------------------------

    /** Power operations: start, stop, reboot */
    public function power(): Power
    {
        return new Power($this->httpClient);
    }

    // -----------------------------------------------------------------------
    // Credentials
    // -----------------------------------------------------------------------

    /** Credential management: list, getByType, resetPassword */
    public function credentials(): Credentials
    {
        return new Credentials($this->httpClient);
    }

    // -----------------------------------------------------------------------
    // IPs
    // -----------------------------------------------------------------------

    /** IP management: list, updateReverseDNS, null-route, un-null-route */
    public function ips(): IPs
    {
        return new IPs($this->httpClient);
    }

    // -----------------------------------------------------------------------
    // Metrics
    // -----------------------------------------------------------------------

    /** Metrics: data-traffic, CPU */
    public function metrics(): Metrics
    {
        return new Metrics($this->httpClient);
    }

    // -----------------------------------------------------------------------
    // Console
    // -----------------------------------------------------------------------

    /** Remote console URL */
    public function console(): Console
    {
        return new Console($this->httpClient);
    }

    // -----------------------------------------------------------------------
    // Reinstall
    // -----------------------------------------------------------------------

    /** OS reinstall: list available images, execute reinstall */
    public function reinstall(): Reinstall
    {
        return new Reinstall($this->httpClient);
    }

    // -----------------------------------------------------------------------
    // Snapshots
    // -----------------------------------------------------------------------

    /** Snapshot management: list, create, get, restore, delete */
    public function snapshots(): Snapshots
    {
        return new Snapshots($this->httpClient);
    }

    // -----------------------------------------------------------------------
    // ISOs
    // -----------------------------------------------------------------------

    /** ISO management */
    public function isos(): ISOs
    {
        return new ISOs($this->httpClient);
    }

    // -----------------------------------------------------------------------
    // Notification Settings
    // -----------------------------------------------------------------------

    /** Data-traffic notification settings */
    public function notificationSettings(): NotificationSettings
    {
        return new NotificationSettings($this->httpClient);
    }

    // -----------------------------------------------------------------------
    // Monitoring
    // -----------------------------------------------------------------------

    /** Monitoring status / enable */
    public function monitoring(): Monitoring
    {
        return new Monitoring($this->httpClient);
    }

    // -----------------------------------------------------------------------
    // Security Groups
    // -----------------------------------------------------------------------

    /** Security group management */
    public function securityGroups(): SecurityGroups
    {
        return new SecurityGroups($this->httpClient);
    }

    // -----------------------------------------------------------------------
    // Reference data
    // -----------------------------------------------------------------------

    /** List available regions */
    public function regions(): Regions
    {
        return new Regions($this->httpClient);
    }

    /** List available images */
    public function images(): Images
    {
        return new Images($this->httpClient);
    }

    /** List available instance types */
    public function instanceTypes(): InstanceTypes
    {
        return new InstanceTypes($this->httpClient);
    }

    // -----------------------------------------------------------------------
    // Backward-compat aliases kept from the old VpsClient
    // -----------------------------------------------------------------------

    /** @deprecated Use instances() instead */
    public function servers(): Instances
    {
        return $this->instances();
    }

}
