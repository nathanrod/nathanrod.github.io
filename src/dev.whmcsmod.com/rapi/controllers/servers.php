<?php

namespace Rapi\Leaseweb;

require_once dirname(__FILE__) . '/../helpers/Whmcs.php';
require_once dirname(__FILE__) . '/../../modules/servers/wmleaseweb/lib/Leaseweb/Request.php';
require_once dirname(__FILE__) . '/../../modules/servers/wmleaseweb/lib/Leaseweb/OperatingSystems.php';
require_once dirname(__FILE__) . '/../../modules/servers/wmleaseweb/lib/Leaseweb/RescueImages.php';
require_once dirname(__FILE__) . '/../../modules/servers/wmleaseweb/lib/Leaseweb/BareMetal.php';

/**
 * Class ServerController
 * @package Rapi\Leaseweb
 */
class ServerController
{
    /**
     * Handle API requests.
     *
     * @param \Slim\Http\Request $req
     * @param string $method
     * @param array $args
     * @return array
     */
    private static function handleRequest(\Slim\Http\Request $req, $method, $args, $clientClass = \Leaseweb\BareMetal::class)
    {
        try {
            $post = $req->getParsedBody();
            $client = new $clientClass();
            $apiKey = \Rapi\Helpers\Whmcs::getApiKey($post["server_id"]);
            $client->setAuth($apiKey);
            return ['response' => 'success', 'message' =>  $client->$method($post["server_id"], $post["data"])];
        } catch (\Exception $e) {
            return ['response' => 'error', 'message' => $e->getMessage()];
        }
    }

    /**
     * Get the list of servers.
     *
     * @param \Slim\Http\Request $req
     * @param \Slim\Http\Response $response
     * @param array $args
     * @return \Slim\Http\Response
     */
    public static function getServersList(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        try {
            $post = $req->getParsedBody();
            $clientId = \Rapi\Helpers\Whmcs::getClientByEmail($post['username']);
            $allServers = \Rapi\Helpers\Whmcs::getServers($clientId);
            $data = ['response' => 'success', 'message' => $allServers];
            return $response->withJson($data);
        } catch (\Exception $e) {
            return $response->withJson(['response' => 'error', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Get server details.
     *
     * @param \Slim\Http\Request $req
     * @param \Slim\Http\Response $response
     * @param array $args
     * @return \Slim\Http\Response
     */
    public static function getServer(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        $action = self::handleRequest($req, 'getServer', $args);
        return $response->withJson($action);
    }

    /**
     * Get billing information.
     *
     * @param \Slim\Http\Request $req
     * @param \Slim\Http\Response $response
     * @param array $args
     * @return \Slim\Http\Response
     */
    public static function getBilling(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        $action = self::handleRequest($req, 'getServer', $args);
        return $response->withJson($action);
    }

    /**
     * Reboot the server.
     *
     * @param \Slim\Http\Request $req
     * @param \Slim\Http\Response $response
     * @param array $args
     * @return \Slim\Http\Response
     */
    public static function reboot(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        $action = self::handleRequest($req, 'reboot', $args);
        return $response->withJson($action);
    }

    /**
     * Decrypt data.
     *
     * @param \Slim\Http\Request $req
     * @param \Slim\Http\Response $response
     * @param array $args
     * @return \Slim\Http\Response
     */
    public static function ddecrypt(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        $action = self::handleRequest($req, 'decrypt', $args);
        return $response->withJson($action);
    }

    /**
     * Get rescue images.
     *
     * @param \Slim\Http\Request $req
     * @param \Slim\Http\Response $response, $args
     * @return \Slim\Http\Response
     */
    public static function getRescueImages(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        $action = self::handleRequest($req, 'getImagesList', $args, \Leaseweb\RescueImages::class);
        return $response->withJson($action);
    }

    /**
     * Get root password.
     *
     * @param \Slim\Http\Request $req
     * @param \Slim\Http\Response $response
     * @param array $args
     * @return \Slim\Http\Response
     */
    public static function getRootPassword(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        $action = self::handleRequest($req, 'getRootPassword', $args);
        return $response->withJson($action);
    }

    /**
    * Get rescue password.
    *
    * @param \Slim\Http\Request $req
    * @param \Slim\Http\Response $response
    * @param array $args
    * @return \Slim\Http\Response
    */
    public static function getRescuePassword(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        $action = self::handleRequest($req, 'getRescuePassword', $args);
        return $response->withJson($action);
    }

    /**
    * Get remote password.
    *
    * @param \Slim\Http\Request $req
    * @param \Slim\Http\Response $response
    * @param array $args
    * @return \Slim\Http\Response
    */
    public static function getRemotePassword(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
       $action = self::handleRequest($req, 'getRemotePassword', $args);
       return $response->withJson($action);
    }


     public static function getJobs(\Slim\Http\Request $req, \Slim\Http\Response $response, $args){
        $action = self::handleRequest($req, 'getJobsByServerId', $args);
        return $response->withJson($action);
    }


}
