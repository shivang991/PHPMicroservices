<?php

namespace App\Auth\Controllers;

use App\Common\Exceptions\HttpException;
use App\Common\Router\RouteHandler;
use Exception;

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
    public function postTest(string $id)
    {
        header("Content-Type: application/json");
        // throw new Exception("Helo");
        // throw HttpException::internalServerError("test");
        echo json_encode(value: ["message" => "success"]);
    }
}
