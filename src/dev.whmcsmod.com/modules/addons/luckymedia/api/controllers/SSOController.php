<?php

namespace Luckymedia\Api\Controllers;

use Psr\Http\Message\ServerRequestInterface;
use React\Http\Message\Response;
use Luckymedia\Api\Helpers;
use Luckymedia\Api\Models;
use Luckymedia\Api\Libs;

/**
 * Class SSOController
 *
 * This controller handles Single Sign-On (SSO) related actions.
 *
 * @package Luckymedia\Api\Controllers
 */
class SSOController
{
    /**
     * Get SSO links for a user's services.
     *
     * @param ServerRequestInterface $request The server request.
     * @return Response The response containing the SSO links or an error message.
     */
    public static function getLinks(ServerRequestInterface $request)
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

            $links = [];
            foreach ($services as $service) {
                $server = Helpers\Whmcs::getServer($service->server);
                if ($server && $server->type == "cpanel") {
                    $secured = $server->secure == "on" ? true : false;
                    $client = new Libs\CPanel($server->ipaddress, $server->hostname, $server->username, \decrypt($server->password), $server->accesshash, $secured);
                    $response = $client->getSSOLinks($service->username);
                    if ($response->metadata->result == 0) {
                        return Response::json(
                            [
                                'result' => 'error',
                                'message' => $response->metadata->reason
                            ]
                        )->withStatus(Response::STATUS_BAD_REQUEST);
                    }

                    $links[$service->id] = $response->data->url;
                }
            }

            return Response::json(
                [
                    'result' => 'success',
                    'message' => $links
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
}
