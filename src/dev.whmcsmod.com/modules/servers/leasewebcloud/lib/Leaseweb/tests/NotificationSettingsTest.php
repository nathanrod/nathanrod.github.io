<?php
use PHPUnit\Framework\TestCase;
use LeaseWebCloud\HttpClient;
use LeaseWebCloud\Endpoints\NotificationSettings;

class NotificationSettingsTest extends TestCase {

    public function testListnotificationsettings() {
        $mockClient = $this->createMock(HttpClient::class);
        $mockClient->expects($this->once())
                   ->method('request')
                   ->with('GET', 'vps/vps/test-id/notificationSettings/dataTraffic');

        $endpoint = new NotificationSettings($mockClient);
        $endpoint->listNotificationSettings("test-id");
    }

    public function testGetnotificationsetting() {
        $mockClient = $this->createMock(HttpClient::class);
        $mockClient->expects($this->once())
                   ->method('request')
                   ->with('GET', 'vps/vps/test-id/notificationSettings/dataTraffic/notif-id');

        $endpoint = new NotificationSettings($mockClient);
        $endpoint->getNotificationSetting("test-id", "notif-id");
    }
}
