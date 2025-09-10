<?php

namespace App\Auth\Controllers;

use App\Common\Router\RouteHandler;
use App\Common\Services\Database;

class RegistrationController
{

    #[RouteHandler("GET", "/register")]
    public function register()
    {
        echo "Registered";
    }

    #[RouteHandler("GET", "/register/:name")]
    public function registerName(bool $name)
    {
        echo "Registered $name";
    }

    #[RouteHandler("POST", "/register/:id")]
    public function postTest(string $id, Database $database)
    {
        // throw new Exception("Helo");
        // throw HttpException::internalServerError("test");
        renderJson(["message" => "Hello $id", "db" => $database->ping()]);
    }
}
