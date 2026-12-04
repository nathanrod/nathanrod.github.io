<?php
use PHPUnit\Framework\TestCase;
use LeaseWeb\HttpClient;
use LeaseWeb\Endpoints\Monitoring;

class MonitoringTest extends TestCase {

    public function testGetmonitoringstatus() {
        $mockClient = $this->createMock(HttpClient::class);
        $mockClient->expects($this->once())
                   ->method('request')
                   ->with('GET', 'vps/vps/test-id/monitoring/status');

        $endpoint = new Monitoring($mockClient);
        $endpoint->getMonitoringStatus("test-id");
    }

    public function testGetmonitoring() {
        $mockClient = $this->createMock(HttpClient::class);
        $mockClient->expects($this->once())
                   ->method('request')
                   ->with('GET', 'vps/vps/test-id/monitoring');

        $endpoint = new Monitoring($mockClient);
        $endpoint->getMonitoring("test-id");
    }
}
