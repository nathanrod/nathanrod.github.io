<?php
use PHPUnit\Framework\TestCase;
use LeaseWebCloud\HttpClient;
use LeaseWebCloud\Endpoints\Snapshots;

class SnapshotsTest extends TestCase {

    public function testListsnapshots() {
        $mockClient = $this->createMock(HttpClient::class);
        $mockClient->expects($this->once())
                   ->method('request')
                   ->with('GET', 'vps/test-id/snapshots');

        $endpoint = new Snapshots($mockClient);
        $endpoint->listSnapshots("test-id");
    }

    public function testGetsnapshot() {
        $mockClient = $this->createMock(HttpClient::class);
        $mockClient->expects($this->once())
                   ->method('request')
                   ->with('GET', 'vps/test-id/snapshots/snap-id');

        $endpoint = new Snapshots($mockClient);
        $endpoint->getSnapshot("test-id", "snap-id");
    }
}
