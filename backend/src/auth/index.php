<?php

declare(strict_types=1);

namespace App\Auth;

use App\Auth\Controllers\RegistrationController;
use App\Common\Router\Router;

require_once __DIR__ . '/../../vendor/autoload.php';

require base_path("src/auth/Controllers/RegistrationController.php");

// $uri = parse_url($_SERVER["REQUEST_URI"])["path"];

$router = new Router();

$router->registerController(RegistrationController::class);

$router->handleRequest();

// APIs
// if (str_starts_with($uri, "/test")) {
//     echo json_encode(["status" => "success", "message" => base_path("test.js")]);
//     exit();
// }
