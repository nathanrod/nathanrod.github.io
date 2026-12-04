<?php
use PHPUnit\Framework\TestCase;
use LeaseWebCloud\HttpClient;
use LeaseWebCloud\Endpoints\IPs;

class IPsTest extends TestCase {

    public function testListips() {
        $mockClient = $this->createMock(HttpClient::class);
        $mockClient->expects($this->once())
                   ->method('request')
                   ->with('GET', 'vps/test-id/ips');

        $endpoint = new IPs($mockClient);
        $endpoint->listIps("test-id");
    }

    public function testNullrouteip() {
        $mockClient = $this->createMock(HttpClient::class);
        $mockClient->expects($this->once())
                   ->method('request')
                   ->with('POST', 'vps/test-id/ips/127.0.0.1/null');

        $endpoint = new IPs($mockClient);
        $endpoint->nullRouteIp("test-id", "127.0.0.1");
    }

    public function testUnnullrouteip() {
        $mockClient = $this->createMock(HttpClient::class);
        $mockClient->expects($this->once())
                   ->method('request')
                   ->with('POST', 'vps/test-id/ips/127.0.0.1/unnull');

        $endpoint = new IPs($mockClient);
        $endpoint->unnullRouteIp("test-id", "127.0.0.1");
    }
}
