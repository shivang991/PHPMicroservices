<?php

declare(strict_types=1);

namespace App\Auth;

use App\Auth\Controllers\RegistrationController;
use App\Common\Http\Response;
use App\Common\Kernel\Kernel;
use App\Common\Services\Database;
use Dotenv\Dotenv;
use Throwable;

require_once __DIR__ . '/../../vendor/autoload.php';

Dotenv::createImmutable(basePath())->load();

require basePath("src/auth/Controllers/RegistrationController.php");

if (isProd()) error_reporting(E_ERROR | E_PARSE);

$kernel = new Kernel();


try {
    $kernel->registerController(RegistrationController::class);
    $kernel->registerService(Database::class);
} catch (Throwable $t) {
    Response::fromThrowable($t)->render();
}

try {
    $kernel->handleRequest();
} catch (Throwable $t) {
    Response::fromThrowable($t)->render();
}
