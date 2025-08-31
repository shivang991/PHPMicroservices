<?php

namespace App\Auth\Controllers;

use App\Common\Router\RouteHandler;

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
        echo "Posted $id";
    }
}
