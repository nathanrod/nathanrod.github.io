<?php

namespace Rapi\Leaseweb;

require_once dirname(__FILE__) . '/../helpers/Whmcs.php';
require_once dirname(__FILE__) . '/../../modules/servers/wmleaseweb/lib/Leaseweb/Request.php';
require_once dirname(__FILE__) . '/../../modules/servers/wmleaseweb/lib/Leaseweb/OperatingSystems.php';
require_once dirname(__FILE__) . '/../../modules/servers/wmleaseweb/lib/Leaseweb/RescueImages.php';
require_once dirname(__FILE__) . '/../../modules/servers/wmleaseweb/lib/Leaseweb/BareMetal.php';

/**
 * Class NetworkController
 * @package Rapi\Leaseweb
 */
class NetworkController
{
    /**
     * Handle API requests.
     *
     * @param \Slim\Http\Request $req
     * @param string $method
     * @param array $args
     * @return array
     */
    private static function handleRequest(\Slim\Http\Request $req, $method, $args)
    {
        try {
            $post = $req->getParsedBody();
            $client = new \Leaseweb\BareMetal();
            $apiKey = \Rapi\Helpers\Whmcs::getApiKey($post["server_id"]);
            $client->setAuth($apiKey);
            return ['response' => 'success', 'message' =>  $client->$method($post["server_id"], $post["ipv4"] ?? null, $post["hostname"] ?? null, $post["from"] ?? null, $post["to"])];
        } catch (\Exception $e) {
            return ['response' => 'error', 'message' => $e->getMessage()];
        }
    }

    /**
     * Set RDNS for the server.
     *
     * @param \Slim\Http\Request $req
     * @param \Slim\Http\Response $response
     * @param array $args
     * @return \Slim\Http\Response
     */
    public static function setRdns(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        $action = self::handleRequest($req, 'setIp', $args);
        return $response->withJson($action);

        $post = $req->getParsedBody();
        $client = new \Leaseweb\BareMetal();
        $apiKey = \Rapi\Helpers\Whmcs::getApiKey($post["server_id"]);
        $client->setAuth($apiKey);
        $action = $client->setIp($post["server_id"], $post["ipv4"], $post["hostname"]);
        if($post['nulled']){
            $client->nullIp($post["server_id"], $post["ipv4"]);
        }else{
            $client->unnullIp($post["server_id"], $post["ipv4"]);
        }
        return ['response' => 'success', 'message' =>  $action];

    }

    /**
     * Get bandwidth usage.
     *
     * @param \Slim\Http\Request $req
     * @param \Slim\Http\Response $response
     * @param array $args
     * @return \Slim\Http\Response
     */
    public static function getBandwidth(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        $action = self::handleRequest($req, 'getBandwidth', $args);
        return $response->withJson($action);
    }

    /**
     * Get IP addresses.
     *
     * @param \Slim\Http\Request $req
     * @param \Slim\Http\Response $response, $args
     * @return \Slim\Http\Response
     */
    public static function getIps(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        $action = self::handleRequest($req, 'getIps', $args);
        return $response->withJson($action);
    }

    /**
     * Get network graph data.
     *
     * @param \Slim\Http\Request $req
     * @param \Slim\Http\Response $response
     * @param array $args
     * @return \Slim\Http\Response
     */
    public static function getNetworkGraph(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        try {
            $post = $req->getParsedBody();
            $client = new \Leaseweb\BareMetal();
            $apiKey = \Rapi\Helpers\Whmcs::getApiKey($post["server_id"]);
            $client->setAuth($apiKey);
            $action = $client->getDataTraffic($post["server_id"], base64_decode($post["from"]), base64_decode($post["to"]));
            $data = ['response' => 'success', 'message' => $action];
            return $response->withJson($data);
        } catch (\Exception $e) {
            return $response->withJson(['response' => 'error', 'message' => $e->getMessage()]);
        }
    }
}
