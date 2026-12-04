<?php

namespace Rapi\Middlewares;

require_once dirname(__FILE__) . '/../helpers/Whmcs.php';

use Rapi\Helpers\Whmcs;
use Slim\Http\Request;
use Slim\Http\Response;
use Exception;

class AllowedMiddleware
{
    public function __invoke(Request $request, Response $response, $next)
    {
        try {
            $post = $request->getParsedBody();
            $clientId = Whmcs::getClientByEmail($post['username']);
            
            if (!$clientId) {
                throw new Exception("Client not found.");
            }

            $allowedServers = Whmcs::getAllowedServers($clientId);
            
            if (isset($allowedServers['error'])) {
                throw new Exception($allowedServers['error']);
            }

            if (!in_array($post["server_id"], $allowedServers)) {
                $data = ['response' => 'error', 'message' => "Access to server ID " . $post['server_id'] . " denied"];
                return $response->withJson($data, 403);
            }

            $response = $next($request, $response);
            return $response;
        } catch (Exception $e) {
            $errorData = ['response' => 'error', 'message' => $e->getMessage()];
            return $response->withJson($errorData, 500);
        }
    }
}