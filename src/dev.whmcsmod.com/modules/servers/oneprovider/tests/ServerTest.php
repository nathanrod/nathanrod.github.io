<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ServerTest extends TestCase
{
    public function testGetServerList()
    {
        $client = new \Oneprovider\Server(API_KEY, CLIENT_KEY);
        $request = $client->getServerList();
        $this->assertEquals(
            'success',
            $request->result
        );
    }

    public function testGetServerInfo()
    {
        $client = new \Oneprovider\Server(API_KEY, CLIENT_KEY);
        $request = $client->getServerList();
        $server = $request->response->servers[0];
        $request = $client->getServerInfo($server->server_id);
        $this->assertEquals(
             'success',
             $request->result
         );
    }

    public function testGetServerActions()
    {
        $client = new \Oneprovider\Server(API_KEY, CLIENT_KEY);
        $request = $client->getServerList();
        $server = $request->response->servers[0];
        $request = $client->getServerActions($server->server_id);
        var_dump($request);
        $this->assertEquals(
              'success',
              $request->result
          );
    }

    public function testGetAssigns()
    {
        $client = new \Oneprovider\Server(API_KEY, CLIENT_KEY);
        $request = $client->getServerList();
        $server = $request->response->servers[3];
        $request = $client->getAssigns($server->server_id);
    //    var_dump($request);
        $this->assertEquals(
             'success',
             $request->result
         );
    }

    public function testTemplates()
     {
        $client = new \Oneprovider\Server(API_KEY, CLIENT_KEY);
        $request = $client->getServerList();
        $server = $request->response->servers[0];
        $request = $client->getTemplates($server->server_id);
    //    var_dump($request);
        $this->assertEquals(
             'success',
             $request->result
         );
    }

    public function testChart()
      {
         $client = new \Oneprovider\Server(API_KEY, CLIENT_KEY);
         $request = $client->getServerList();
         $server = $request->response->servers[0];
         $request = $client->getChart($server->server_id);
     //    var_dump($request);
         $this->assertEquals(
              'success',
              $request->result
          );
     }


}
