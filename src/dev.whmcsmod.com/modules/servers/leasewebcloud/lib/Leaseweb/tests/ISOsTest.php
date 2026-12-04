<?php
use PHPUnit\Framework\TestCase;
use LeaseWebCloud\HttpClient;
use LeaseWebCloud\Endpoints\ISOs;

class ISOsTest extends TestCase {

    public function testListisos() {
        $mockClient = $this->createMock(HttpClient::class);
        $mockClient->expects($this->once())
                   ->method('request')
                   ->with('GET', 'vps/isos');

        $endpoint = new ISOs($mockClient);
        $endpoint->listIsos();
    }

    public function testAttachiso() {
        $mockClient = $this->createMock(HttpClient::class);
        $mockClient->expects($this->once())
                   ->method('request')
                   ->with('POST', 'vps/test-id/attachIso');

        $endpoint = new ISOs($mockClient);
        $endpoint->attachIso("test-id");
    }

    public function testDetachiso() {
        $mockClient = $this->createMock(HttpClient::class);
        $mockClient->expects($this->once())
                   ->method('request')
                   ->with('POST', 'vps/test-id/detachIso');

        $endpoint = new ISOs($mockClient);
        $endpoint->detachIso("test-id");
    }
}
