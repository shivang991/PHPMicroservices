<?php

declare(strict_types=1);

namespace App\Auth;

use App\Auth\Controllers\RegistrationController;
use App\Common\Router\Router;
use Dotenv\Dotenv;
use Throwable;

require_once __DIR__ . '/../../vendor/autoload.php';

Dotenv::createImmutable(basePath(""))->load();

require basePath("src/auth/Controllers/RegistrationController.php");


$router = new Router();


try {
    $router->registerController(RegistrationController::class);
} catch (Throwable $t) {
    renderThrowable($t);
}

try {
    $router->handleRequest();
} catch (Throwable $t) {
    renderThrowable($t);
}
