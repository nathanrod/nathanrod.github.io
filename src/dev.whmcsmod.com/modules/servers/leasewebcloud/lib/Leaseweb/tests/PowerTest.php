<?php
use PHPUnit\Framework\TestCase;
use LeaseWebCloud\HttpClient;
use LeaseWebCloud\Endpoints\Power;

class PowerTest extends TestCase {
    public function testStartRequestBuildsCorrectly() {
        $mockClient = $this->createMock(HttpClient::class);
        $mockClient->expects($this->once())
                   ->method('request')
                   ->with('POST', 'vps/test-id/start');

        $power = new Power($mockClient);
        $power->start('test-id');
    }

    public function testStopRequestBuildsCorrectly() {
        $mockClient = $this->createMock(HttpClient::class);
        $mockClient->expects($this->once())
                   ->method('request')
                   ->with('POST', 'vps/test-id/stop');

        $power = new Power($mockClient);
        $power->stop('test-id');
    }

    public function testRebootRequestBuildsCorrectly() {
        $mockClient = $this->createMock(HttpClient::class);
        $mockClient->expects($this->once())
                   ->method('request')
                   ->with('POST', 'vps/test-id/reboot');

        $power = new Power($mockClient);
        $power->reboot('test-id');
    }
}
