<?php
session_start();

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/app/controllers/AuthController.php';

$controller = new AuthController();
$action = $_GET['action'] ?? 'login';

switch($action){

    case 'register': $controller->register(); break;
    case 'verify': $controller->verify(); break;
    case 'login': $controller->login(); break;
    case 'otp': $controller->otp(); break;
    case 'home': $controller->home(); break;
    case 'logout': $controller->logout(); break;
    case 'googleLogin': $controller->googleLogin(); break;
    case 'googleCallback': $controller->googleCallback(); break;
    default: $controller->login();
}

