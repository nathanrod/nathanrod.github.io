<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../../../../../init.php';

try {

    $app = new FrameworkX\App(new  Luckymedia\Api\Middlewares\AuthMiddleware());
    $app->get('/luckymediapi/v1/', new Luckymedia\Api\Controllers\HealthController());
    $app->get('/luckymediapi/v1/health', new Luckymedia\Api\Controllers\HealthController());
    $app->post('/luckymediapi/v1/voucher', new Luckymedia\Api\Controllers\VoucherController());
    $app->post(
        '/luckymediapi/v1/upgradable',
        function (Psr\Http\Message\ServerRequestInterface $request) {
            return Luckymedia\Api\Controllers\UpgradesController::getUpgrades($request);
        }
    );
    $app->post(
        '/luckymediapi/v1/upgrade',
        function (Psr\Http\Message\ServerRequestInterface $request) {
            return Luckymedia\Api\Controllers\UpgradesController::upgrade($request);
        }
    );

    $app->post(
        '/luckymediapi/v1/affiliate',
        function (Psr\Http\Message\ServerRequestInterface $request) {
            return Luckymedia\Api\Controllers\AffiliatesController::getAffiliate($request);
        }
    );

    $app->post(
        '/luckymediapi/v1/affiliate/withdraw',
        function (Psr\Http\Message\ServerRequestInterface $request) {
            return Luckymedia\Api\Controllers\AffiliatesController::withdraw($request);
        }
    );

    $app->post(
        '/luckymediapi/v1/payments/masspayment',
        function (Psr\Http\Message\ServerRequestInterface $request) {
            return Luckymedia\Api\Controllers\PaymentsController::massPayment($request);
        }
    );

    $app->post(
        '/luckymediapi/v1/order/process',
        function (Psr\Http\Message\ServerRequestInterface $request) {
            return Luckymedia\Api\Controllers\OrderController::process($request);
        }
    );

    $app->post(
        '/luckymediapi/v1/domains/check',
        function (Psr\Http\Message\ServerRequestInterface $request) {
            return Luckymedia\Api\Controllers\DomainsController::check($request);
        }
    );

    $app->post(
        '/luckymediapi/v1/securenote/save',
        function (Psr\Http\Message\ServerRequestInterface $request) {
            return Luckymedia\Api\Controllers\SecureNoteController::saveNote($request);
        }
    );

    $app->post(
        '/luckymediapi/v1/tickets/attachment',
        function (Psr\Http\Message\ServerRequestInterface $request) {
            return Luckymedia\Api\Controllers\TicketsController::attachFile($request);
        }
    );

    $app->post(
        '/luckymediapi/v1/tickets/open',
        function (Psr\Http\Message\ServerRequestInterface $request) {
            return Luckymedia\Api\Controllers\TicketsController::OpenTicket($request);
        }
    );


    $app->post(
        '/luckymediapi/v1/sso/links',
        function (Psr\Http\Message\ServerRequestInterface $request) {
            return Luckymedia\Api\Controllers\SSOController::getLinks($request);
        }
    );

    $app->post(
        '/luckymediapi/v1/hosting/packages',
        function (Psr\Http\Message\ServerRequestInterface $request) {
            return Luckymedia\Api\Controllers\HostingController::getPackages($request);
        }
    );

    $app->post(
        '/luckymediapi/v1/hosting/details',
        function (Psr\Http\Message\ServerRequestInterface $request) {
            return Luckymedia\Api\Controllers\HostingController::getHostingDetails($request);
        }
    );


    $app->post(
        '/luckymediapi/v1/hosting/services',
        function (Psr\Http\Message\ServerRequestInterface $request) {
            return Luckymedia\Api\Controllers\HostingController::getHostings($request);
        }
    );

    $app->post(
        '/luckymediapi/v1/hosting/server',
        function (Psr\Http\Message\ServerRequestInterface $request) {
            return Luckymedia\Api\Controllers\HostingController::getServer($request);
        }
    );


} catch(Exception $e) {
    echo $e->getMessage();
}



$app->run();
