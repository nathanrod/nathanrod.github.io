<?php
use PHPUnit\Framework\TestCase;
use LeaseWebCloud\HttpClient;
use LeaseWebCloud\Endpoints\Metrics;

class MetricsTest extends TestCase {

    public function testGetdatatrafficmetrics() {
        $mockClient = $this->createMock(HttpClient::class);
        $mockClient->expects($this->once())
                   ->method('request')
                   ->with('GET', 'vps/test-id/metrics/datatraffic');

        $endpoint = new Metrics($mockClient);
        $endpoint->getDataTrafficMetrics("test-id");
    }
}
