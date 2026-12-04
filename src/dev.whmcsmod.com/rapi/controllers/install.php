<?php

namespace Rapi\Leaseweb;

require_once dirname(__FILE__) . '/../helpers/Whmcs.php';
require_once dirname(__FILE__) . '/../../modules/servers/wmleaseweb/lib/Leaseweb/Request.php';
require_once dirname(__FILE__) . '/../../modules/servers/wmleaseweb/lib/Leaseweb/OperatingSystems.php';
require_once dirname(__FILE__) . '/../../modules/servers/wmleaseweb/lib/Leaseweb/RescueImages.php';
require_once dirname(__FILE__) . '/../../modules/servers/wmleaseweb/lib/Leaseweb/BareMetal.php';

/**
 * Class InstallController
 * @package Rapi\Leaseweb
 */
class InstallController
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
            $message = $client->$method($post["server_id"], $post["os_id"]);
            return ['response' => 'success', 'message' =>  $message];
        } catch (\Exception $e) {
            return ['response' => 'error', 'message' => $e->getMessage()];
        }
    }

    /**
     * Cancel the installation process.
     *
     * @param \Slim\Http\Request $req
     * @param \Slim\Http\Response $response
     * @param array $args
     * @return \Slim\Http\Response
     */
    public static function cancelInstall(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        $action = self::handleRequest($req, 'cancelInstall', $args);
        return $response->withJson($action);
    }

    /**
     * Get the installation status.
     *
     * @param \Slim\Http\Request $req
     * @param \Slim\Http\Response $response
     * @param array $args
     * @return \Slim\Http\Response
     */
    public static function getInstallStatus(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        $action = self::handleRequest($req, 'getInstallStatus', $args);
        return $response->withJson($action);
    }

    /**
     * Get the list of operating systems.
     *
     * @param \Slim\Http\Request $req
     * @param \Slim\Http\Response $response
     * @param array $args
     * @return \Slim\Http\Response
     */
    public static function getOperatingSystems(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        try {
            $post = $req->getParsedBody();
            $client = new \Leaseweb\OperatingSystems();
            $apiKey = \Rapi\Helpers\Whmcs::getApiKey($post["server_id"]);
            $client->setAuth($apiKey);
            $templates = $client->getImagesList();
            $pattern = '/^Windows.*$/';

            foreach ($templates->operatingSystems as $k => $v) {
                if (preg_match($pattern, $v->name)) {
                    unset($templates->operatingSystems[$k]);
                }
            }

            $data = ['response' => 'success', 'message' => $templates];
            return $response->withJson($data);
        } catch (\Exception $e) {
            return $response->withJson(['response' => 'error', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Set the server to rescue mode.
     *
     * @param \Slim\Http\Request $req
     * @param \Slim\Http\Response $response
     * @param array $args
     * @return \Slim\Http\Response
     */
    public static function setRescueMode(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        $action = self::handleRequest($req, 'setRescueMode', $args);
        return $response->withJson($action);
    }

    /**
     * Reinstall the server with a specified operating system.
     *
     * @param \Slim\Http\Request $req
     * @param \Slim\Http\Response $response
     * @param array $args
     * @return \Slim\Http\Response
     */
    public static function reinstall(\Slim\Http\Request $req, \Slim\Http\Response $response, $args)
    {
        $action = self::handleRequest($req, 'install', $args);
        return $response->withJson($action);
    }
}
