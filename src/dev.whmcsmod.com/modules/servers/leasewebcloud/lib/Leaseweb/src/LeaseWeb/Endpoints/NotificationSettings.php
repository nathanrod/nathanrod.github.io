<?php
namespace LeaseWebCloud\Endpoints;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use LeaseWebCloud\HttpClient;

/**
 * Instance data-traffic notification settings.
 *
 * Endpoints:
 *   GET  /publicCloud/v1/instances/{instanceId}/notificationSettings/dataTraffic
 *   GET  /publicCloud/v1/instances/{instanceId}/notificationSettings/dataTraffic/{notificationSettingId}
 */
class NotificationSettings
{
    private HttpClient $client;

    public function __construct(HttpClient $client)
    {
        $this->client = $client;
    }

    /** List all data-traffic notification settings for an instance. */
    public function listNotificationSettings(string $instanceId): array
    {
        return $this->client->request(
            'GET',
            "instances/{$instanceId}/notificationSettings/dataTraffic"
        );
    }

    /** Get a specific notification setting by ID. */
    public function getNotificationSetting(string $instanceId, string $notificationSettingId): array
    {
        return $this->client->request(
            'GET',
            "instances/{$instanceId}/notificationSettings/dataTraffic/{$notificationSettingId}"
        );
    }
}
