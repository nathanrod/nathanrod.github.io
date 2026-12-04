<?php

require_once("../init.php");
require_once 'configuration.php';
require_once 'vendor/autoload.php';
require_once 'helpers/Whmcs.php';
require_once 'controllers/version.php';
require_once 'controllers/servers.php';
require_once 'controllers/install.php';
require_once 'controllers/network.php';
require_once 'controllers/switch.php';
require_once 'middlewares/auth.php';
require_once 'middlewares/allowed.php';

use Slim\App;
use Slim\Http\Request;
use Slim\Http\Response;

$config = [
    'settings' => [
        'displayErrorDetails' => true,
    ],
];

$app = new App($config);

$app->get('/version', 'Rapi\VersionController::version');

$authMiddleware = 'Rapi\Middlewares\AuthMiddleware';
$allowedMiddleware = 'Rapi\Middlewares\AllowedMiddleware';

$routes = [
    ['POST', '/lw/server/list', 'Rapi\Leaseweb\ServerController:getServersList', [$authMiddleware]],
    ['POST', '/lw/server', 'Rapi\Leaseweb\ServerController:getServer', [$authMiddleware, $allowedMiddleware]],
    ['POST', '/lw/server/password', 'Rapi\Leaseweb\ServerController:getRootPassword', [$authMiddleware, $allowedMiddleware]],
    ['POST', '/lw/server/rescuepassword', 'Rapi\Leaseweb\ServerController:getRescuePassword', [$authMiddleware, $allowedMiddleware]],
    ['POST', '/lw/server/remotepassword', 'Rapi\Leaseweb\ServerController:getRemotePassword', [$authMiddleware, $allowedMiddleware]],
    ['POST', '/lw/server/reboot', 'Rapi\Leaseweb\ServerController:reboot', [$authMiddleware, $allowedMiddleware]],
    ['POST', '/lw/billing', 'Rapi\Leaseweb\ServerController:getBilling', [$authMiddleware, $allowedMiddleware]],
    ['POST', '/lw/switch/up', 'Rapi\Leaseweb\SwitchController:switchUp', [$authMiddleware, $allowedMiddleware]],
    ['POST', '/lw/switch/down', 'Rapi\Leaseweb\SwitchController:switchDown', [$authMiddleware, $allowedMiddleware]],
    ['POST', '/lw/switch/status', 'Rapi\Leaseweb\SwitchController:switchStatus', [$authMiddleware, $allowedMiddleware]],
    ['POST', '/lw/ddecrypt', 'Rapi\Leaseweb\ServerController:ddecrypt', []],
    ['POST', '/lw/rescueimages/list', 'Rapi\Leaseweb\ServerController:getRescueImages', [$authMiddleware, $allowedMiddleware]],
    ['POST', '/lw/installation/cancel', 'Rapi\Leaseweb\InstallController:cancelInstall', [$authMiddleware, $allowedMiddleware]],
    ['POST', '/lw/installation/status', 'Rapi\Leaseweb\InstallController:getInstallStatus', [$authMiddleware, $allowedMiddleware]],
    ['POST', '/lw/installation/operatingsystems/list', 'Rapi\Leaseweb\InstallController:getOperatingSystems', [$authMiddleware, $allowedMiddleware]],
    ['POST', '/lw/installation/rescuemode', 'Rapi\Leaseweb\InstallController:setRescueMode', [$authMiddleware, $allowedMiddleware]],
    ['POST', '/lw/installation/reinstall', 'Rapi\Leaseweb\InstallController:reinstall', [$authMiddleware, $allowedMiddleware]],
    ['POST', '/lw/network/graph', 'Rapi\Leaseweb\NetworkController:getNetworkGraph', [$authMiddleware, $allowedMiddleware]],
    ['POST', '/lw/network/reversedns', 'Rapi\Leaseweb\NetworkController:setRdns', [$authMiddleware, $allowedMiddleware]],
    ['POST', '/lw/network/bandwidth', 'Rapi\Leaseweb\NetworkController:getBandwidth', [$authMiddleware, $allowedMiddleware]],
    ['POST', '/lw/network/ips', 'Rapi\Leaseweb\NetworkController:getIps', [$authMiddleware, $allowedMiddleware]],
    ['POST', '/lw/server/jobs', 'Rapi\Leaseweb\ServerController:getJobs', [$authMiddleware, $allowedMiddleware]],
];

foreach ($routes as $route) {
    [$method, $path, $handler, $middlewares] = $route;
    $route = $app->map([$method], $path, $handler);
    foreach ($middlewares as $middleware) {
        $route->add($middleware);
    }
}

$app->add(function (Request $request, Response $response, $next) {
    try {
        return $next($request, $response);
    } catch (Exception $e) {
        $errorData = ['response' => 'error', 'message' => $e->getMessage()];
        return $response->withJson($errorData, 500);
    }
});

$app->run();
