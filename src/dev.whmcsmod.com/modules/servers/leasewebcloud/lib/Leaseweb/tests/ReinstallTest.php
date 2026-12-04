<?php
use PHPUnit\Framework\TestCase;
use LeaseWebCloud\HttpClient;
use LeaseWebCloud\Endpoints\Reinstall;

class ReinstallTest extends TestCase {

    public function testListreinstallimages() {
        $mockClient = $this->createMock(HttpClient::class);
        $mockClient->expects($this->once())
                   ->method('request')
                   ->with('GET', 'vps/test-id/reinstall/images');

        $endpoint = new Reinstall($mockClient);
        $endpoint->listReinstallImages("test-id");
    }

    public function testReinstallvps() {
        $mockClient = $this->createMock(HttpClient::class);
        $mockClient->expects($this->once())
                   ->method('request')
                   ->with('POST', 'vps/test-id/reinstall');

        $endpoint = new Reinstall($mockClient);
        $endpoint->reinstallVps("test-id");
    }
}
