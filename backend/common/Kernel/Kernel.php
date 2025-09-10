<?php

declare(strict_types=1);

namespace App\Common\Kernel;

use App\Common\Exceptions\HttpException;
use App\Common\Exceptions\ImplementationException;
use App\Common\Http\Request;
use App\Common\Router\Router;
use App\Common\ServiceContainer\ServiceContainer;
use App\Common\Services\Database;

class Kernel
{

    protected Router $router;
    protected ServiceContainer $serviceContainer;

    public function __construct()
    {
        $this->router = new Router();
        $this->serviceContainer = new ServiceContainer();
    }

    public function registerController(string $className)
    {
        $this->router->registerController($className);
    }

    public function registerService(string $serviceClass)
    {
        $this->serviceContainer->registerService($serviceClass);
    }

    public function handleRequest()
    {
        $requestMethod = $_SERVER["REQUEST_METHOD"];
        $uri = parse_url($_SERVER["REQUEST_URI"])["path"];

        $match = $this->router->findRouteMatch($requestMethod, $uri);

        if (!$match) {
            throw HttpException::notFound();
        }

        $urlParams = $match->url->extractParameters($uri);

        // Resolve parameters
        $args = [];
        foreach ($match->arguments as $argument) {
            // Resolve route parameters
            if (array_key_exists($argument["name"], $urlParams)) {
                $argV = $urlParams[$argument["name"]];
                settype($argV, $argument["type"]);
                array_push($args, $argV);
                continue;
            }

            // Resolve services
            if ($this->serviceContainer->isRegistered($argument["type"])) {
                array_push($args, $this->serviceContainer->resolveService($argument["type"]));
                continue;
            }

            // Resolve the Request object
            if ($argument["type"] === Request::class) {
                array_push($args, $this->getRequestObject());
            }

            throw new ImplementationException("Cannot resolve parameter {$argument["name"]}, type: {$argument["type"]}");
        }

        call_user_func($match->closure, $args);
    }

    protected function getRequestObject()
    {
        return new Request();
    }
}
