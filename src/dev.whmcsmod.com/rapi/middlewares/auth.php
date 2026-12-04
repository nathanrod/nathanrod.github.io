<?php

namespace Rapi\Middlewares;

require_once dirname(__FILE__) . '/../helpers/Whmcs.php';

use Rapi\Helpers\Whmcs;
use Slim\Http\Request;
use Slim\Http\Response;
use Exception;

class AuthMiddleware
{
    public function __invoke(Request $request, Response $response, $next)
    {
        try {
            $post = $request->getParsedBody();
            if (!isset($post['username']) || !isset($post['password'])) {
                throw new Exception("Username or password not provided.");
            }

            $auth = Whmcs::auth($post['username'], $post['password']);
            if (!$auth) {
                $data = ['response' => 'error', 'message' => "Access denied"];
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
