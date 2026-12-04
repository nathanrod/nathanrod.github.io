<?php

namespace Rapi\Leaseweb;

require_once dirname(__FILE__) . '/../helpers/Whmcs.php';
require_once dirname(__FILE__) . '/../../modules/servers/wmleaseweb/lib/Leaseweb/Request.php';
require_once dirname(__FILE__) . '/../../modules/servers/wmleaseweb/lib/Leaseweb/OperatingSystems.php';
require_once dirname(__FILE__) . '/../../modules/servers/wmleaseweb/lib/Leaseweb/RescueImages.php';
require_once dirname(__FILE__) . '/../../modules/servers/wmleaseweb/lib/Leaseweb/BareMetal.php';

/**
 * Class SwitchController
 * @package Rapi\Leaseweb
 */
class SwitchController
{
    /**
     * Handle API requests.
     *
     * @param \Slim\Http\Request $req
     * @param string $method
     * @param array $args
     * @param mixed $additionalParam
     * @return array
     */
    private static function handleRequest(\Slim\Http\Request $req, $method, $args, $additionalParam = null)
    {
        try {
            $post = $req->getParsedBody();
            $client = new \Leaseweb\BareMetal();
            $apiKey = \Rapi\Helpers\Whmcs::getApiKey($post["server_id"]);
            $client->setAuth($apiKey);
            return ['response' => 'success', 'message' =>  $client->$method($post["server_id"], $additionalParam)];
        } catch (\Exception $e) {
            return ['response' => 'error', 'message' => $e->getMessage()];
        }
    }

    /**
     * Switch the port up.
     *
     * @param \Slim\Http\Request $req
     * @param \Slim\Http\Response $response
     * @param array $args
     * @return \Slim\Http\Response
     */
    public static function switchUp(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        $action = self::handleRequest($req, 'setSwitchPort', $args, true);
        return $response->withJson($action);
    }

    /**
     * Switch the port down.
     *
     * @param \Slim\Http\Request $req
     * @param \Slim\Http\Response $response, $args
     * @return \Slim\Http\Response
     */
    public static function switchDown(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        $action = self::handleRequest($req, 'setSwitchPort', $args, false);
        return $response->withJson($action);
    }

    /**
     * Get the switch port status.
     *
     * @param \Slim\Http\Request $req
     * @param \Slim\Http\Response $response
     * @param array $args
     * @return \Slim\Http\Response
     */
    public static function switchStatus(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        $action = self::handleRequest($req, 'getSwitchPort', $args);
        return $response->withJson($action);
    }
}
