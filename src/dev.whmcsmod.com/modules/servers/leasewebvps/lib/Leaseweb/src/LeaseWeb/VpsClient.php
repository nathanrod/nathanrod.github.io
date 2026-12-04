<?php
namespace LeaseWeb;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWeb\Endpoints\Power;
use LeaseWeb\Endpoints\Credentials;
use LeaseWeb\Endpoints\ISOs;
use LeaseWeb\Endpoints\Snapshots;
use LeaseWeb\Endpoints\IPs;
use LeaseWeb\Endpoints\Metrics;
use LeaseWeb\Endpoints\Reinstall;
use LeaseWeb\Endpoints\NotificationSettings;
use LeaseWeb\Endpoints\Monitoring;
use LeaseWeb\Endpoints\Servers;
use LeaseWeb\Endpoints\Console;

class VpsClient {
    private HttpClient $httpClient;

    public function __construct(string $apiKey) {
        $this->httpClient = new HttpClient($apiKey);
    }

    public function power(): Power {
        return new Power($this->httpClient);
    }

    public function credentials(): Credentials {
        return new Credentials($this->httpClient);
    }

    public function isos(): ISOs {
        return new ISOs($this->httpClient);
    }

    public function snapshots(): Snapshots {
        return new Snapshots($this->httpClient);
    }

    public function ips(): IPs {
        return new IPs($this->httpClient);
    }

    public function metrics(): Metrics {
        return new Metrics($this->httpClient);
    }

    public function reinstall(): Reinstall {
        return new Reinstall($this->httpClient);
    }

    public function notificationSettings(): NotificationSettings {
        return new NotificationSettings($this->httpClient);
    }

    public function monitoring(): Monitoring {
        return new Monitoring($this->httpClient);
    }

    public function servers(): Servers {
        return new Servers($this->httpClient);
    }

    public function console(): Console {
         return new Console($this->httpClient);
     }

}
