<?php

namespace Luckymedia\Api\Controllers;

use Psr\Http\Message\ServerRequestInterface;
use React\Http\Message\Response;
use Luckymedia\Api\Helpers;
use Luckymedia\Api\Models;
use Luckymedia\Api\Libs;

class HostingController
{
    /**
     * Retrieves the hosting packages for a given user.
     *
     * @param ServerRequestInterface $request The server request.
     * @return Response The response containing the result of the request.
     */
    public static function getPackages(ServerRequestInterface $request)
    {
        try {
            $data = json_decode((string) $request->getBody());
            if (!isset($data->user_id)) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "Missing user_id"
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }
            $services = Helpers\Whmcs::getServices($data->user_id);
            if (!$services) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "No services found"
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }
            foreach ($services as $service) {
                $server = Helpers\Whmcs::getServer($service->server);
                if ($server && $server->type == "cpanel") {
                    $secured = $server->secure == "on" ? true : false;
                    $client = new Libs\CPanel($server->ipaddress, $server->hostname, $server->username, \decrypt($server->password), $server->accesshash, $secured);
                    $response = $client->getAccountSummary($service->username);
                    if ($response->metadata->result == 0) {
                        return Response::json(
                            [
                                'result' => 'error',
                                'message' => $response->metadata->reason
                            ]
                        )->withStatus(Response::STATUS_BAD_REQUEST);
                    }
                }
            }

            return Response::json(
                [
                    'result' => 'success',
                    'message' => $response->data->acct
                ]
            );
        } catch (\Exception $e) {
            return Response::json(
                [
                    'result' => 'error',
                    'message' => $e->getMessage()
                ]
            )->withStatus(Response::STATUS_BAD_REQUEST);
        }
    }
    /**
     * Retrieves the hosting details for a given user and domain.
     *
     * @param ServerRequestInterface $request The server request.
     * @return Response The response containing the result of the request.
     */
    public static function getHostingDetails(ServerRequestInterface $request)
    {
        try {
            $data = json_decode((string) $request->getBody());
            if (!isset($data->user_id)) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "Missing user_id"
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }
            $services = Helpers\Whmcs::getServices($data->user_id);
            if (!$services) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "No services found"
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }
            foreach ($services as $service) {
                $server = Helpers\Whmcs::getServer($service->server);
                if ($server && $server->type == "cpanel") {
                    $secured = $server->secure == "on" ? true : false;
                    $client = new Libs\CPanel($server->ipaddress, $server->hostname, $server->username, \decrypt($server->password), $server->accesshash, $secured);
                    $response = $client->getDomainUserData($data->domain);
                    if ($response->metadata->result == 0) {
                        return Response::json(
                            [
                                'result' => 'error',
                                'message' => $response->metadata->reason
                            ]
                        )->withStatus(Response::STATUS_BAD_REQUEST);
                    }

                }
            }

            return Response::json(
                [
                    'result' => 'success',
                    'message' => $response->data->userdata
                ]
            );
        } catch (\Exception $e) {
            return Response::json(
                [
                    'result' => 'error',
                    'message' => $e->getMessage()
                ]
            )->withStatus(Response::STATUS_BAD_REQUEST);
        }
    }

    /**
    * Retrieves the hosting services.
    *
    * @param ServerRequestInterface $request The server request.
    * @return Response The response containing the result of the request.
    */
    public static function getHostings(ServerRequestInterface $request)
    {
        try {
            $data = json_decode((string) $request->getBody());
            if (!isset($data->user_id)) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "Missing user_id"
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }
            $services = Helpers\Whmcs::getServices($data->user_id);
            if (!$services) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "No services found"
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }

            return Response::json(
                [
                    'result' => 'success',
                    'message' => $services
                ]
            );
        } catch (\Exception $e) {
            return Response::json(
                [
                    'result' => 'error',
                    'message' => $e->getMessage()
                ]
            )->withStatus(Response::STATUS_BAD_REQUEST);
        }
    }


    /**
    * Retrieves server details.
    *
    * @param ServerRequestInterface $request The server request.
    * @return Response The response containing the result of the request.
    */
    public static function getServer(ServerRequestInterface $request)
    {
        try {
            $data = json_decode((string) $request->getBody());
            if (!isset($data->user_id) || !isset($data->server_id)) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "Missing user_id or server_id"
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }
            $services = Helpers\Whmcs::getServices($data->user_id);
            if (!$services) {
                return Response::json(
                    [
                        'result' => 'error',
                        'message' => "No services found"
                    ]
                )->withStatus(Response::STATUS_BAD_REQUEST);
            }
            foreach ($services as $service) {
                $server = Helpers\Whmcs::getServer($service->server);
                if ($server && $server->id == $data->server_id) {

                    $server->password = \decrypt($server->password);
                    return Response::json(
                        [
                     'result' => 'success',
                     'message' => $server
                 ]
                    );

                }
            }
            return Response::json(
                [
                    'result' => 'error',
                    'message' => "No server found"
                ]
            )->withStatus(Response::STATUS_BAD_REQUEST);
        } catch (\Exception $e) {
            return Response::json(
                [
                    'result' => 'error',
                    'message' => $e->getMessage()
                ]
            )->withStatus(Response::STATUS_BAD_REQUEST);
        }
    }

}
