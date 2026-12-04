<?php
use PHPUnit\Framework\TestCase;
use LeaseWebCloud\HttpClient;
use LeaseWebCloud\Endpoints\Credentials;

class CredentialsTest extends TestCase {

    public function testList() {
        $mockClient = $this->createMock(HttpClient::class);
        $mockClient->expects($this->once())
                   ->method('request')
                   ->with('GET', 'vps/test-id/credentials');

        $endpoint = new Credentials($mockClient);
        $endpoint->list("test-id");
    }

    public function testResetpassword() {
        $mockClient = $this->createMock(HttpClient::class);
        $mockClient->expects($this->once())
                   ->method('request')
                   ->with('POST', 'vps/test-id/resetPassword');

        $endpoint = new Credentials($mockClient);
        $endpoint->resetPassword("test-id");
    }
}
